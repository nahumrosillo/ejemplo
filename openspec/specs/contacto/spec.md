# contacto Specification

## Purpose

Ofrece una página pública en `/contacto` con un formulario sencillo para que un visitante escriba su nombre y una descripción y lo envíe.

## Requirements

### Requirement: La página /contacto existe
El sistema SHALL servir una página HTML pública en la ruta `GET /contacto`, accesible sin autenticación, con un título visible de contacto.

#### Scenario: Un visitante abre la página de contacto
- **WHEN** un visitante sin sesión hace `GET /contacto`
- **THEN** el sistema responde con estado 200 y contenido HTML
- **AND** la página contiene un título que menciona «Contacto»

### Requirement: La página tiene un formulario de contacto
La página `/contacto` SHALL contener un formulario que se envía por `POST` a `/contacto` con el token CSRF, un campo de texto `nombre` y un área de texto `descripcion`, ambos con etiqueta visible y marcados como obligatorios (`required`), y un botón de envío con el texto «Enviar».

#### Scenario: El formulario muestra sus campos
- **WHEN** un visitante hace `GET /contacto`
- **THEN** la página contiene un `<form>` con `method="POST"` y acción `/contacto`
- **AND** el formulario incluye el campo oculto `_token`
- **AND** incluye un `<input>` de texto con `name="nombre"` y `required`, con la etiqueta «Nombre»
- **AND** incluye un `<textarea>` con `name="descripcion"` y `required`, con la etiqueta «Descripción»
- **AND** incluye un botón de tipo `submit` con el texto «Enviar»

### Requirement: Enviar el formulario no tiene efectos
Al recibir `POST /contacto` el sistema SHALL NOT guardar, enviar ni procesar los datos, y SHALL redirigir al visitante a `GET /contacto`.

#### Scenario: Un visitante envía el formulario
- **WHEN** un visitante envía el formulario con nombre y descripción
- **THEN** el sistema responde con una redirección a `/contacto`
- **AND** no se guarda ningún dato ni se envía ningún correo

#### Scenario: Un visitante envía el formulario vacío
- **WHEN** se hace `POST /contacto` sin nombre ni descripción
- **THEN** el sistema responde igualmente con una redirección a `/contacto`, sin errores de validación
