<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Contacto · {{ config('app.name', 'Laravel') }}</title>

        <style>
            body {
                margin: 0;
                padding: 2rem 1rem;
                font-family: ui-sans-serif, system-ui, sans-serif;
                background: #fdfdfc;
                color: #1b1b18;
            }

            .contacto {
                max-width: 36rem;
                margin: 0 auto;
            }

            .contacto__titulo {
                margin: 0 0 1.5rem;
                font-size: 1.75rem;
            }

            .contacto__formulario {
                padding: 1.25rem;
                border: 1px solid #e3e3e0;
                border-left: 4px solid #f53003;
                border-radius: 0.5rem;
                background: #fff;
            }

            .contacto__campo {
                margin-bottom: 1rem;
            }

            .contacto__campo label {
                display: block;
                margin-bottom: 0.375rem;
                font-weight: 600;
            }

            .contacto__campo input,
            .contacto__campo textarea {
                box-sizing: border-box;
                width: 100%;
                padding: 0.5rem 0.75rem;
                border: 1px solid #d4d4d0;
                border-radius: 0.375rem;
                font: inherit;
            }

            .contacto__boton {
                padding: 0.5rem 1.25rem;
                border: 0;
                border-radius: 0.375rem;
                background: #f53003;
                color: #fff;
                font: inherit;
                font-weight: 600;
                cursor: pointer;
            }
        </style>
    </head>
    <body>
        <main class="contacto">
            <h1 class="contacto__titulo">Contacto</h1>

            <form class="contacto__formulario" method="POST" action="{{ route('contacto.enviar') }}">
                @csrf

                <div class="contacto__campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="contacto__campo">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="5" required></textarea>
                </div>

                <button type="submit" class="contacto__boton">Enviar</button>
            </form>
        </main>
    </body>
</html>
