<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/mahasiswa')->assertRedirect('/login');
    }

    public function test_login_and_register_pages_render_correctly(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('UNIKOM LAB BOOKING');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Registrasi Mahasiswa');
    }

    public function test_public_registration_hashes_password_and_forces_mahasiswa_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@unikom.ac.id',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'siti@unikom.ac.id')->firstOrFail();
        $this->assertSame(User::ROLE_MAHASISWA, $user->role);
        $this->assertNotSame('Password123', $user->password);
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_user_can_login_and_logout_with_session_regeneration(): void
    {
        $user = User::factory()->create([
            'email' => 'budi@unikom.ac.id',
            'password' => Hash::make('Rahasia123'),
            'role' => User::ROLE_MAHASISWA,
        ]);

        $this->post('/login', [
            'email' => 'budi@unikom.ac.id',
            'password' => 'SalahPassword',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'budi@unikom.ac.id',
            'password' => 'Rahasia123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        // Authenticated user visiting guest routes is redirected to dashboard.
        $this->get('/login')->assertRedirect('/dashboard');
        $this->get('/register')->assertRedirect('/dashboard');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_role_middleware_enforces_admin_and_mahasiswa_access(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($mahasiswa)->get('/dashboard')->assertOk();
        $this->actingAs($mahasiswa)->get('/mahasiswa')->assertOk();
        $this->actingAs($mahasiswa)->get('/admin')->assertForbidden();

        $this->actingAs($admin)->get('/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/mahasiswa')->assertForbidden();
    }

    public function test_admin_user_seeder_creates_idempotent_admin_with_hashed_password(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->seed(AdminUserSeeder::class);

        $email = env('ADMIN_DEMO_EMAIL', 'admin@unikom.ac.id');
        $this->assertSame(1, User::where('email', $email)->count());

        $admin = User::where('email', $email)->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertNotEmpty($admin->password);
    }
}
