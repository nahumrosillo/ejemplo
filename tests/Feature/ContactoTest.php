<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactoTest extends TestCase
{
    public function test_la_pagina_existe_y_tiene_titulo(): void
    {
        $response = $this->get('/contacto');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->assertSee('<h1 class="contacto__titulo">Contacto</h1>', false);
    }

    public function test_la_pagina_tiene_el_formulario_de_contacto(): void
    {
        $response = $this->get('/contacto');

        $response->assertOk();
        $response->assertSee('method="POST" action="'.url('/contacto').'"', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('<label for="nombre">Nombre</label>', false);
        $response->assertSee('<input type="text" id="nombre" name="nombre" required>', false);
        $response->assertSee('<label for="descripcion">Descripción</label>', false);
        $response->assertSee('<textarea id="descripcion" name="descripcion" rows="5" required></textarea>', false);
        $response->assertSee('type="submit"', false);
        $response->assertSee('>Enviar</button>', false);
    }

    public function test_enviar_el_formulario_redirige_a_la_pagina_de_contacto(): void
    {
        Mail::fake();
        $consultas = 0;
        DB::listen(function () use (&$consultas) {
            $consultas++;
        });

        $response = $this->post('/contacto', [
            'nombre' => 'Ada',
            'descripcion' => 'Hola, quería información.',
        ]);

        $response->assertRedirect('/contacto');
        $response->assertSessionHasNoErrors();
        Mail::assertNothingOutgoing();
        $this->assertSame(0, $consultas, 'El envío no debe acceder a la base de datos.');
    }

    public function test_enviar_el_formulario_vacio_tambien_redirige_sin_errores(): void
    {
        $response = $this->post('/contacto');

        $response->assertRedirect('/contacto');
        $response->assertSessionHasNoErrors();
    }
}
