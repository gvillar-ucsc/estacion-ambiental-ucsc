<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ResponsibleController extends Controller
{
    // 3 días (72 horas) para aceptar una invitación nueva o reactivada (pública para routes/console.php)
    public const INVITATION_EXPIRATION_HOURS = 72;

    // 1 hora para enlaces de recuperación de contraseña
    private const RESET_EXPIRATION_HOURS = 1;

    // Muestra el Panel de Control con buscador y paginación de 10 en 10
    public function index(Request $request)
    {
        $this->purgeExpiredInvitations();

        $search = trim((string) $request->query('search', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('email', 'like', "%{$search}%");
            })
            ->orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard', compact('users', 'search'));
    }

    // Autoriza un correo nuevo o reactiva uno dado de baja previamente
    public function invite(Request $request)
    {
        $this->purgeExpiredInvitations();

        $validated = $request->validate([
            'email' => 'required|email:rfc,dns|max:255',
        ], [
            'email.email' => 'Ingresa un correo válido con un dominio existente.',
        ]);

        $email = strtolower(trim($validated['email']));
        $existingUser = User::where('email', $email)->first();

        // Si ya existe y está activo (o con invitación vigente), bloquear duplicado
        if ($existingUser && $existingUser->is_active) {
            return back()
                ->withErrors(['email' => 'Este correo ya se encuentra activo o con una invitación vigente en el sistema.'])
                ->withInput();
        }

        $token = Str::random(64);
        $defaultName = Str::before($email, '@');

        if ($existingUser && !$existingUser->is_active) {
            // Reactivar cuenta dada de baja para que configure una nueva contraseña
            $existingUser->update([
                'name'             => $existingUser->name ?: $defaultName,
                'password'         => null,
                'is_active'        => true,
                'disabled_at'      => null,
                'receive_alerts'   => true,
                'invitation_token' => $token,
                'invited_by'       => Auth::id(),
            ]);

            $user = $existingUser;
            $mensaje = "Se reactivó la cuenta de {$user->email} y se envió un nuevo enlace de activación (válido por 3 días).";
        } else {
            // Crear nuevo responsable usando el usuario del correo como nombre interno
            $user = User::create([
                'name'             => $defaultName,
                'email'            => $email,
                'is_active'        => true,
                'receive_alerts'   => true,
                'invitation_token' => $token,
                'invited_by'       => Auth::id(),
            ]);

            $mensaje = "Se autorizó a {$user->email} y se envió el correo de invitación (válido por 3 días).";
        }

        $this->sendInvitationEmail($user);

        return back()->with('status', $mensaje);
    }

    // Reenvía el correo y renueva la ventana de 3 días (updated_at)
    public function resend(User $user)
    {
        if (!$user->is_active || !$user->invitation_token || !is_null($user->password)) {
            return back()->withErrors(['email' => 'Esta cuenta no tiene una invitación pendiente.']);
        }

        if ($user->updated_at->lt(now()->subHours(self::INVITATION_EXPIRATION_HOURS))) {
            $user->delete();
            return back()->withErrors(['email' => 'La invitación había expirado (más de 3 días) y fue eliminada. Puedes volver a ingresarla.']);
        }

        // Actualiza updated_at para reiniciar el contador de 3 días
        $user->touch();
        $this->sendInvitationEmail($user);

        return back()->with('status', "Invitación reenviada correctamente a {$user->email} (válida por 3 días más).");
    }

    // Elimina una invitación pendiente SOLO si la solicita quien la envió y aún no se registra
    public function cancelInvite(User $user)
    {
        // Si ya creó su contraseña o no tiene token pendiente, ya está registrado y no se puede borrar
        if (!is_null($user->password) || is_null($user->invitation_token) || !$user->is_active) {
            return back()->withErrors([
                'email' => 'No se puede eliminar: el usuario ya completó su registro o no tiene invitación pendiente.',
            ]);
        }

        // Únicamente la cuenta que envió la invitación puede eliminarla
        if ((int) $user->invited_by !== (int) Auth::id()) {
            abort(403, 'Solo la cuenta que envió esta invitación puede eliminarla.');
        }

        $email = $user->email;
        $user->delete();

        return back()->with('status', "La invitación pendiente para {$email} fue eliminada correctamente.");
    }

    // Activa o silencia las alertas de caída de sensores (solo para el propio usuario)
    public function toggleAlerts(Request $request, int $user)
    {
        $targetUser = User::findOrFail($user);

        if ($request->user()->id !== $targetUser->id) {
            abort(403, 'Solo puedes activar o desactivar tus propias notificaciones.');
        }

        if (!$targetUser->is_active) {
            return back()->withErrors(['email' => 'Una cuenta dada de baja no puede modificar alertas.']);
        }

        $targetUser->update([
            'receive_alerts' => !$targetUser->receive_alerts,
        ]);

        $estado = $targetUser->receive_alerts ? 'activadas' : 'pausadas';

        return back()->with('status', "Tus notificaciones por correo ahora están {$estado}.");
    }

    // Da de baja al usuario actual al terminar su práctica (sin borrarlo de SQLite)
    public function deactivateSelf(Request $request)
    {
        $user = Auth::user();

        $activeCount = User::where('is_active', true)->whereNotNull('password')->count();
        if ($activeCount <= 1) {
            return back()->withErrors([
                'email' => 'No puedes dar de baja tu cuenta porque eres el único responsable activo. Primero invita y activa a tu sucesor.',
            ]);
        }

        $user->update([
            'is_active'        => false,
            'receive_alerts'   => false,
            'invitation_token' => null,
            'disabled_at'      => now(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Tu cuenta ha sido deshabilitada correctamente.');
    }

    // Muestra el formulario para solicitar restablecimiento de contraseña
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // Envía enlace único de recuperación por 1 hora si la cuenta existe y está activa
    public function sendResetEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ], [
            'email.required' => 'Ingresa tu correo institucional.',
            'email.email'    => 'El formato del correo no es válido.',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        // Solo se envía si está activo y ya había activado su cuenta previamente
        if ($user && $user->is_active && !is_null($user->password)) {
            $user->update([
                'invitation_token' => Str::random(64),
            ]);

            $url = route('invitation.accept', $user->invitation_token);

            Mail::raw(
                "Hola {$user->name},\n\n" .
                "Recibimos una solicitud para restablecer tu contraseña en la Estación de Monitoreo Ambiental del Instituto Tecnológico UCSC.\n" .
                "Para definir una nueva contraseña, ingresa al siguiente enlace (válido por 1 hora):\n\n" .
                "{$url}\n\n" .
                "Si no solicitaste este cambio, puedes ignorar este correo.\n\n" .
                "Saludos,\nEstación Ambiental - Instituto Tecnológico UCSC",
                function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Restablecer Contraseña: Estación Ambiental IT UCSC');
                }
            );
        }

        return back()->with('status', 'Si el correo está registrado y activo, recibirás un enlace para restablecer tu contraseña (válido por 1 hora).');
    }

    // Muestra el formulario tanto para activar invitación como para restablecer contraseña
    public function showAcceptForm(string $token)
    {
        $user = User::where('invitation_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $isReset = !is_null($user->password);
        $expirationHours = $isReset ? self::RESET_EXPIRATION_HOURS : self::INVITATION_EXPIRATION_HOURS;

        if ($user->updated_at->lt(now()->subHours($expirationHours))) {
            if ($isReset) {
                $user->update(['invitation_token' => null]);
                return redirect()->route('login')->withErrors([
                    'email' => 'El enlace de recuperación expiró (superó 1 hora). Solicita uno nuevo.',
                ]);
            }

            $user->delete();
            return redirect()->route('login')->withErrors([
                'email' => 'El enlace de invitación expiró (superó los 3 días) y fue eliminado. Solicita una nueva invitación.',
            ]);
        }

        return view('auth.accept-invitation', compact('user', 'token', 'isReset'));
    }

    // Guarda la nueva contraseña, borra el token e inicia sesión
    public function completeInvitation(Request $request, string $token)
    {
        $user = User::where('invitation_token', $token)
            ->where('is_active', true)
            ->firstOrFail();

        $isReset = !is_null($user->password);
        $expirationHours = $isReset ? self::RESET_EXPIRATION_HOURS : self::INVITATION_EXPIRATION_HOURS;

        if ($user->updated_at->lt(now()->subHours($expirationHours))) {
            if ($isReset) {
                $user->update(['invitation_token' => null]);
                return redirect()->route('login')->withErrors([
                    'email' => 'El enlace de recuperación expiró (superó 1 hora). Solicita uno nuevo.',
                ]);
            }

            $user->delete();
            return redirect()->route('login')->withErrors([
                'email' => 'El enlace de invitación expiró (superó los 3 días) y fue eliminado. Solicita una nueva invitación.',
            ]);
        }

        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required'  => 'Debes ingresar una contraseña.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user->update([
            'password'          => Hash::make($request->password),
            'invitation_token'  => null,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ]);

        Auth::login($user);

        $mensaje = $isReset
            ? '¡Contraseña actualizada! Bienvenido nuevamente al panel de la Estación Ambiental IT UCSC.'
            : '¡Contraseña guardada! Bienvenido al panel de la Estación Ambiental IT UCSC.';

        return redirect()->route('dashboard')->with('status', $mensaje);
    }

    // Elimina físicamente de la DB solo las invitaciones pendientes sin contraseña con más de 3 días
    private function purgeExpiredInvitations(): void
    {
        User::whereNotNull('invitation_token')
            ->whereNull('password')
            ->where('updated_at', '<', now()->subHours(self::INVITATION_EXPIRATION_HOURS))
            ->delete();
    }

    // Función auxiliar que envía el correo de invitación (vigencia de 3 días)
    private function sendInvitationEmail(User $user): void
    {
        $url = route('invitation.accept', $user->invitation_token);

        Mail::raw(
            "Hola,\n\n" .
            "Se ha autorizado al correo {$user->email} como responsable de la Estación de Monitoreo Ambiental del Instituto Tecnológico UCSC.\n" .
            "Para activar tu cuenta y crear tu contraseña de acceso, ingresa al siguiente enlace (válido por 3 días):\n\n" .
            "{$url}\n\n" .
            "Saludos,\nEstación Ambiental - Instituto Tecnológico UCSC",
            function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Invitación: Responsable Estación Ambiental IT UCSC');
            }
        );
    }
}