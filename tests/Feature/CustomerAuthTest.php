<?php

use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');
    $response->assertStatus(200);
});

test('new customers can register', function () {
    Role::firstOrCreate(['name' => 'customer']);

    Livewire::test('App\Livewire\Auth\Register')
        ->set('full_name', 'Test User')
        ->set('email', 'test@example.com')
        ->set('phone', '1234567890')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertRedirect('/dashboard');

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'role' => 'customer'
    ]);
});
