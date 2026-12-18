# Eventia — Sistema de Reservación de Eventos

Proyecto académico desarrollado en PHP y MySQL para administrar eventos, clientes y reservaciones.

## Requisitos

- PHP 8.1 o superior con extensiones PDO y PDO_MySQL.
- MySQL 8 / MariaDB 10.4 o superior.
- XAMPP, Laragon o un servidor compatible.

## Instalación local

1. Crea una base de datos ejecutando el contenido de `schema.sql` en phpMyAdmin o MySQL.
2. Si usas valores distintos a los predeterminados, configura las variables `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS`.
3. Copia el proyecto dentro de `htdocs` (XAMPP) o `www` (Laragon).
4. Abre `http://localhost/eventosapp/`.

También puedes probarlo sin MySQL con `php -S localhost:8000`; si la conexión MySQL falla, se crea automáticamente una base SQLite local en `storage/eventos.sqlite`.

## Funcionalidades

- Panel de resumen con métricas.
- Alta y eliminación de eventos.
- Alta y eliminación de clientes con validación de correo.
- Creación y cancelación de reservaciones.
- Prevención de reservaciones duplicadas.
- Diseño responsive y mensajes de estado.

## Estructura

- `index.php`: interfaz, rutas y operaciones CRUD.
- `config.php`: conexión PDO y utilidades.
- `schema.sql`: base de datos MySQL.
- `assets/styles.css`: diseño visual.
