<?php

use App\Http\Controllers\ResponsibleController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. Vista Pública de la Estación Meteorológica (cierra cualquier sesión abierta por seguridad)
Route::get('/estacion', function (Request $request) {
    if (Auth::check()) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return view('index');
})->name('station.public');

// 2. Inicio de Sesión (Portal IT UCSC) — Siempre es la primera vista al entrar a '/'
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/', function (Request $request) {
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    // Verificar si el usuario existe y sigue habilitado
    $user = User::where('email', $credentials['email'])->first();

    if ($user && !$user->is_active) {
        return back()->withErrors([
            'email' => 'Esta cuenta fue deshabilitada al finalizar el período de práctica.',
        ])->onlyInput('email');
    }

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'email' => 'Las credenciales ingresadas no son válidas.',
    ])->onlyInput('email');
})->name('login.attempt');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// 3. Activación de Cuenta y Recuperación de Contraseña mediante enlace por correo
Route::get('/olvide-contrasena', [ResponsibleController::class, 'showForgotForm'])
    ->name('password.request');

Route::post('/olvide-contrasena', [ResponsibleController::class, 'sendResetEmail'])
    ->name('password.email');

Route::get('/invitacion/{token}', [ResponsibleController::class, 'showAcceptForm'])
    ->name('invitation.accept');

Route::post('/invitacion/{token}', [ResponsibleController::class, 'completeInvitation'])
    ->name('invitation.complete');

// 4. Panel de Control de Notificaciones y Responsables (Solo usuarios autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        if (!Auth::user()->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors([
                'email' => 'Esta cuenta fue deshabilitada al finalizar el período de práctica.',
            ]);
        }

        $response = response(app(ResponsibleController::class)->index($request));

        return $response->withHeaders([
            'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
            'Pragma'        => 'no-cache',
            'Expires'       => 'Sat, 01 Jan 1990 00:00:00 GMT',
        ]);
    })->name('dashboard');

    Route::post('/responsables/invitar', [ResponsibleController::class, 'invite'])
        ->name('responsibles.invite');

    Route::post('/responsables/{user}/reenviar', [ResponsibleController::class, 'resend'])
        ->name('responsibles.resend');

    Route::delete('/responsables/{user}/cancelar-invitacion', [ResponsibleController::class, 'cancelInvite'])
        ->whereNumber('user')
        ->name('responsibles.cancel-invite');

    // Acepta PATCH y POST para evitar 404/405 al alternar notificaciones
    Route::match(['patch', 'post'], '/responsables/{user}/alertas', [ResponsibleController::class, 'toggleAlerts'])
        ->whereNumber('user')
        ->name('responsibles.toggle-alerts');

    Route::match(['patch', 'post'], '/responsables/dar-baja', [ResponsibleController::class, 'deactivateSelf'])
        ->name('responsibles.deactivate-self');
});
// 5. Endpoint de ingesta de lecturas desde el ESP32 (sin CSRF en bootstrap/app.php)
Route::post('/api/readings', [\App\Http\Controllers\ReadingController::class, 'store'])
    ->name('api.readings.store');