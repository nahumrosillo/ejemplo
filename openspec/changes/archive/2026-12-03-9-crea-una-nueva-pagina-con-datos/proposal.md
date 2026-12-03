# Propuesta

Issue de origen: #9 — *[Tarea] Crea una nueva pagina con datos de ejemplos*.

## Why

El issue pide una nueva ruta `/ejemplo` que muestre información aleatoria sobre noticias de Laravel. En la revisión de la Puerta 1 se decidió que las noticias sean reales, obtenidas de una API web pública, en lugar de un catálogo inventado.

## What Changes

- Nueva ruta pública `GET /ejemplo` que devuelve una página HTML.
- La página obtiene noticias recientes sobre Laravel de la API pública de dev.to (artículos con la etiqueta `laravel`) y muestra 5 elegidas al azar en cada petición, con título, resumen, autor, fecha y enlace a la noticia original.
- Las noticias recibidas se guardan en caché durante 10 minutos para no llamar a la API en cada visita.
- Si la API no está disponible, la página se muestra igualmente con un mensaje de que no se han podido cargar las noticias.
- Tests de feature que simulan la API (sin acceso a la red).

## Fuera de alcance

- Persistencia propia: no hay tablas, migraciones ni modelos para las noticias (solo la caché).
- Administración de noticias, paginación, búsqueda o página de detalle (el enlace lleva a la noticia original).
- Elegir la fuente desde configuración o combinar varias fuentes.
- Enlace a `/ejemplo` desde la página de inicio.

## Capabilities

### New Capabilities
- `noticias-laravel`: página pública `/ejemplo` que muestra una selección aleatoria de noticias reales sobre Laravel obtenidas de una fuente web.

### Modified Capabilities
<!-- Ninguna: no hay specs existentes que cambien. -->

## Impact

- `routes/web.php`: nueva ruta `/ejemplo`.
- Nuevo servicio que consume la API de dev.to (`https://dev.to/api/articles?tag=laravel`) con el cliente HTTP de Laravel; nueva vista Blade. Sin dependencias de Composer nuevas.
- Dependencia externa en tiempo de ejecución: disponibilidad de la API de dev.to (mitigada con caché y estado de error).
- `tests/Feature`: nuevos tests de la página.
