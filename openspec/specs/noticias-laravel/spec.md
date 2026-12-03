# noticias-laravel Specification

## Purpose

Ofrece una página pública en `/ejemplo` que muestra noticias reales sobre Laravel, obtenidas de una fuente web y seleccionadas al azar en cada visita.

## Requirements


### Requirement: La página /ejemplo existe
El sistema SHALL servir una página HTML pública en la ruta `GET /ejemplo`, accesible sin autenticación, con un título visible que indique que son noticias de Laravel.

#### Scenario: Un visitante abre la página
- **WHEN** un visitante sin sesión hace `GET /ejemplo`
- **THEN** el sistema responde con estado 200 y contenido HTML
- **AND** la página contiene un título que menciona las noticias de Laravel

### Requirement: La página muestra noticias de una fuente web
La página SHALL mostrar hasta 5 noticias sobre Laravel obtenidas de la fuente web; cada noticia MUST incluir título, resumen, autor, fecha de publicación y un enlace a la noticia original que se abre en una pestaña nueva.

#### Scenario: La página muestra información
- **GIVEN** la fuente web devuelve al menos 5 noticias
- **WHEN** un visitante hace `GET /ejemplo`
- **THEN** la página muestra exactamente 5 noticias
- **AND** cada noticia muestra su título, resumen, autor y fecha, y enlaza a su URL original con `target="_blank"`

#### Scenario: La fuente devuelve menos de 5 noticias
- **GIVEN** la fuente web devuelve 2 noticias
- **WHEN** un visitante hace `GET /ejemplo`
- **THEN** la página muestra esas 2 noticias

### Requirement: La selección de noticias es aleatoria
Las noticias mostradas SHALL elegirse al azar en cada petición entre las recibidas de la fuente, sin repetir una misma noticia en la misma página.

#### Scenario: Noticias sin repetir
- **GIVEN** la fuente web devuelve más de 5 noticias
- **WHEN** un visitante hace `GET /ejemplo`
- **THEN** todas las noticias mostradas pertenecen a las recibidas de la fuente
- **AND** ninguna noticia aparece más de una vez en la página

#### Scenario: La selección varía entre peticiones
- **GIVEN** la fuente web devuelve más de 5 noticias
- **WHEN** un visitante hace `GET /ejemplo` varias veces
- **THEN** la selección u orden de las noticias mostradas no es siempre la misma

### Requirement: Las noticias recibidas se guardan en caché
El sistema SHALL guardar en caché durante 10 minutos las noticias recibidas de la fuente y no volver a consultarla mientras la caché sea válida; la selección aleatoria se repite igualmente en cada petición.

#### Scenario: Segunda visita dentro de la caché
- **GIVEN** un visitante ya ha hecho `GET /ejemplo` con la fuente disponible
- **WHEN** otro visitante hace `GET /ejemplo` antes de 10 minutos
- **THEN** el sistema no vuelve a consultar la fuente web

### Requirement: La página funciona aunque la fuente no esté disponible
Si la fuente responde con error, no responde en 5 segundos o devuelve datos inválidos, la página SHALL responder con estado 200 y un mensaje de que no se han podido cargar las noticias; ese fallo MUST NOT guardarse en caché.

#### Scenario: La fuente devuelve un error
- **GIVEN** la fuente web responde con estado 500
- **WHEN** un visitante hace `GET /ejemplo`
- **THEN** el sistema responde con estado 200
- **AND** la página muestra el mensaje de que no se han podido cargar las noticias

#### Scenario: Recuperación tras un fallo
- **GIVEN** una petición anterior a `GET /ejemplo` falló porque la fuente no estaba disponible
- **WHEN** la fuente vuelve a estar disponible y un visitante hace `GET /ejemplo`
- **THEN** el sistema vuelve a consultar la fuente y muestra las noticias
