# Tareas

## 1. Servicio de noticias

- [ ] 1.1 Crear `App\Services\NoticiasLaravel::todas()` que consulta `https://dev.to/api/articles?tag=laravel&per_page=30` con `Http::timeout(5)`, normaliza cada artículo (titulo, resumen, autor, fecha, url) y descarta los que no tengan título o URL; verificar con un unit test con `Http::fake()` que normaliza y descarta correctamente
- [ ] 1.2 Cachear la respuesta 10 minutos con `Cache::remember` sin cachear errores ni listas vacías; verificar con unit tests que una segunda llamada no consulta la API (`Http::assertSentCount(1)`) y que tras un error se vuelve a consultar
- [ ] 1.3 Implementar `aleatorias(int $cantidad = 5)` (sin repetidos, mezcla, `[]` y `Log::warning` si la fuente falla o devuelve JSON inválido); verificar con unit tests de unicidad, pertenencia, menos de 5 noticias, variación en 20 llamadas y error 500 → `[]`

## 2. Página /ejemplo

- [ ] 2.1 Añadir la ruta `GET /ejemplo` (nombre `ejemplo`) en `routes/web.php` que pasa `aleatorias()` a la vista `ejemplo`; verificar con `php artisan route:list --path=ejemplo`
- [ ] 2.2 Crear `resources/views/ejemplo.blade.php` con título, una `<article data-testid="noticia">` por noticia (título, resumen, autor, `<time datetime>` en `d/m/Y`, enlace `target="_blank" rel="noopener noreferrer"`) y el mensaje `data-testid="noticias-error"` cuando no hay noticias; verificar con feature tests (`Http::preventStrayRequests()`) de 200 + título, 5 noticias con todos los campos, 2 noticias, error 500 → 200 con mensaje, caché entre peticiones y escapado de HTML en los textos

## 3. Comprobación final

- [ ] 3.1 Ejecutar `php artisan test` y verificar que toda la suite está en verde
- [ ] 3.2 Abrir `/ejemplo` en local contra la API real y verificar que muestra 5 noticias de Laravel
- [ ] 3.3 Comprobar el criterio de aceptación del issue #9: «La pagina existe y muestra informacion»

## Workflow follow-up

- Puerta 2: revisión humana de la implementación.
- Archivar el change con `openspec-archive-change` y abrir el PR contra `develop` con `Closes #9`.
