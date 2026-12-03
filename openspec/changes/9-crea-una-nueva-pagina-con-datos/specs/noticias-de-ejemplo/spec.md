# Spec Delta

## Purpose

Ofrece una página pública de demostración en `/ejemplo` que muestra noticias de ejemplo sobre Laravel seleccionadas al azar.

## ADDED Requirements

### Requirement: La página /ejemplo existe
El sistema SHALL servir una página HTML pública en la ruta `GET /ejemplo`, accesible sin autenticación, con un título visible que indique que son noticias de ejemplo sobre Laravel.

#### Scenario: Un visitante abre la página
- **WHEN** un visitante sin sesión hace `GET /ejemplo`
- **THEN** el sistema responde con estado 200 y contenido HTML
- **AND** la página contiene un título que menciona las noticias de Laravel

### Requirement: La página muestra noticias de ejemplo
La página SHALL mostrar entre 3 y 5 noticias de ejemplo sobre Laravel; cada noticia MUST incluir un título, un resumen y una fecha de publicación.

#### Scenario: La página muestra información
- **WHEN** un visitante hace `GET /ejemplo`
- **THEN** la página muestra al menos 3 y como máximo 5 noticias
- **AND** cada noticia muestra su título, su resumen y su fecha

### Requirement: La selección de noticias es aleatoria
Las noticias mostradas SHALL elegirse al azar en cada petición a partir de un conjunto de noticias de ejemplo mayor que el número mostrado, sin repetir una misma noticia en la misma página.

#### Scenario: Noticias sin repetir
- **WHEN** un visitante hace `GET /ejemplo`
- **THEN** todas las noticias mostradas pertenecen al conjunto de noticias de ejemplo
- **AND** ninguna noticia aparece más de una vez en la página

#### Scenario: La selección varía entre peticiones
- **WHEN** un visitante hace `GET /ejemplo` varias veces
- **THEN** la selección u orden de las noticias mostradas no es siempre la misma
