# Player Notes

Modulo Laravel para gestionar notas internas de jugadores con permisos por rol, confidencialidad, adjuntos y auditoria.

## Funcionalidades

- Crear, editar y eliminar notas.
- Marcar notas como confidenciales.
- Subir adjuntos (imagenes, PDF, Office, audio y video).
- Ver historial/auditoria de cambios de notas y adjuntos.
- Controlar acceso por rol y permisos.

## Stack Tecnico

- PHP 8.3
- Laravel 10
- Livewire 3
- PostgreSQL 16
- Spatie Permission
- Spatie Activitylog
- Spatie Medialibrary
- Vite + Tailwind + Alpine

## Quick Start

Tienes dos formas de levantar el proyecto:

1. Con Docker (recomendado, mas simple y consistente).
2. Sin Docker (entorno local con PHP/PostgreSQL instalados).

Ambas rutas quedan documentadas abajo con pasos copy/paste.

## Instalacion Con Docker (Recomendada)

### 1. Requisitos

- Docker
- Docker Compose

### 2. Clonar y entrar al proyecto

```bash
git clone <URL_DEL_REPO>
cd player-notes
```

### 3. Primer arranque con migraciones y seeders

Este comando construye la imagen, levanta contenedores, migra y siembra datos iniciales:

```bash
RUN_MIGRATIONS=1 RUN_SEEDERS=1 docker compose up --build
```

### 4. Accesos

- App: `http://localhost:8000`
- Login: `http://localhost:8000/login`
- PostgreSQL desde host:
  - Host: `127.0.0.1`
  - Port: `5433`
  - Database: `player_notes`
  - User: `postgres`
  - Password: `postgres`

### 5. Arranques posteriores

Cuando ya corriste migraciones/seeders al menos una vez:

```bash
docker compose up
```

### 6. Comandos utiles con Docker

```bash
# Ver logs de la app
docker compose logs -f app

# Ejecutar comandos artisan dentro del contenedor
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
docker compose exec app php artisan test

# Detener contenedores
docker compose down

# Detener y borrar volumen de BD (reseteo total)
docker compose down -v
```

## Instalacion Sin Docker

### 1. Requisitos

- PHP `8.3` (obligatorio)
- Composer `2.x`
- Node.js `18+` y npm
- PostgreSQL `16` (o compatible con driver `pgsql`)
- Extensiones PHP minimas:
  - `pdo_pgsql`
  - `zip`
  - `exif`
  - `gd`

### 2. Clonar e instalar dependencias

```bash
git clone <URL_DEL_REPO>
cd player-notes
composer install
npm install
```

### 3. Configurar variables de entorno

```bash
cp .env.example .env
php artisan key:generate
```

Edita `.env` y asegura al menos estos valores:

```dotenv
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=player_notes
DB_USERNAME=postgres
DB_PASSWORD=postgres

FILESYSTEM_DISK=public
MEDIA_DISK=public
QUEUE_CONNECTION=sync
```

### 4. Crear base de datos y cargar datos

```bash
# Si no existe la BD
createdb -U postgres player_notes

# Migrar + seed de datos iniciales
php artisan migrate --seed
```

### 5. Levantar backend y frontend

En terminal 1:

```bash
php artisan serve
```

En terminal 2:

```bash
npm run dev
```

Luego entra a:

- `http://127.0.0.1:8000/login`

## Usuarios de Prueba

- `admin@casino.com` / `password`
- `agent@casino.com` / `password`
- `agent.viewer@casino.com` / `password` (solo lectura)
- `supervisor@casino.com` / `password`
- `player1@casino.com` a `player10@casino.com` / `password`

Nota: el registro publico esta deshabilitado. Solo existe login con usuarios seed.

## Roles y Permisos

Permisos:

- `view player notes`
- `view player note audit`
- `create player notes`
- `view confidential player notes`
- `delete player notes`

Roles:

- `admin`
- `agent`
- `agent_viewer`
- `supervisor`
- `player`

Asignacion por rol (seed actual):

- `admin`: todos los permisos.
- `agent`: ver + crear + ver auditoría.
- `agent_viewer`: solo ver.
- `supervisor`: ver + crear + ver auditoría + ver confidenciales + eliminar.
- `player`: sin permisos de gestion de notas.

## Arquitectura (Resumen)

- `app/Livewire`: componentes de UI/estado.
- `app/Livewire/Forms`: validacion de formularios.
- `app/Services`: logica de negocio.
- `app/Repositories`: acceso a datos.
- `app/DTOs`: contratos de entrada/salida.
- `app/Policies`: autorizacion.
- `app/Support`: ACL y utilidades transversales.

## Adjuntos y Auditoria

- Adjuntos en coleccion `adjuntos` (Medialibrary).
- Se audita:
  - creacion/edicion/eliminacion de nota
  - adjuntos agregados
  - adjuntos eliminados
- En linea de tiempo:
  - adjuntos existentes son clicables
  - adjuntos eliminados quedan como historico no clicable

## Tests

Con Docker:

```bash
docker compose exec app php artisan test
```

Sin Docker:

```bash
php artisan test
```

## Troubleshooting Rapido

- Error de version PHP: este proyecto requiere `PHP >= 8.3`.
- Puerto ocupado `8000`: cambia el mapeo en `docker-compose.yml` o usa otro puerto en `php artisan serve --port=8080`.
- Puerto ocupado `5433` en Docker: cambia `5433:5432` en `docker-compose.yml`.
- No aparecen usuarios de prueba: ejecuta `php artisan db:seed` (o levanta Docker con `RUN_SEEDERS=1`).
- Quieres reiniciar todo en Docker: `docker compose down -v` y luego `RUN_MIGRATIONS=1 RUN_SEEDERS=1 docker compose up --build`.

## Notas Tecnicas

- El cache de notas se versiona por jugador para invalidacion selectiva.
- Se evita `Cache::flush()` global.
- El modulo inicia en login y `dashboard` redirige a `/players`.
