<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Noticias recientes sobre Laravel obtenidas de la API pública de dev.to.
 */
class NoticiasLaravel
{
    public const URL = 'https://dev.to/api/articles';

    public const CLAVE_CACHE = 'noticias-laravel';

    public const SEGUNDOS_CACHE = 600;

    public const TIMEOUT = 5;

    /**
     * Devuelve todas las noticias recibidas (cacheadas 10 minutos).
     *
     * Los errores y las listas vacías no se cachean: se lanza una excepción.
     * En la caché solo se guardan valores primitivos (la fecha como texto ISO 8601),
     * porque la caché no deserializa objetos de clases no permitidas.
     *
     * @return list<array{titulo: string, resumen: string, autor: string, fecha: ?Carbon, url: string}>
     *
     * @throws Throwable si la fuente falla o devuelve datos inválidos
     */
    public function todas(): array
    {
        return array_map(
            fn (array $noticia) => ['fecha' => $noticia['fecha'] !== null ? Carbon::parse($noticia['fecha']) : null] + $noticia,
            $this->cacheadas()
        );
    }

    /**
     * @return list<array{titulo: string, resumen: string, autor: string, fecha: ?string, url: string}>
     */
    private function cacheadas(): array
    {
        return Cache::remember(self::CLAVE_CACHE, self::SEGUNDOS_CACHE, function (): array {
            $articulos = Http::timeout(self::TIMEOUT)
                ->acceptJson()
                ->get(self::URL, ['tag' => 'laravel', 'per_page' => 30])
                ->throw()
                ->json();

            if (! is_array($articulos) || ! array_is_list($articulos)) {
                throw new RuntimeException('La API de dev.to no ha devuelto una lista de artículos.');
            }

            $noticias = array_values(array_filter(array_map($this->normalizar(...), $articulos)));

            if ($noticias === []) {
                throw new RuntimeException('La API de dev.to no ha devuelto noticias válidas.');
            }

            return $noticias;
        });
    }

    /**
     * Devuelve hasta $cantidad noticias distintas elegidas al azar, o [] si la fuente falla.
     *
     * @return list<array{titulo: string, resumen: string, autor: string, fecha: ?Carbon, url: string}>
     */
    public function aleatorias(int $cantidad = 5): array
    {
        try {
            $noticias = $this->todas();
        } catch (Throwable $e) {
            Log::warning('No se han podido obtener las noticias de Laravel.', ['error' => $e->getMessage()]);

            return [];
        }

        $seleccion = Arr::wrap(Arr::random($noticias, min($cantidad, count($noticias))));
        shuffle($seleccion);

        return $seleccion;
    }

    /**
     * @return array{titulo: string, resumen: string, autor: string, fecha: ?string, url: string}|null
     */
    private function normalizar(mixed $articulo): ?array
    {
        if (! is_array($articulo)) {
            return null;
        }

        $titulo = trim((string) ($articulo['title'] ?? ''));
        $url = (string) ($articulo['url'] ?? '');

        if ($titulo === '' || ! str_starts_with($url, 'https://')) {
            return null;
        }

        try {
            $fecha = isset($articulo['published_at']) ? Carbon::parse($articulo['published_at'])->toIso8601String() : null;
        } catch (Throwable) {
            $fecha = null;
        }

        return [
            'titulo' => $titulo,
            'resumen' => trim((string) ($articulo['description'] ?? '')),
            'autor' => trim((string) data_get($articulo, 'user.name', '')),
            'fecha' => $fecha,
            'url' => $url,
        ];
    }
}
