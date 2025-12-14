<?php

namespace Tests\Feature\API;

use App\Decorations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DecorationControllerTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    use RefreshDatabase;

    public function test_decoration_get_endpoint()
    {
        $response = $this->getJson('/api/decorations');

        $response->assertStatus(200);
    }

    public function test_decoration_post_endpoint()
    {
        $decoration = [
            'title' => 'turma da monica',
            'description' => 'Decoração da turma da mônica com 2 bandejas, 3 cilindros, um painel e um bolo falso',
            'image' => 'teste.jpeg',
            'price' => 2.99,
        ];

        $decoration = Decorations::make($decoration)->toArray();

    }
}
