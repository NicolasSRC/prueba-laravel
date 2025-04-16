# Project CRUD API

## Descripción
API RESTful desarrollada con Laravel para gestionar actividades de proyectos tecnológicos. Incluye autenticación JWT y soporta operaciones CRUD.

## Instalación
1. Clonar el repositorio.
2. Instalar dependencias: `composer install`.
3. Configurar `.env` con la conexión a MySQL y `JWT_SECRET`.
4. Ejecutar migraciones: `php artisan migrate`.
6. Iniciar el servidor: `php artisan serve`.

## Endpoints
- **POST /api/register**: Registrar un usuario.
- **POST /api/login**: Iniciar sesión y obtener token JWT.
- **POST /api/logout**: Cerrar sesión.
- **GET /api/activities**: Listar actividades (con paginación y filtros).
- **POST /api/activities**: Crear una actividad.
- **GET /api/activities/{id}**: Mostrar una actividad.
- **PUT /api/activities/{id}**: Actualizar una actividad.
- **DELETE /api/activities/{id}**: Eliminar una actividad.
- **GET /api/protected**: Ruta de ejemplo protegida por JWT.

## Notas
- Usa Eloquent para relaciones entre modelos.
- Validaciones con Form Requests.
- Paginación y filtros implementados en el listado de actividades.