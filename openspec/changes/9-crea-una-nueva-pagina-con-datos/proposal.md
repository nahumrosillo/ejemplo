# Propuesta

Issue de origen: #9 — *[Tarea] Crea una nueva pagina con datos de ejemplos*.

## Why

El issue pide una nueva ruta `/ejemplo` que muestre información aleatoria sobre noticias de Laravel. Sirve como página de demostración con contenido de ejemplo, sin depender de fuentes externas.

## What Changes

- Nueva ruta pública `GET /ejemplo` que devuelve una página HTML.
- La página muestra un listado de noticias de ejemplo sobre Laravel (título, resumen y fecha), elegidas al azar en cada petición a partir de un conjunto fijo de noticias de muestra.
- Tests de feature que comprueban que la página existe y muestra noticias.

## Fuera de alcance

- Noticias reales: no se consulta ninguna API, RSS ni servicio externo.
- Persistencia: no hay base de datos, migraciones ni modelos para las noticias.
- Administración (crear, editar o borrar noticias), paginación, búsqueda o detalle de cada noticia.
- Enlace a `/ejemplo` desde la página de inicio.

## Capabilities

### New Capabilities
- `noticias-de-ejemplo`: página pública `/ejemplo` que muestra una selección aleatoria de noticias de ejemplo sobre Laravel.

### Modified Capabilities
<!-- Ninguna: no hay specs existentes que cambien. -->

## Impact

- `routes/web.php`: nueva ruta `/ejemplo`.
- Nueva vista Blade y una fuente de datos de ejemplo en PHP (sin dependencias nuevas).
- `tests/Feature`: nuevo test de la página.
