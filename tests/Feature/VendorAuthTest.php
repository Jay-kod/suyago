<?php

use App\Models\User;
use App\Models\Vendor;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;

test('vendor registration screen can be rendered', function () {
    $response = $this->get('/vendor/register');
    $response->assertStatus(200);
});

test('new vendors can register', function () {
    Role::firstOrCreate(['name' => 'vendor']);

    Livewire::test('App\Livewire\Vendor\Auth\Register')
        ->set('full_name', 'Test Vendor')
        ->set('email', 'vendor@example.com')
        ->set('phone', '0987654321')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertRedirect('/vendor/onboarding');

    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'vendor@example.com',
        'role' => 'vendor',
        'status' => 'pending'
    ]);
    $this->assertDatabaseHas('vendors', [
        'status' => 'pending'
    ]);
});
