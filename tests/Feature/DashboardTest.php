<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_dashboard_renders_without_module_tables_and_shows_role_menu(): void
    {
        $mahasiswa = User::factory()->create([
            'name' => 'Rina Mahasiswa',
            'role' => User::ROLE_MAHASISWA,
        ]);

        $response = $this->actingAs($mahasiswa)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Halo, Rina Mahasiswa')
            ->assertSee('Total Booking Saya')
            ->assertSee('Menunggu Persetujuan')
            ->assertSee('Booking Disetujui')
            ->assertSee('Daftar Lab')
            ->assertSee('Booking Saya')
            ->assertDontSee('Kelola Lab')
            ->assertDontSee('Kelola Fasilitas');
    }

    public function test_admin_dashboard_renders_without_module_tables_and_shows_admin_menu(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Lab',
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Halo, Admin Lab')
            ->assertSee('Total Laboratorium')
            ->assertSee('Total Fasilitas')
            ->assertSee('Total Booking')
            ->assertSee('Booking Menunggu')
            ->assertSee('Kelola Lab')
            ->assertSee('Kelola Fasilitas')
            ->assertSee('Kelola Booking');
    }

    public function test_dashboard_queries_real_database_counts_when_tables_exist(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama']);
        $studentA = User::factory()->create(['name' => 'Mahasiswa A']);
        $studentB = User::factory()->create(['name' => 'Mahasiswa B']);

        // Create temporary schema only for tables not yet migrated in this stage.
        if (! Schema::hasTable('lab_facilities')) {
            Schema::create('lab_facilities', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lab_id');
                $table->string('name');
                $table->timestamps();
            });
        }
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

        $labId = DB::table('labs')->insertGetId([
            'code' => 'LAB.1',
            'name' => 'Laboratorium Komputer 1',
            'location' => 'Gedung Dago, Lantai 3',
            'capacity' => 40,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('labs')->insert([
            'code' => 'LAB.2',
            'name' => 'Laboratorium Komputer 2',
            'location' => 'Gedung Dago, Lantai 3',
            'capacity' => 36,
            'is_active' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('lab_facilities')->insert([
            ['lab_id' => $labId, 'name' => 'Komputer', 'quantity' => 40, 'created_at' => now(), 'updated_at' => now()],
            ['lab_id' => $labId, 'name' => 'Proyektor', 'quantity' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['lab_id' => $labId, 'name' => 'AC', 'quantity' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('bookings')->insert([
            [
                'user_id' => $studentA->id,
                'lab_id' => $labId,
                'booking_date' => '2026-12-01',
                'start_time' => '09:00:00',
                'end_time' => '11:00:00',
                'purpose' => 'Praktikum Web',
                'participants' => 25,
                'status' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $studentA->id,
                'lab_id' => $labId,
                'booking_date' => '2026-12-02',
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'purpose' => 'Riset Skripsi',
                'participants' => 10,
                'status' => 'disetujui',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $studentB->id,
                'lab_id' => $labId,
                'booking_date' => '2026-12-03',
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'purpose' => 'Workshop Lain',
                'participants' => 15,
                'status' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats) => $stats['totalLabs'] === 2
                && $stats['totalFacilities'] === 3
                && $stats['totalBookings'] === 3
                && $stats['pendingBookings'] === 2)
            ->assertSee('Praktikum Web')
            ->assertSee('Workshop Lain');

        $this->actingAs($studentA)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewHas('stats', fn (array $stats) => $stats['totalBookings'] === 2
                && $stats['pendingBookings'] === 1
                && $stats['approvedBookings'] === 1
                && $stats['activeLabs'] === 1)
            ->assertSee('Praktikum Web')
            ->assertSee('Riset Skripsi')
            ->assertDontSee('Workshop Lain');
    }

    public function test_flash_alert_messages_render_on_dashboard(): void
    {
        $mahasiswa = User::factory()->create();

        $this->actingAs($mahasiswa)
            ->withSession(['success' => 'Data berhasil disimpan.'])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Data berhasil disimpan.');
    }
}
