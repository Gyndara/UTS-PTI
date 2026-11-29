<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Lab;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_unauthorized_roles_cannot_access_booking_endpoints(): void
    {
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $lab = $this->createLab('LAB.1', 30, true);
        $booking = $this->createBooking($mahasiswa, $lab);

        $this->get('/bookings')->assertRedirect('/login');
        $this->get('/bookings/create')->assertRedirect('/login');
        $this->post('/bookings', [])->assertRedirect('/login');
        $this->get('/admin/bookings')->assertRedirect('/login');

        $this->actingAs($admin)->get('/bookings')->assertForbidden();
        $this->actingAs($admin)->get('/bookings/create')->assertForbidden();
        $this->actingAs($admin)->post('/bookings', [])->assertForbidden();

        $this->actingAs($mahasiswa)->get('/admin/bookings')->assertForbidden();
        $this->actingAs($mahasiswa)->get("/admin/bookings/{$booking->id}")->assertForbidden();
        $this->actingAs($mahasiswa)->patch("/admin/bookings/{$booking->id}/approve")->assertForbidden();
        $this->actingAs($mahasiswa)->patch("/admin/bookings/{$booking->id}/reject", ['admin_note' => 'Ditolak'])->assertForbidden();
        $this->actingAs($mahasiswa)->patch("/admin/bookings/{$booking->id}/cancel")->assertForbidden();
    }

    public function test_student_can_submit_booking_and_backend_forces_owner_and_pending_status(): void
    {
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $otherStudent = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $activeLab = $this->createLab('LAB.1', 40, true);
        $inactiveLab = $this->createLab('LAB.9', 30, false);

        $this->actingAs($student)
            ->get('/bookings/create')
            ->assertOk()
            ->assertSee($activeLab->code)
            ->assertDontSee($inactiveLab->code);

        $targetDate = now()->addDays(2)->toDateString();

        $this->actingAs($student)
            ->post('/bookings', [
                'lab_id' => $activeLab->id,
                'booking_date' => $targetDate,
                'start_time' => '09:00',
                'end_time' => '11:00',
                'purpose' => 'Praktikum Basis Data',
                'participants' => 25,
                'user_id' => $otherStudent->id,
                'status' => Booking::STATUS_DISETUJUI,
            ])
            ->assertRedirect('/bookings')
            ->assertSessionHas('success');

        $booking = Booking::firstOrFail();
        $this->assertSame($student->id, $booking->user_id);
        $this->assertSame(Booking::STATUS_MENUNGGU, $booking->status);
        $this->assertSame('09:00:00', $booking->start_time);
        $this->assertSame('11:00:00', $booking->end_time);

        $this->actingAs($student)
            ->get('/bookings')
            ->assertOk()
            ->assertSee('LAB.1')
            ->assertSee('Praktikum Basis Data')
            ->assertSee('Menunggu');

        $this->actingAs($otherStudent)
            ->get('/bookings')
            ->assertOk()
            ->assertDontSee('Praktikum Basis Data');

        $this->actingAs($otherStudent)
            ->get("/bookings/{$booking->id}")
            ->assertForbidden();
    }

    public function test_booking_validation_rejects_past_date_invalid_time_excess_capacity_inactive_lab_and_overlaps(): void
    {
        $studentA = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $studentB = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $lab = $this->createLab('LAB.2', 20, true);
        $inactiveLab = $this->createLab('LAB.3', 20, false);
        $futureDate = now()->addDays(3)->toDateString();

        $this->actingAs($studentA)
            ->post('/bookings', [
                'lab_id' => $inactiveLab->id,
                'booking_date' => now()->subDay()->toDateString(),
                'start_time' => '11:00',
                'end_time' => '09:00',
                'purpose' => 'Uji Validasi',
                'participants' => 30,
            ])
            ->assertSessionHasErrors(['lab_id', 'booking_date', 'end_time']);

        $this->actingAs($studentA)
            ->post('/bookings', [
                'lab_id' => $lab->id,
                'booking_date' => $futureDate,
                'start_time' => '09:00',
                'end_time' => '11:00',
                'purpose' => 'Melebihi Kapasitas',
                'participants' => 25,
            ])
            ->assertSessionHasErrors(['participants']);

        $this->createBooking($studentA, $lab, [
            'booking_date' => $futureDate,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        // Overlapping window 10:00 - 12:00 must be rejected.
        $this->actingAs($studentB)
            ->post('/bookings', [
                'lab_id' => $lab->id,
                'booking_date' => $futureDate,
                'start_time' => '10:00',
                'end_time' => '12:00',
                'purpose' => 'Bentrok Jadwal',
                'participants' => 10,
            ])
            ->assertSessionHasErrors(['start_time']);

        // Adjacent slot 11:00 - 13:00 is allowed.
        $this->actingAs($studentB)
            ->post('/bookings', [
                'lab_id' => $lab->id,
                'booking_date' => $futureDate,
                'start_time' => '11:00',
                'end_time' => '13:00',
                'purpose' => 'Jadwal Berurutan',
                'participants' => 10,
            ])
            ->assertRedirect('/bookings')
            ->assertSessionHasNoErrors();
    }

    public function test_student_can_cancel_only_own_pending_booking(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $other = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $lab = $this->createLab('LAB.4', 30, true);

        $pendingBooking = $this->createBooking($owner, $lab, ['status' => Booking::STATUS_MENUNGGU]);
        $approvedBooking = $this->createBooking($owner, $lab, [
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'status' => Booking::STATUS_DISETUJUI,
        ]);

        $this->actingAs($other)
            ->patch("/bookings/{$pendingBooking->id}/cancel")
            ->assertForbidden();

        $this->actingAs($owner)
            ->patch("/bookings/{$pendingBooking->id}/cancel")
            ->assertRedirect();

        $this->assertSame(Booking::STATUS_DIBATALKAN, $pendingBooking->fresh()->status);

        $this->actingAs($owner)
            ->patch("/bookings/{$approvedBooking->id}/cancel")
            ->assertSessionHas('error');

        $this->assertSame(Booking::STATUS_DISETUJUI, $approvedBooking->fresh()->status);
    }

    public function test_admin_approval_rechecks_conflicts_and_rejection_requires_note(): void
    {
        $admin = User::factory()->admin()->create();
        $studentA = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $studentB = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $lab = $this->createLab('LAB.5', 30, true);
        $futureDate = now()->addDays(4)->toDateString();

        $approved = $this->createBooking($studentA, $lab, [
            'booking_date' => $futureDate,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'status' => Booking::STATUS_DISETUJUI,
        ]);

        $conflictingPending = $this->createBooking($studentB, $lab, [
            'booking_date' => $futureDate,
            'start_time' => '10:00:00',
            'end_time' => '12:00:00',
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $cleanPending = $this->createBooking($studentB, $lab, [
            'booking_date' => $futureDate,
            'start_time' => '13:00:00',
            'end_time' => '15:00:00',
            'status' => Booking::STATUS_MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->get('/admin/bookings')
            ->assertOk()
            ->assertSee($studentA->name)
            ->assertSee($lab->code);

        // Approval of overlapping booking must fail.
        $this->actingAs($admin)
            ->patch("/admin/bookings/{$conflictingPending->id}/approve")
            ->assertRedirect("/admin/bookings/{$conflictingPending->id}")
            ->assertSessionHas('error');

        $this->assertSame(Booking::STATUS_MENUNGGU, $conflictingPending->fresh()->status);

        // Rejection requires admin_note.
        $this->actingAs($admin)
            ->patch("/admin/bookings/{$conflictingPending->id}/reject", ['admin_note' => ''])
            ->assertSessionHasErrors(['admin_note']);

        $this->actingAs($admin)
            ->patch("/admin/bookings/{$conflictingPending->id}/reject", [
                'admin_note' => 'Jadwal bentrok dengan booking yang telah disetujui.',
            ])
            ->assertRedirect("/admin/bookings/{$conflictingPending->id}")
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DITOLAK, $conflictingPending->fresh()->status);
        $this->assertSame('Jadwal bentrok dengan booking yang telah disetujui.', $conflictingPending->fresh()->admin_note);

        // Clean booking can be approved.
        $this->actingAs($admin)
            ->patch("/admin/bookings/{$cleanPending->id}/approve")
            ->assertRedirect("/admin/bookings/{$cleanPending->id}")
            ->assertSessionHas('success');

        $this->assertSame(Booking::STATUS_DISETUJUI, $cleanPending->fresh()->status);
        $this->assertSame(Booking::STATUS_DISETUJUI, $approved->fresh()->status);
    }

    private function createLab(string $code, int $capacity, bool $isActive): Lab
    {
        return Lab::create([
            'code' => $code,
            'name' => "Laboratorium {$code}",
            'location' => 'Gedung Dago, Lantai 3',
            'capacity' => $capacity,
            'is_active' => $isActive,
        ]);
    }

    private function createBooking(User $user, Lab $lab, array $overrides = []): Booking
    {
        $booking = new Booking([
            'lab_id' => $lab->id,
            'booking_date' => $overrides['booking_date'] ?? now()->addDays(2)->toDateString(),
            'start_time' => $overrides['start_time'] ?? '09:00:00',
            'end_time' => $overrides['end_time'] ?? '11:00:00',
            'purpose' => $overrides['purpose'] ?? 'Praktikum Rutin',
            'participants' => $overrides['participants'] ?? 15,
        ]);
        $booking->user_id = $user->id;
        $booking->status = $overrides['status'] ?? Booking::STATUS_MENUNGGU;
        $booking->admin_note = $overrides['admin_note'] ?? null;
        $booking->save();

        return $booking;
    }
}
