> [!IMPORTANT]
> **Estado del Proyecto:** Refactorización Arquitectónica en Curso (`v2.0-dev`)  
> **Última actualización documental:** Diciembre 2026
> La versión funcional inicial (`v1.0`) opera actualmente en monitoreo continuo. El repositorio se encuentra en proceso activo de migración desde una estructura monolítica hacia **Arquitectura en Capas (Dominio, Aplicación, Infraestructura e Interfaz)** y desacoplamiento de assets con Vite.

# Estación Ambiental UCSC — Sistema de Monitoreo y Alertas

Plataforma web desarrollada en **Laravel** para la recepción, almacenamiento, visualización y monitoreo de telemetría ambiental (temperatura y humedad) enviada desde un microcontrolador **ESP32** con sensor DHT11. Incluye un sistema automático de detección de fallas y alertas por correo electrónico.

---

## Características Principales

- **Ingesta de Telemetría vía API REST:** Endpoint `/metrics/ingest` protegido mediante encabezado `X-API-KEY`.
- **Visualización en Tiempo Real:** Panel web con lecturas actuales e historial ambiental.
- **Monitoreo de Disponibilidad y Alertas:** Tarea programada que detecta fallas consecutivas del sensor o pérdida de conexión del ESP32 y notifica por correo electrónico a los destinatarios configurados.
- **Despliegue Lista para Usar:** El repositorio ya incluye las dependencias PHP (`vendor/`), los recursos de frontend compilados (`public/build/`) y la estructura de base de datos lista, por lo que no requiere ejecutar `composer install`, `npm run build` ni migraciones en el servidor de destino.

---

## Requisitos del Servidor

- **PHP** >= 8.2 (con extensiones `pdo_sqlite` o `pdo_mysql`, `mbstring`, `openssl`, `curl`, `xml`).
- **Servidor Web** (Apache, Nginx o servidor integrado de PHP para pruebas).
- **Acceso a Cron** (en Linux/producción) o Programador de Tareas (Windows) para ejecutar el scheduler de Laravel.

---

## Instalación y Configuración

El proyecto está empaquetado para levantarse en pocos pasos; **únicamente requiere crear y configurar el archivo `.env`**.

### 1. Clonar el repositorio
```bash
git clone [https://github.com/gvillar-ucsc/estacion-ambiental-ucsc.git](https://github.com/gvillar-ucsc/estacion-ambiental-ucsc.git)
cd estacion-ambiental-ucsc
```

### 2. Crear y configurar el archivo `.env`
Crea el archivo `.env` en la raíz del proyecto (o copia `.env.example` si está disponible) y genera la clave de aplicación:
```bash
cp .env.example .env
php artisan key:generate
```

Completa el `.env` con las variables de entorno necesarias (clave de seguridad para el ESP32 y credenciales de correo para alertas):
```env
APP_NAME="Estación Ambiental UCSC"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://tu-dominio-o-ip

DB_CONNECTION=sqlite

# Clave API (debe coincidir con la configurada en el ESP32)
INGEST_API_KEY=tu_clave_secreta_aqui

# Configuración SMTP para alertas por correo
MAIL_MAILER=smtp
MAIL_HOST=smtp.ejemplo.com
MAIL_PORT=587
MAIL_USERNAME=correo@ejemplo.com
MAIL_PASSWORD=tu_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="alertas@ejemplo.com"
MAIL_FROM_NAME="${APP_NAME}"
```

*(Nota: En servidores Linux, asegúrate de dar permisos de escritura a las carpetas de almacenamiento y base de datos si es necesario: `chmod -R 775 storage bootstrap/cache database`).*

---

## Ejecución del Proyecto

### Servidor Web (Entorno local o pruebas)
Levanta el servidor integrado de PHP habilitando conexiones de red local para recibir peticiones del ESP32:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
Accede a la plataforma desde tu navegador en `http://localhost:8000`.

### Automatización de Alertas (Scheduler)
Para activar la detección automática de fallas del sensor y envío de correos, agrega la siguiente línea al **Cron** del servidor (`crontab -e`):
```bash
* * * * * cd /ruta/al/proyecto/estacion-ambiental-ucsc && php artisan schedule:run >> /dev/null 2>&1
```
*(Para probar el monitoreo en tiempo real sin Cron, ejecuta: `php artisan schedule:work`)*

---

## Formato de Envío desde el ESP32

El microcontrolador envía los datos mediante una petición `POST` a `/metrics/ingest`:

- **Headers:**
  - `Content-Type: application/json`
  - `X-API-KEY: tu_clave_secreta_aqui`
- **Body (JSON):**
```json
{
  "temperature": 22.5,
  "humidity": 58.0
}
```

