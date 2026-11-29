<?php

namespace Tests\Feature;

use App\Models\Lab;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminLabCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_mahasiswa_cannot_access_admin_lab_routes(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $lab = Lab::create([
            'code' => 'LAB.1',
            'name' => 'Lab 1',
            'location' => 'Gedung A',
            'capacity' => 30,
            'is_active' => true,
        ]);

        $this->get('/admin/labs')->assertRedirect('/login');
        $this->post('/admin/labs', [])->assertRedirect('/login');

        $this->actingAs($mahasiswa)->get('/admin/labs')->assertForbidden();
        $this->actingAs($mahasiswa)->get('/admin/labs/create')->assertForbidden();
        $this->actingAs($mahasiswa)->post('/admin/labs', [])->assertForbidden();
        $this->actingAs($mahasiswa)->get("/admin/labs/{$lab->id}/edit")->assertForbidden();
        $this->actingAs($mahasiswa)->put("/admin/labs/{$lab->id}", [])->assertForbidden();
        $this->actingAs($mahasiswa)->delete("/admin/labs/{$lab->id}")->assertForbidden();
    }

    public function test_admin_can_create_edit_and_sync_changes_to_student_catalog(): void
    {
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->actingAs($admin)
            ->post('/admin/labs', [
                'code' => 'lab.6',
                'name' => 'Laboratorium Cloud Computing',
                'location' => 'Gedung Miracle, Lantai 6',
                'capacity' => 35,
                'description' => 'Lab praktikum cloud.',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/labs')
            ->assertSessionHas('success');

        $lab = Lab::where('code', 'LAB.6')->firstOrFail();
        $this->assertTrue($lab->is_active);

        $this->actingAs($mahasiswa)
            ->get('/labs')
            ->assertOk()
            ->assertSee('LAB.6')
            ->assertSee('Laboratorium Cloud Computing');

        // Edit lab (still active) and verify catalog reflects updated fields
        $this->actingAs($admin)
            ->put("/admin/labs/{$lab->id}", [
                'code' => 'LAB.6',
                'name' => 'Laboratorium Cloud Updated',
                'location' => 'Gedung Miracle, Lantai 7',
                'capacity' => 42,
                'description' => 'Diperbarui.',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/labs')
            ->assertSessionHas('success');

        $this->actingAs($mahasiswa)
            ->get('/labs')
            ->assertOk()
            ->assertSee('Laboratorium Cloud Updated')
            ->assertSee('42 peserta');

        // Mark inactive and verify mahasiswa catalog no longer returns the lab
        $this->actingAs($admin)
            ->put("/admin/labs/{$lab->id}", [
                'code' => 'LAB.6',
                'name' => 'Laboratorium Cloud Updated',
                'location' => 'Gedung Miracle, Lantai 7',
                'capacity' => 42,
                'description' => 'Diperbarui.',
            ])
            ->assertRedirect('/admin/labs');

        $this->assertDatabaseHas('labs', [
            'id' => $lab->id,
            'is_active' => false,
        ]);

        $this->actingAs($mahasiswa)
            ->get('/labs')
            ->assertOk()
            ->assertViewHas('labs', fn ($labs) => $labs->isEmpty())
            ->assertDontSee('Laboratorium Cloud Updated');
    }

    public function test_admin_lab_validation_rejects_duplicate_code_and_invalid_capacity(): void
    {
        $admin = User::factory()->admin()->create();
        Lab::create([
            'code' => 'LAB.1',
            'name' => 'Lab 1',
            'location' => 'Gedung A',
            'capacity' => 30,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/labs', [
                'code' => 'lab.1',
                'name' => '',
                'location' => '',
                'capacity' => 0,
            ])
            ->assertSessionHasErrors(['code', 'name', 'location', 'capacity']);
    }

    public function test_admin_can_delete_unused_lab_but_is_blocked_when_lab_has_bookings(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->create();

        $unusedLab = Lab::create([
            'code' => 'LAB.8',
            'name' => 'Lab Sementara',
            'location' => 'Gedung C',
            'capacity' => 20,
            'is_active' => true,
        ]);

        $bookedLab = Lab::create([
            'code' => 'LAB.7',
            'name' => 'Lab Terpakai',
            'location' => 'Gedung C',
            'capacity' => 25,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete("/admin/labs/{$unusedLab->id}")
            ->assertRedirect('/admin/labs')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('labs', ['id' => $unusedLab->id]);

        if (! Schema::hasTable('bookings')) {
            Schema::create('bookings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->unsignedBigInteger('lab_id');
                $table->date('booking_date');
                $table->time('start_time');
                $table->time('end_time');
                $table->string('purpose');
                $table->integer('participants');
                $table->string('status');
                $table->timestamps();
            });
        }

        DB::table('bookings')->insert([
            'user_id' => $student->id,
            'lab_id' => $bookedLab->id,
            'booking_date' => '2026-12-05',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'purpose' => 'Praktikum',
            'participants' => 15,
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete("/admin/labs/{$bookedLab->id}")
            ->assertRedirect('/admin/labs')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('labs', ['id' => $bookedLab->id]);
    }
}
