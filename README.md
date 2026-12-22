# CookieClub

Sistema web para administrar equipos de fútbol americano: jugadores, tutores, torneos, partidos, cobranza y avisos a las familias.

Cada instalación atiende a un equipo, con su propio nombre, logo y colores. Desarrollado por **CookieCodes**.

## Funcionalidades

### Panel de administración

| Módulo | Qué hace |
| --- | --- |
| Dashboard | Jugadores activos, resultados por categoría, pagos recientes y saldos vencidos |
| Jugadores | Alta, foto, tutor, inscripción por temporada y categoría, y acceso opcional al portal |
| Tutores | Datos de contacto y parentesco |
| Torneos y partidos | Torneos por temporada y categoría, calendario y resultados |
| Cargos | Cobros individuales o grupales, con vencimiento y abonos parciales |
| Pagos | Historial con filtros por jugador, método y fechas |
| Reportes | Cargado, pagado y pendiente por jugador, con filtro de deudores |
| Notificaciones | Recordatorios de pago por correo o WhatsApp e historial de envíos |
| Catálogos | Categorías, temporadas y conceptos de pago |
| Equipo | Nombre, logo y colores (solo rol `developer`) |

### Portal de jugadores y tutores

Resumen, estado de cuenta, calendario de partidos y perfil. Un tutor ve a todos sus jugadores; un jugador ve solo su información.

### Correos automáticos

- Comprobante al registrar un abono.
- Partido nuevo, cambios en un partido y resultado.
- Recordatorio un día antes de cada partido.
- Recordatorio 7 días antes del vencimiento de un cargo.

Los avisos de WhatsApp no se envían solos: el sistema abre `wa.me` con el mensaje ya escrito.

## Tecnologías

- PHP 8.2 y Laravel 12
- Livewire 4 y Blade
- Tailwind CSS 4 y Vite 7
- MySQL 8
- Docker (PHP-FPM y Nginx) para desarrollo
- GitHub Actions para el despliegue por FTP

## Roles

| Rol | Acceso |
| --- | --- |
| `developer` | Todo el panel, incluida la configuración del equipo |
| `admin` | Todo el panel, excepto la configuración del equipo |
| `tutor` | Portal, con la información de sus jugadores |
| `jugador` | Portal, con su propia información |

## Instalación local

Requisitos: Docker con Docker Compose, Make y Node.js 20.19 o superior.

1. Clona el repositorio y crea tu archivo de entorno:

   ```bash
   git clone https://github.com/CookieTonks/CookieClub.git
   cd CookieClub
   cp .env.example .env
   ```

2. En `.env`, cambia estos valores para usar el MySQL de Docker:

   ```env
   APP_NAME=CookieClub
   APP_URL=http://localhost:8000
   APP_LOCALE=es

   DB_CONNECTION=mysql
   DB_HOST=mysql
   DB_PORT=3306
   DB_DATABASE=erp_americano
   DB_USERNAME=erp_user
   DB_PASSWORD=secret
   ```

3. Instala el proyecto y compila los estilos:

   ```bash
   make install
   npm run build
   ```

4. Abre <http://localhost:8000>. Los usuarios de prueba están en `database/seeders/UsersSeeder.php`.

> **Importante:** los seeders vacían las tablas antes de cargar los datos de prueba. No los ejecutes en producción.

## Comandos útiles

| Comando | Acción |
| --- | --- |
| `make up` | Levanta la aplicación, Nginx y MySQL |
| `make dev` | Igual que `make up`, más Vite |
| `make down` | Detiene los contenedores |
| `make logs` | Muestra los logs en vivo |
| `make bash` | Abre una terminal en el contenedor de PHP |
| `make migrate` | Ejecuta las migraciones pendientes |
| `make seed` | Migra y **reemplaza los datos** por los de prueba |
| `make fresh` | **Borra la base de datos** y la crea de nuevo con datos de prueba |
| `make cache` | Limpia la caché |
| `make artisan cmd="..."` | Ejecuta cualquier comando de Artisan |

## Estructura

```text
app/
├── Console/Commands/   Recordatorios programados
├── Http/Middleware/    Control de acceso por rol
├── Livewire/
│   ├── Admin/          Módulos del panel
│   ├── Auth/           Inicio de sesión
│   └── Jugador/        Portal de jugadores y tutores
├── Mail/               Correos
└── Models/             Modelos
database/               Migraciones y datos de prueba
Desing/                 Referencia de diseño de la interfaz
docker/                 Configuración de Nginx y PHP
resources/views/        Vistas Blade
```

## Modelo de datos

```mermaid
erDiagram
    TUTOR ||--o{ JUGADOR : "es responsable de"
    JUGADOR ||--o{ JUGADOR_TEMPORADA : "se inscribe"
    TEMPORADA ||--o{ JUGADOR_TEMPORADA : agrupa
    CATEGORIA ||--o{ JUGADOR_TEMPORADA : clasifica
    TEMPORADA ||--o{ TORNEO : incluye
    CATEGORIA ||--o{ TORNEO : participa
    TORNEO ||--o{ PARTIDO : tiene
    JUGADOR ||--o{ CARGO : debe
    CONCEPTO_PAGO ||--o{ CARGO : define
    CARGO_GRUPO |o--o{ CARGO : genera
    CARGO ||--o{ PAGO : recibe
```

## Tareas programadas

| Comando | Horario |
| --- | --- |
| `partidos:notificar-manana` | Diario, 08:00 |
| `pagos:notificar-proximos` | Diario, 08:00 |

El horario usa la zona definida en `config/app.php`, actualmente UTC. En el servidor se necesita este cron:

```cron
* * * * * cd /ruta/del/proyecto && php artisan schedule:run >> /dev/null 2>&1
```

## Despliegue

Cada push a `main` compila los assets y sube los archivos por FTP con `.github/workflows/deploy.yml`. Requiere estos secretos en GitHub: `FTP_SERVER`, `FTP_USERNAME` y `FTP_PASSWORD`.

El despliegue **no** incluye:

- `.env`, que se configura directamente en el servidor.
- `vendor/`, que se instala o actualiza en el servidor cuando cambia `composer.lock`.
- Las migraciones, que se ejecutan aparte con `php artisan migrate --force`.

En producción usa `APP_ENV=production` y `APP_DEBUG=false`, y configura las variables `MAIL_*` para que salgan los correos.
