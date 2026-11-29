<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\LabFacility;
use App\Models\User;
use Database\Seeders\LabFacilitySeeder;
use Database\Seeders\LabSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabFacilityCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_mahasiswa_cannot_access_admin_facility_routes(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $lab = Lab::create([
            'code' => 'LAB.1',
            'name' => 'Lab 1',
            'location' => 'Gedung A',
            'capacity' => 30,
            'is_active' => true,
        ]);
        $facility = LabFacility::create([
            'lab_id' => $lab->id,
            'name' => 'Proyektor',
            'quantity' => 1,
        ]);

        $this->get('/admin/lab-facilities')->assertRedirect('/login');
        $this->post('/admin/lab-facilities', [])->assertRedirect('/login');

        $this->actingAs($mahasiswa)->get('/admin/lab-facilities')->assertForbidden();
        $this->actingAs($mahasiswa)->get('/admin/lab-facilities/create')->assertForbidden();
        $this->actingAs($mahasiswa)->post('/admin/lab-facilities', [])->assertForbidden();
        $this->actingAs($mahasiswa)->get("/admin/lab-facilities/{$facility->id}/edit")->assertForbidden();
        $this->actingAs($mahasiswa)->put("/admin/lab-facilities/{$facility->id}", [])->assertForbidden();
        $this->actingAs($mahasiswa)->delete("/admin/lab-facilities/{$facility->id}")->assertForbidden();
    }

    public function test_admin_can_crud_facilities_and_changes_appear_on_lab_detail(): void
    {
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $lab = Lab::create([
            'code' => 'LAB.1',
            'name' => 'Laboratorium Komputer 1',
            'location' => 'Gedung Dago, Lantai 3',
            'capacity' => 40,
            'is_active' => true,
        ]);

        // Create facility
        $this->actingAs($admin)
            ->post('/admin/lab-facilities', [
                'lab_id' => $lab->id,
                'name' => 'Smart TV 65 Inch',
                'quantity' => 2,
                'description' => 'Terpasang di dinding depan',
            ])
            ->assertRedirect("/admin/lab-facilities?lab_id={$lab->id}")
            ->assertSessionHas('success');

        $facility = LabFacility::where('name', 'Smart TV 65 Inch')->firstOrFail();

        // Visible on student lab detail and admin lab detail
        $this->actingAs($mahasiswa)
            ->get("/labs/{$lab->id}")
            ->assertOk()
            ->assertSee('Smart TV 65 Inch')
            ->assertSee('2 unit')
            ->assertSee('Terpasang di dinding depan');

        $this->actingAs($admin)
            ->get("/admin/labs/{$lab->id}")
            ->assertOk()
            ->assertSee('Smart TV 65 Inch');

        // Update facility
        $this->actingAs($admin)
            ->put("/admin/lab-facilities/{$facility->id}", [
                'lab_id' => $lab->id,
                'name' => 'Smart TV 75 Inch',
                'quantity' => 3,
                'description' => 'Diperbarui ke ukuran baru',
            ])
            ->assertRedirect("/admin/lab-facilities?lab_id={$lab->id}")
            ->assertSessionHas('success');

        $this->actingAs($mahasiswa)
            ->get("/labs/{$lab->id}")
            ->assertOk()
            ->assertSee('Smart TV 75 Inch')
            ->assertSee('3 unit')
            ->assertViewHas('facilities', fn ($facilities) => $facilities->pluck('name')->all() === ['Smart TV 75 Inch']);

        // Delete facility
        $this->actingAs($admin)
            ->delete("/admin/lab-facilities/{$facility->id}")
            ->assertRedirect("/admin/lab-facilities?lab_id={$lab->id}")
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('lab_facilities', ['id' => $facility->id]);

        $this->actingAs($mahasiswa)
            ->get("/labs/{$lab->id}")
            ->assertOk()
            ->assertSee('Belum ada data fasilitas yang tercatat untuk laboratorium ini.')
            ->assertViewHas('facilities', fn ($facilities) => $facilities->isEmpty());
    }

    public function test_facility_validation_rejects_invalid_inputs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/lab-facilities', [
                'lab_id' => 99999,
                'name' => '',
                'quantity' => 0,
            ])
            ->assertSessionHasErrors(['lab_id', 'name', 'quantity']);
    }

    public function test_lab_facility_seeder_is_idempotent(): void
    {
        $this->seed(LabSeeder::class);
        $this->seed(LabFacilitySeeder::class);
        $firstCount = LabFacility::count();

        $this->seed(LabFacilitySeeder::class);

        $this->assertGreaterThanOrEqual(12, $firstCount);
        $this->assertSame($firstCount, LabFacility::count());
    }
}
