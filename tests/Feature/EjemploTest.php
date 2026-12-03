<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;
use Tests\Unit\NoticiasLaravelTest;

class EjemploTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
    }

    private function fakeApi(int $cantidad): void
    {
        Http::fake(['dev.to/*' => Http::response(NoticiasLaravelTest::articulos($cantidad))]);
    }

    public function test_la_pagina_existe_y_tiene_titulo(): void
    {
        $this->fakeApi(10);

        $response = $this->get('/ejemplo');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->assertSee('<h1 class="noticias__titulo">Noticias de Laravel</h1>', false);
        $this->assertSame(url('/ejemplo'), route('ejemplo'));
    }

    public function test_muestra_cinco_noticias_con_todos_sus_campos(): void
    {
        $this->fakeApi(10);

        $html = $this->get('/ejemplo')->assertOk()->getContent();

        $this->assertSame(5, substr_count($html, 'data-testid="noticia"'));
        $this->assertSame(5, substr_count($html, 'class="noticia__resumen"'));
        $this->assertSame(5, substr_count($html, 'class="noticia__autor"'));
        $this->assertSame(5, substr_count($html, '<time datetime='));
        $this->assertMatchesRegularExpression(
            '#<a href="https://dev\.to/autor/noticia-\d+" target="_blank" rel="noopener noreferrer">Noticia de Laravel \d+</a>#',
            $html
        );
        $this->assertMatchesRegularExpression('#>\d{2}/12/2026</time>#', $html);
        $this->assertStringNotContainsString('data-testid="noticias-error"', $html);
    }

    public function test_muestra_todas_las_noticias_si_hay_menos_de_cinco(): void
    {
        $this->fakeApi(2);

        $html = $this->get('/ejemplo')->assertOk()->getContent();

        $this->assertSame(2, substr_count($html, 'data-testid="noticia"'));
        $this->assertStringContainsString('Noticia de Laravel 1', $html);
        $this->assertStringContainsString('Noticia de Laravel 2', $html);
    }

    public function test_muestra_un_mensaje_si_la_api_falla(): void
    {
        Http::fake(['dev.to/*' => Http::response('error', 500)]);

        $response = $this->get('/ejemplo');

        $response->assertOk();
        $response->assertSee('data-testid="noticias-error"', false);
        $response->assertSee('No se han podido cargar las noticias');
        $response->assertDontSee('data-testid="noticia"', false);
    }

    public function test_no_vuelve_a_consultar_la_api_mientras_dura_la_cache(): void
    {
        $this->fakeApi(10);

        $this->get('/ejemplo')->assertOk();
        $this->get('/ejemplo')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_vuelve_a_consultar_la_api_tras_un_fallo(): void
    {
        Http::fakeSequence('dev.to/*')
            ->push('error', 500)
            ->push(NoticiasLaravelTest::articulos(10));

        $this->get('/ejemplo')->assertSee('data-testid="noticias-error"', false);
        $this->get('/ejemplo')->assertSee('data-testid="noticia"', false);

        Http::assertSentCount(2);
    }

    public function test_escapa_el_html_de_las_noticias(): void
    {
        $articulos = NoticiasLaravelTest::articulos(1);
        $articulos[0]['title'] = '<script>alert(1)</script>';
        Http::fake(['dev.to/*' => Http::response($articulos)]);

        $response = $this->get('/ejemplo');

        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
