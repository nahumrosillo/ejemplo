# Tareas

## 1. Rutas

- [x] 1.1 Añadir en `routes/web.php` `Route::view('/contacto', 'contacto')->name('contacto')` y `Route::post('/contacto', ...)->name('contacto.enviar')` que redirige a `route('contacto')` sin procesar los datos; verificar con `php artisan route:list --path=contacto`

## 2. Vista

- [x] 2.1 Crear `resources/views/contacto.blade.php` (estilo similar a `ejemplo.blade.php`) con `<h1>Contacto</h1>` y un `<form method="POST" action="{{ route('contacto.enviar') }}">` con `@csrf`, `<label for="nombre">Nombre</label>` + `<input type="text" id="nombre" name="nombre" required>`, `<label for="descripcion">Descripción</label>` + `<textarea id="descripcion" name="descripcion" required>` y `<button type="submit">Enviar</button>`

## 3. Tests

- [x] 3.1 Crear `tests/Feature/ContactoTest.php`: `GET /contacto` → 200 con título «Contacto»
- [x] 3.2 Test del formulario: POST a `/contacto`, campo `_token`, `input` `nombre` con `required` y etiqueta «Nombre», `textarea` `descripcion` con `required` y etiqueta «Descripción», botón submit «Enviar»
- [x] 3.3 Tests del envío: `POST /contacto` con datos y sin datos → redirección a `/contacto` sin errores de sesión

## 4. Comprobación final

- [x] 4.1 Ejecutar `php artisan test` y verificar que toda la suite está en verde
- [x] 4.2 Abrir `/contacto` en local, enviar el formulario y verificar que vuelve a la página sin errores (ni 405 ni 419)
- [x] 4.3 Comprobar el criterio de aceptación del issue #11: «Existe /contacto y tiene un formulario»

## Workflow follow-up

- Puerta 2: revisión humana de la implementación.
- Archivar el change con `openspec-archive-change` y abrir el PR contra `develop` con `Closes #11`.
