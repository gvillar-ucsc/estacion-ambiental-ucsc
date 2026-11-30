@"
# Estación Ambiental UCSC — Sistema de Monitoreo y Alertas

Plataforma web desarrollada en **Laravel** para la recepción, almacenamiento, visualización y monitoreo de telemetría ambiental (temperatura y humedad) enviada desde un microcontrolador **ESP32** con sensor DHT11. Incluye un sistema automático de detección de fallas y alertas por correo electrónico.

---

## Características Principales

* **Ingesta de Telemetría vía API REST:** Endpoint `/metrics/ingest` protegido mediante encabezado `X-API-KEY`.
* **Monitoreo de Disponibilidad y Alertas:** Tarea programada que detecta fallas consecutivas del sensor o pérdida de conexión del ESP32 y notifica por correo electrónico a los destinatarios configurados.
* **Despliegue Simplificado:** El repositorio incluye las dependencias PHP (`vendor/`) y los recursos de frontend compilados (`public/build/`), por lo que no requiere ejecutar `composer install` ni `npm run build` en el servidor de destino.

---

## Requisitos del Servidor

* **PHP** >= 8.2 (con extensiones `pdo_sqlite` o `pdo_mysql`, `mbstring`, `openssl`, `curl`, `xml`).
* **Servidor Web** (Apache, Nginx o servidor integrado de PHP para pruebas).
* **Acceso a Cron** (en Linux/producción) o programador de tareas para ejecutar el scheduler de Laravel.

---

## Instalación y Configuración

### 1. Clonar el repositorio
```bash
git clone [https://github.com/gvillar-ucsc/estacion-ambiental-ucsc.git](https://github.com/gvillar-ucsc/estacion-ambiental-ucsc.git)
cd estacion-ambiental-ucsc