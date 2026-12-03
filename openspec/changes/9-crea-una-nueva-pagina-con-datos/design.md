# Diseño

## Context

Proyecto Laravel 13 (PHP 8.3+) con una única ruta `/` que renderiza `welcome.blade.php` e incluye parciales de `resources/views/partials`. No hay specs previas ni base de datos usada por la web. `fakerphp/faker` solo está en `require-dev`, así que no está disponible en producción. Motivación: ver `proposal.md`; requisitos: `specs/noticias-de-ejemplo/spec.md`.

## Goals / Non-Goals

**Goals:**
- Página `/ejemplo` autocontenida, sin dependencias nuevas, fácil de testear.
- Datos de ejemplo en un único sitio, reutilizables y testeables por separado.

**Non-Goals:**
- Layout compartido o refactor de `welcome.blade.php`.
- Inyectar una semilla para hacer determinista la aleatoriedad en producción.

## Decisions

1. **Fuente de datos: clase PHP con un catálogo fijo** (`App\Support\NoticiasDeEjemplo`) con ~8 noticias (título, resumen, fecha) y un método `aleatorias(int $cantidad = 4): array` que usa `Arr::random($catalogo, $cantidad)` + `shuffle`.
   - *Alternativas*: Faker (solo dev, y generaría texto sin sentido, no "sobre Laravel"); fichero `config/` (mezcla datos de demo con configuración); BD + seeder (fuera de alcance, añade migraciones). La clase es lo más simple y testeable.
   - `Arr::random` con cantidad devuelve elementos distintos, lo que cumple "sin repetir".
2. **Ruta con closure** en `routes/web.php` que pasa `NoticiasDeEjemplo::aleatorias()` a la vista `ejemplo`, con nombre `ejemplo`. Coherente con la ruta `/` existente; no justifica un controlador.
3. **Vista `resources/views/ejemplo.blade.php`** independiente, con HTML semántico (`<article>` por noticia, `<time datetime>`), estilos inline mínimos y atributos `data-testid="noticia"` para los tests. Fecha formateada `d/m/Y`.
4. **Tests**: feature test de `/ejemplo` (200, título, 3–5 noticias con título/resumen/fecha, sin repetidos y todas del catálogo) y unit test de `NoticiasDeEjemplo` (cantidad, unicidad, variación en varias llamadas).

## Risks / Trade-offs

- [Test de aleatoriedad intermitente] → Comprobar variación sobre muchas llamadas (p. ej. 20) en el catálogo de 8 elementos; la probabilidad de 20 resultados idénticos es despreciable.
- [Datos ficticios que parecen reales] → La página indica explícitamente que son noticias de ejemplo.
