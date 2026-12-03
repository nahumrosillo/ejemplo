<?php

namespace Tests\Unit;

use App\Services\NoticiasLaravel;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class NoticiasLaravelTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function articulos(int $cantidad): array
    {
        return array_map(fn (int $i) => [
            'id' => $i,
            'title' => "Noticia de Laravel {$i}",
            'description' => "Resumen {$i}",
            'url' => "https://dev.to/autor/noticia-{$i}",
            'published_at' => '2026-12-0'.(($i % 9) + 1).'T10:00:00Z',
            'user' => ['name' => "Autor {$i}"],
        ], range(1, $cantidad));
    }

    private function servicio(): NoticiasLaravel
    {
        return app(NoticiasLaravel::class);
    }

    public function test_consulta_dev_to_con_la_etiqueta_laravel_y_normaliza_los_articulos(): void
    {
        Http::fake(['dev.to/*' => Http::response(self::articulos(1))]);

        $noticias = $this->servicio()->todas();

        $this->assertCount(1, $noticias);
        $this->assertSame('Noticia de Laravel 1', $noticias[0]['titulo']);
        $this->assertSame('Resumen 1', $noticias[0]['resumen']);
        $this->assertSame('Autor 1', $noticias[0]['autor']);
        $this->assertSame('https://dev.to/autor/noticia-1', $noticias[0]['url']);
        $this->assertSame('2026-12-02', $noticias[0]['fecha']->toDateString());

        Http::assertSent(fn ($request) => str_starts_with($request->url(), NoticiasLaravel::URL)
            && $request['tag'] === 'laravel');
    }

    public function test_descarta_articulos_sin_titulo_o_sin_url(): void
    {
        $articulos = self::articulos(3);
        $articulos[0]['title'] = '';
        unset($articulos[1]['url']);

        Http::fake(['dev.to/*' => Http::response($articulos)]);

        $noticias = $this->servicio()->todas();

        $this->assertSame(['Noticia de Laravel 3'], array_column($noticias, 'titulo'));
    }

    public function test_cachea_las_noticias_y_no_vuelve_a_consultar_la_api(): void
    {
        Http::fake(['dev.to/*' => Http::response(self::articulos(3))]);

        $this->servicio()->todas();
        $this->servicio()->aleatorias();

        Http::assertSentCount(1);
    }

    public function test_las_noticias_cacheadas_se_leen_bien_con_una_cache_que_serializa(): void
    {
        config([
            'cache.default' => 'serializada',
            'cache.stores.serializada' => ['driver' => 'array', 'serialize' => true],
            'cache.serializable_classes' => false,
        ]);
        Http::fake(['dev.to/*' => Http::response(self::articulos(1))]);

        $this->servicio()->todas();
        $noticias = $this->servicio()->todas();

        Http::assertSentCount(1);
        $this->assertSame('02/12/2026', $noticias[0]['fecha']->format('d/m/Y'));
    }

    public function test_no_cachea_los_errores_y_vuelve_a_consultar_tras_un_fallo(): void
    {
        Http::fakeSequence('dev.to/*')
            ->push('error', 500)
            ->push(self::articulos(3));

        $this->assertSame([], $this->servicio()->aleatorias());
        $this->assertCount(3, $this->servicio()->aleatorias());

        Http::assertSentCount(2);
    }

    public function test_devuelve_lista_vacia_si_la_respuesta_no_es_una_lista_de_articulos(): void
    {
        Http::fake(['dev.to/*' => Http::response(['error' => 'no'])]);

        $this->assertSame([], $this->servicio()->aleatorias());
    }

    public function test_devuelve_lista_vacia_si_la_api_no_responde(): void
    {
        Http::fake(['dev.to/*' => Http::failedConnection()]);

        $this->assertSame([], $this->servicio()->aleatorias());
    }

    public function test_aleatorias_devuelve_noticias_distintas_de_la_fuente(): void
    {
        Http::fake(['dev.to/*' => Http::response(self::articulos(10))]);

        $titulosFuente = array_column(self::articulos(10), 'title');
        $seleccion = array_column($this->servicio()->aleatorias(), 'titulo');

        $this->assertCount(5, $seleccion);
        $this->assertSame($seleccion, array_values(array_unique($seleccion)));
        $this->assertEmpty(array_diff($seleccion, $titulosFuente));
    }

    public function test_aleatorias_devuelve_todas_si_hay_menos_de_las_pedidas(): void
    {
        Http::fake(['dev.to/*' => Http::response(self::articulos(2))]);

        $this->assertCount(2, $this->servicio()->aleatorias());
    }

    public function test_la_seleccion_varia_entre_llamadas(): void
    {
        Http::fake(['dev.to/*' => Http::response(self::articulos(10))]);

        $selecciones = [];
        for ($i = 0; $i < 20; $i++) {
            $selecciones[] = implode('|', array_column($this->servicio()->aleatorias(), 'titulo'));
        }

        $this->assertGreaterThan(1, count(array_unique($selecciones)));
    }
}
