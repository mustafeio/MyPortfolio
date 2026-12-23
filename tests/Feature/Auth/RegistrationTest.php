<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertNotFound();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_an_admin_can_be_created_from_the_command_line(): void
    {
        $this->artisan('portfolio:make-admin')
            ->expectsQuestion('Email', 'owner@example.com')
            ->expectsQuestion('Name', 'Owner')
            ->expectsQuestion('Password (at least 8 characters)', 'a-long-password')
            ->assertSuccessful();

        $user = User::where('email', 'owner@example.com')->firstOrFail();

        $this->actingAs($user)->get('/admin')->assertOk();
    }
}
