# Diseño

## Context

Proyecto Laravel 13 (PHP 8.3+) con una única ruta `/` que renderiza `welcome.blade.php`. Caché configurada con la store `database` (SQLite; tabla `cache` de las migraciones por defecto). Motivación: ver `proposal.md`; requisitos: `specs/noticias-laravel/spec.md`.

Fuente elegida: API pública de dev.to, `GET https://dev.to/api/articles?tag=laravel&per_page=30`. Devuelve JSON sin autenticación; de cada artículo se usan `id`, `title`, `description`, `url`, `published_at` y `user.name`.

## Goals / Non-Goals

**Goals:**
- Aislar el acceso a la API en un servicio testeable con `Http::fake()`.
- Que un fallo de la API nunca rompa la página.

**Non-Goals:**
- Reintentos, colas o refresco en segundo plano de la caché.
- Fuente configurable o varias fuentes.
- Layout compartido o refactor de `welcome.blade.php`.

## Decisions

1. **Fuente: API de dev.to**. JSON estable, sin clave, filtrable por etiqueta `laravel` y con resumen y autor.
   - *Alternativas*: RSS de Laravel News (requiere parsear XML y tiene menos campos estructurados); Hacker News vía Algolia (sin resumen y con resultados poco centrados en Laravel); catálogo fijo (descartado en la Puerta 1).
2. **Servicio `App\Services\NoticiasLaravel`** con:
   - `todas(): array` — `Cache::remember('noticias-laravel', 600, ...)` sobre la llamada `Http::timeout(5)->acceptJson()->get(...)`. Normaliza cada artículo a `['titulo', 'resumen', 'autor', 'fecha' (Carbon), 'url']` y descarta los que no tengan título o URL.
   - En caché solo se guardan valores primitivos (la fecha como texto ISO 8601) y `todas()` la convierte a `Carbon` tras leerla: Laravel 13 no deserializa objetos de clases no permitidas en `cache.serializable_classes`, y una fecha `Carbon` cacheada llegaba como objeto incompleto.
   - `aleatorias(int $cantidad = 5): array` — `Arr::random($todas, min($cantidad, count($todas)))`, que devuelve elementos distintos, seguido de `shuffle`.
   - Errores: si la respuesta no es exitosa, lanza una excepción de conexión o el JSON no es una lista, se registra un `Log::warning` y se lanza la excepción fuera del `remember` para que **no** se cachee; `aleatorias()` la captura y devuelve `[]`. Una lista vacía devuelta por la API tampoco se cachea.
3. **Ruta con closure** `Route::get('/ejemplo', ...)->name('ejemplo')` que resuelve el servicio por inyección y pasa `noticias` a la vista `ejemplo`.
4. **Vista `resources/views/ejemplo.blade.php`** independiente: `<article data-testid="noticia">` por noticia, `<time datetime>` con fecha `d/m/Y`, enlace `target="_blank" rel="noopener noreferrer"`. Si no hay noticias, muestra `data-testid="noticias-error"` con «No se han podido cargar las noticias. Inténtalo más tarde.». Todo el texto externo se imprime con `{{ }}` (escapado).
5. **Tests** (sin red; `Http::preventStrayRequests()`):
   - Feature `/ejemplo`: 200 + título; 5 noticias con todos los campos y enlaces; 2 noticias cuando la API devuelve 2; error 500 → mensaje; segunda petición no llama a la API (`Http::assertSentCount(1)`); tras un fallo, la siguiente petición vuelve a llamar.
   - Unit del servicio: unicidad, pertenencia y variación en 20 llamadas con 10 artículos falsos.

## Risks / Trade-offs

- [La API de dev.to cambia, limita peticiones o cae] → Caché de 10 min reduce peticiones; el estado de error mantiene la página operativa.
- [Contenido de terceros en la página] → Solo texto plano escapado por Blade; no se renderiza HTML del artículo.
- [Primera visita lenta si la API tarda] → Timeout de 5 s acota la espera.
- [Objetos en caché que no se deserializan] → Solo primitivos en caché; test de regresión con una store que serializa.
- [Test de aleatoriedad intermitente] → Variación comprobada sobre 20 llamadas con 10 artículos; probabilidad de falso fallo despreciable.
