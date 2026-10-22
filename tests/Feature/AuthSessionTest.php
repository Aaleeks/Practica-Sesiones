<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Asegurar que existe un usuario de prueba
    $this->user = User::firstOrCreate(
        ['email' => 'test@example.com'],
        [
            'name' => 'Usuario de Prueba',
            'password' => Hash::make('password'),
        ]
    );
});

test('la página de login se muestra correctamente', function () {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertSee('Iniciar Sesión');
    $response->assertSee('Correo Electrónico');
    $response->assertSee('Contraseña');
});

test('la página de registro se muestra correctamente', function () {
    $response = $this->get(route('register'));

    $response->assertStatus(200);
    $response->assertSee('Crear Cuenta');
});

test('el header muestra botones de iniciar sesión y crear cuenta cuando no hay token en sesión', function () {
    $response = $this->withSession([])->get(route('home'));

    $response->assertStatus(200);
    $response->assertSee('Iniciar sesión');
    $response->assertSee('Crear cuenta');
    $response->assertDontSee('Cerrar sesión');
    $response->assertDontSee('Hola, ');
});

test('el login comprueba la contraseña con Hash y guarda token y nombre en la sesión', function () {
    $response = $this->post(route('login'), [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect('/');
    $response->assertSessionHas('token');
    $response->assertSessionHas('name', $this->user->name);
    expect(session('token'))->toBeString()->not->toBeEmpty();
});

test('el login falla con credenciales incorrectas', function () {
    $response = $this->post(route('login'), [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $response->assertSessionMissing('token');
});

test('el header muestra "Hola, [nombre]" y el botón de cerrar sesión cuando hay token en sesión', function () {
    $response = $this->withSession([
        'token' => 'sample-test-token-123456',
        'name' => 'Alejandro',
    ])->get(route('home'));

    $response->assertStatus(200);
    $response->assertSee('Hola, Alejandro');
    $response->assertSee('Cerrar sesión');
    $response->assertDontSee('Iniciar sesión');
    $response->assertDontSee('Crear cuenta');
});

test('el logout borra la sesión y redirige a la página de login', function () {
    $response = $this->withSession([
        'token' => 'token-to-delete',
        'name' => 'Alejandro',
    ])->post(route('logout'));

    $response->assertRedirect(route('login'));
    $response->assertSessionMissing('token');
    $response->assertSessionMissing('name');
});

test('el registro crea un usuario e inicia sesión con token', function () {
    $uniqueEmail = 'nuevo_'.uniqid().'@example.com';

    $response = $this->post(route('register'), [
        'name' => 'Nuevo Usuario',
        'email' => $uniqueEmail,
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertRedirect('/');
    $response->assertSessionHas('token');
    $response->assertSessionHas('name', 'Nuevo Usuario');
    $this->assertDatabaseHas('users', ['email' => $uniqueEmail]);
});
