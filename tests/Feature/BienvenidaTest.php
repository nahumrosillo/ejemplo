<?php

namespace Tests\Feature;

use Tests\TestCase;

class BienvenidaTest extends TestCase
{
    public function test_la_home_muestra_el_mensaje_de_bienvenida(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('data-testid="bienvenida"', false);
        $response->assertSee('¡Bienvenido a '.config('app.name'), false);
    }

    public function test_el_mensaje_usa_un_degradado_animado_con_los_colores_del_arcoiris(): void
    {
        $response = $this->get('/');

        foreach (['#ff0000', '#ff7f00', '#ffff00', '#00ff00', '#0000ff', '#4b0082', '#8f00ff'] as $color) {
            $response->assertSee($color, false);
        }

        $response->assertSee('linear-gradient(', false);
        $response->assertSee('@keyframes bienvenida-', false);
    }
}
