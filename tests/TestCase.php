<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Simula uma chamada AJAX do jQuery do sistema: X-Requested-With e
     * Accept: *\/* (o padrão do jQuery). Com os dois, o Laravel responde
     * exceções em JSON e o middleware auth responde 401 em vez de
     * redirecionar. Só o X-Requested-With não basta: o cliente de testes
     * envia Accept: text/html por padrão.
     */
    protected function ajax(): static
    {
        return $this->withHeaders([
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => '*/*',
        ]);
    }

    protected function actingAsLibrarian(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
