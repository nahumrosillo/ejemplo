# ejemplo

Las tareas se gestionan como GitHub Issues usando la plantilla **Tarea** (etiqueta `tarea`).
Ver `CLAUDE.md` para el flujo de trabajo.

## Puesta en marcha

Proyecto [Laravel](https://laravel.com) 13 (PHP ≥ 8.3, Composer, Node.js).

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate        # SQLite por defecto (database/database.sqlite)
npm install && npm run build
php artisan serve          # http://127.0.0.1:8000
```

Alternativa todo en uno: `composer run setup` y después `composer run dev`.

Tests: `php artisan test`
