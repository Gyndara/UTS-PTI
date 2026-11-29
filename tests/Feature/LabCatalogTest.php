<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\User;
use Database\Seeders\LabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_lab_catalog_or_detail(): void
    {
        $lab = Lab::create([
            'code' => 'LAB.1',
            'name' => 'Laboratorium Komputer 1',
            'location' => 'Gedung Dago, Lantai 3',
            'capacity' => 40,
            'is_active' => true,
        ]);

        $this->get('/labs')->assertRedirect('/login');
        $this->get("/labs/{$lab->id}")->assertRedirect('/login');
    }

    public function test_mahasiswa_only_sees_active_labs_and_cannot_open_inactive_detail(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $admin = User::factory()->admin()->create();

        $activeLab = Lab::create([
            'code' => 'LAB.1',
            'name' => 'Laboratorium Komputer 1',
            'location' => 'Gedung Dago, Lantai 3',
            'capacity' => 40,
            'description' => 'Lab aktif untuk praktikum.',
            'is_active' => true,
        ]);

        $inactiveLab = Lab::create([
            'code' => 'LAB.9',
            'name' => 'Laboratorium Maintenance',
            'location' => 'Gedung Dago, Lantai 2',
            'capacity' => 20,
            'is_active' => false,
        ]);

        $this->actingAs($mahasiswa)
            ->get('/labs')
            ->assertOk()
            ->assertSee('LAB.1')
            ->assertSee('Laboratorium Komputer 1')
            ->assertSee('Gedung Dago, Lantai 3')
            ->assertSee('40 peserta')
            ->assertDontSee('LAB.9');

        $this->actingAs($mahasiswa)->get("/labs/{$activeLab->id}")->assertOk();
        $this->actingAs($mahasiswa)->get("/labs/{$inactiveLab->id}")->assertNotFound();

        $this->actingAs($admin)
            ->get('/labs')
            ->assertOk()
            ->assertSee('LAB.1')
            ->assertSee('LAB.9');

        $this->actingAs($admin)->get("/labs/{$inactiveLab->id}")->assertOk();
    }

    public function test_lab_catalog_supports_search_by_code_and_name(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        Lab::create([
            'code' => 'LAB.1',
            'name' => 'Laboratorium Algoritma',
            'location' => 'Gedung A',
            'capacity' => 35,
            'is_active' => true,
        ]);

        Lab::create([
            'code' => 'LAB.5',
            'name' => 'Laboratorium Kecerdasan Buatan',
            'location' => 'Gedung B',
            'capacity' => 45,
            'is_active' => true,
        ]);

        $this->actingAs($mahasiswa)
            ->get('/labs?search=LAB.5')
            ->assertOk()
            ->assertSee('LAB.5')
            ->assertDontSee('LAB.1');

        $this->actingAs($mahasiswa)
            ->get('/labs?search=Algoritma')
            ->assertOk()
            ->assertSee('LAB.1')
            ->assertDontSee('LAB.5');

        $this->actingAs($mahasiswa)
            ->get('/labs?search=TIDAKADA')
            ->assertOk()
            ->assertSee('Laboratorium tidak ditemukan');
    }

    public function test_lab_seeder_is_idempotent_and_seeds_expected_labs(): void
    {
        $this->seed(LabSeeder::class);
        $this->seed(LabSeeder::class);

        $this->assertSame(4, Lab::count());
        $this->assertDatabaseHas('labs', ['code' => 'LAB.1', 'is_active' => true]);
        $this->assertDatabaseHas('labs', ['code' => 'LAB.2', 'is_active' => true]);
        $this->assertDatabaseHas('labs', ['code' => 'LAB.3', 'is_active' => true]);
        $this->assertDatabaseHas('labs', ['code' => 'LAB.5', 'is_active' => true]);
    }
}
