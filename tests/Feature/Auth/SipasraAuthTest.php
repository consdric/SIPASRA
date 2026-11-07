<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SipasraAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Mahasiswa', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Helpdesk', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Teknisi', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Manajemen', 'guard_name' => 'web']);
    }

    /**
     * Guest cannot access dashboard and is redirected to login.
     */
    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    /**
     * Guest cannot access tickets list and is redirected to login.
     */
    public function test_guest_cannot_access_tickets(): void
    {
        $response = $this->get('/tickets');

        $response->assertRedirect('/login');
    }

    /**
     * Valid user can login successfully.
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email'    => 'mahasiswa@sipasra.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'email'    => 'mahasiswa@sipasra.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    /**
     * Invalid password is rejected and user remains a guest.
     */
    public function test_user_cannot_login_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email'    => 'mahasiswa@sipasra.test',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/login', [
            'email'    => 'mahasiswa@sipasra.test',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Authenticated user can logout and session is invalidated.
     */
    public function test_user_can_logout_successfully(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');

        // Protected routes inaccessible after logout
        $this->get('/dashboard')->assertRedirect('/login');
    }

    /**
     * Mahasiswa role cannot access master data management routes.
     */
    public function test_mahasiswa_cannot_access_master_data(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Mahasiswa');

        $response = $this->actingAs($user)->get('/master/buildings');

        $response->assertForbidden();
    }
}

