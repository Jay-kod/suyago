<?php

use App\Models\Rider;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

test('rider registration screen can be rendered', function () {
    $response = $this->get('/rider/register');
    $response->assertStatus(200);
});

test('new riders can register', function () {
    Role::firstOrCreate(['name' => 'rider']);

    Livewire::test('App\Livewire\Rider\Auth\Register')
        ->set('full_name', 'Test Rider')
        ->set('email', 'rider@example.com')
        ->set('phone', '5555555555')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertRedirect('/rider/onboarding');

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'rider@example.com',
        'role' => 'rider',
        'status' => 'pending'
    ]);
    $this->assertDatabaseHas('riders', [
        'status' => 'pending',
        'is_available' => 0
    ]);
});
