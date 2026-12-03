# Propuesta

Issue de origen: #11 — *[Tarea] Crea una pagina de contacto*.

## Why

El issue pide una página `/contacto` con un formulario sencillo que solicite nombre y descripción y tenga un botón de enviar. De momento el envío no tiene que hacer nada: la página sirve para tener la interfaz del formulario disponible.

## What Changes

- Nueva ruta pública `GET /contacto` que devuelve una página HTML con un formulario de contacto.
- El formulario tiene un campo **nombre** (texto), un campo **descripción** (área de texto), ambos obligatorios en el navegador (`required`), y un botón **Enviar**.
- Nueva ruta `POST /contacto` que recibe el envío (protegido con el token CSRF de Laravel) y, sin guardar ni enviar nada, redirige de vuelta a `GET /contacto`.
- Tests de feature de ambas rutas.

## Fuera de alcance

- Guardar los mensajes (sin tablas, migraciones ni modelos), enviar correos o notificaciones.
- Validación en servidor, mensajes de error o de confirmación tras el envío.
- Campos adicionales (correo, teléfono, asunto…), captcha o protección anti-spam.
- Enlace a `/contacto` desde otras páginas o un layout/menú compartido.

## Capabilities

### New Capabilities
- `contacto`: página pública `/contacto` con el formulario de contacto (nombre y descripción) y su envío.

### Modified Capabilities
<!-- Ninguna: `noticias-laravel` no cambia. -->

## Impact

- `routes/web.php`: rutas `GET /contacto` y `POST /contacto`.
- Nueva vista Blade `resources/views/contacto.blade.php`.
- `tests/Feature`: nuevo test de la página de contacto.
- Sin dependencias nuevas ni cambios en base de datos.
