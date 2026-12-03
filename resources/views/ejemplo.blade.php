<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Noticias de Laravel · {{ config('app.name', 'Laravel') }}</title>

        <style>
            body {
                margin: 0;
                padding: 2rem 1rem;
                font-family: ui-sans-serif, system-ui, sans-serif;
                background: #fdfdfc;
                color: #1b1b18;
            }

            .noticias {
                max-width: 48rem;
                margin: 0 auto;
            }

            .noticias__titulo {
                margin: 0 0 0.25rem;
                font-size: 1.75rem;
            }

            .noticias__fuente {
                margin: 0 0 1.5rem;
                color: #706f6c;
            }

            .noticia {
                margin-bottom: 1rem;
                padding: 1rem 1.25rem;
                border: 1px solid #e3e3e0;
                border-left: 4px solid #f53003;
                border-radius: 0.5rem;
                background: #fff;
            }

            .noticia__titulo {
                margin: 0 0 0.5rem;
                font-size: 1.125rem;
            }

            .noticia__titulo a {
                color: inherit;
            }

            .noticia__resumen {
                margin: 0 0 0.5rem;
            }

            .noticia__meta {
                margin: 0;
                font-size: 0.875rem;
                color: #706f6c;
            }

            .noticias__error {
                padding: 1rem 1.25rem;
                border-radius: 0.5rem;
                background: #fff2f2;
                color: #8a1c1c;
            }
        </style>
    </head>
    <body>
        <main class="noticias">
            <h1 class="noticias__titulo">Noticias de Laravel</h1>
            <p class="noticias__fuente">
                Una selección aleatoria de artículos recientes publicados en
                <a href="https://dev.to/t/laravel" target="_blank" rel="noopener noreferrer">dev.to</a>.
            </p>

            @forelse ($noticias as $noticia)
                <article class="noticia" data-testid="noticia">
                    <h2 class="noticia__titulo">
                        <a href="{{ $noticia['url'] }}" target="_blank" rel="noopener noreferrer">{{ $noticia['titulo'] }}</a>
                    </h2>
                    @if ($noticia['resumen'] !== '')
                        <p class="noticia__resumen">{{ $noticia['resumen'] }}</p>
                    @endif
                    <p class="noticia__meta">
                        @if ($noticia['autor'] !== '')
                            <span class="noticia__autor">{{ $noticia['autor'] }}</span>
                        @endif
                        @if ($noticia['fecha'])
                            · <time datetime="{{ $noticia['fecha']->toIso8601String() }}">{{ $noticia['fecha']->format('d/m/Y') }}</time>
                        @endif
                    </p>
                </article>
            @empty
                <p class="noticias__error" data-testid="noticias-error">
                    No se han podido cargar las noticias. Inténtalo más tarde.
                </p>
            @endforelse
        </main>
    </body>
</html>
