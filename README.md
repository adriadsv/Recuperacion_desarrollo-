# Gestión de proyectos - CreaTech

Aplicación web sencilla para gestionar **proyectos** y sus **tareas**.

## Qué se puede hacer

- **Ver proyectos** (nombre, cliente, fechas, estado).
- **Crear y editar proyectos**.
- Entrar al **detalle del proyecto** y ver sus **tareas**.
- **Agregar y editar tareas** (prioridad, estado).

## Estructura (MVC)

- **Modelos**:
  - `app/Models/Proyecto.php`
  - `app/Models/Tarea.php`
- **Controladores**:
  - `app/Http/Controllers/ProyectoControlador.php`
  - `app/Http/Controllers/TareaControlador.php`
- **Vistas**:
  - `resources/views/proyectos/*`
  - `resources/views/tareas/*`

## Base de datos

- Tablas: `proyectos`, `tareas`
- Migraciones:
  - `database/migrations/2026_01_29_000100_crear_tabla_proyectos.php`
  - `database/migrations/2026_01_29_000101_crear_tabla_tareas.php`
- Script SQL (opcional): `database/creaTech.sql`

## Cómo correrlo (rápido)

1. Configurar `.env` con la base (MySQL en XAMPP o SQLite).
2. Correr migraciones:
   - `php artisan migrate`
3. Levantar servidor:
   - `php artisan serve`
4. Abrir:
   - `http://127.0.0.1:8000/`
