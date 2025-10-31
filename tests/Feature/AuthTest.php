<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

//
use App\Models\User;
use Illuminate\Support\Str;

class AuthTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Poder registrar usuarios.
     */
    public function test_register_user (){

        $userData = [
            "name" => "Test Usuarios",
            "email" => Str::random(5)."@example.com",
            "password" => "12345678",
            "password_confirmation" => "12345678",
        ];

        $response = $this->postJson('/api/register', $userData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'updated_at', 'created_at'],
                'access_token',
                'token_type'
            ])
            ->assertJson([
                'data' => [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                ],
                'token_type' => 'Bearer'
            ]);

        // Verificar que el usuario se creó
        $this->assertDatabaseHas('users', [
            'email' => $userData['email'],
        ]);
    }
}