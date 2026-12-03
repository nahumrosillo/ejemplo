# Diseño

## Context

Proyecto Laravel 13 (PHP 8.3+) con rutas definidas como closures en `routes/web.php` (`/` y `/ejemplo`) y vistas Blade independientes con estilos en línea (`ejemplo.blade.php`). Motivación: ver `proposal.md`; requisitos: `specs/contacto/spec.md`.

## Goals / Non-Goals

**Goals:**
- Página `/contacto` con el formulario (nombre, descripción, Enviar) siguiendo el estilo de `/ejemplo`.
- Que enviar el formulario no produzca errores (ni 405 ni 419) y deje al visitante en la misma página.

**Non-Goals:**
- Controlador, Form Request, modelo o persistencia.
- Layout compartido o refactor de las vistas existentes.

## Decisions

1. **Rutas con closure**, como las existentes:
   - `Route::view('/contacto', 'contacto')->name('contacto')` para mostrar la página.
   - `Route::post('/contacto', fn () => redirect()->route('contacto'))->name('contacto.enviar')` para el envío.
   - *Alternativas*: formulario sin `action`/`method` (GET a la misma URL, deja los datos en la query string) o impedir el envío con JavaScript (añade JS sin necesidad). Se elige POST + redirección (patrón Post/Redirect/Get): es el comportamiento estándar de un formulario Laravel, permite añadir lógica en el futuro solo cambiando el closure, y no expone los datos en la URL.
2. **CSRF**: el formulario incluye `@csrf`; la ruta POST está en el grupo `web`, así que el middleware CSRF la protege. No se excluye la ruta del middleware.
3. **Sin validación en servidor**: el issue indica que el envío no hace nada, así que la validación se limita a `required` en HTML. No se muestra mensaje de confirmación.
4. **Vista `resources/views/contacto.blade.php`** independiente, con estilos en línea parecidos a `ejemplo.blade.php`: `<h1>Contacto</h1>`, `<form method="POST" action="{{ route('contacto.enviar') }}">`, `<label for="nombre">Nombre</label>` + `<input type="text" id="nombre" name="nombre" required>`, `<label for="descripcion">Descripción</label>` + `<textarea id="descripcion" name="descripcion" required>`, `<button type="submit">Enviar</button>`.
5. **Tests** (`tests/Feature/ContactoTest.php`):
   - `GET /contacto` → 200, título «Contacto».
   - El HTML contiene el formulario POST a `/contacto`, `_token`, `name="nombre"`, `name="descripcion"`, `required` y el botón «Enviar».
   - `POST /contacto` con y sin datos → redirección a `/contacto`. En el entorno de tests Laravel omite la verificación CSRF, así que el test del envío no necesita token.

## Risks / Trade-offs

- [El visitante no recibe confirmación al enviar y puede pensar que ha fallado] → Aceptado: el issue pide explícitamente que no haga nada; un mensaje de confirmación queda fuera de alcance.
- [Ruta POST sin uso real] → Es mínima y protegida por CSRF; no procesa datos, así que no abre superficie de ataque relevante.
