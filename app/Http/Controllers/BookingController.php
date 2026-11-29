<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lab;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display the authenticated student's bookings from the database.
     */
    public function index(Request $request): View
    {
        $statusFilter = trim((string) $request->query('status', ''));
        if (! in_array($statusFilter, Booking::STATUSES, true)) {
            $statusFilter = '';
        }

        $rawDateFilter = trim((string) $request->query('booking_date', ''));
        $parsedDate = \DateTimeImmutable::createFromFormat('Y-m-d', $rawDateFilter);
        $dateFilter = ($parsedDate && $parsedDate->format('Y-m-d') === $rawDateFilter)
            ? $rawDateFilter
            : '';

        $query = Booking::query()
            ->with('lab')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->orderByDesc('id');

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        if ($dateFilter !== '') {
            $query->whereDate('booking_date', $dateFilter);
        }

        $bookings = $query->get();

        return view('bookings.index', [
            'bookings' => $bookings,
            'statusFilter' => $statusFilter,
            'dateFilter' => $dateFilter,
            'statuses' => Booking::STATUS_BADGES,
        ]);
    }

    /**
     * Show the booking creation form with active laboratories from the database.
     */
    public function create(Request $request): View
    {
        $labs = Lab::query()
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $selectedLabId = $request->integer('lab_id') ?: null;
        if ($selectedLabId !== null && ! $labs->contains('id', $selectedLabId)) {
            $selectedLabId = null;
        }

        return view('bookings.create', [
            'labs' => $labs,
            'selectedLabId' => $selectedLabId,
        ]);
    }

    /**
     * Validate and store a newly submitted booking for the authenticated user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                'lab_id' => [
                    'required',
                    'integer',
                    Rule::exists('labs', 'id')->where('is_active', true),
                ],
                'booking_date' => ['required', 'date', 'after_or_equal:today'],
                'start_time' => ['required', 'date_format:H:i'],
                'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
                'purpose' => ['required', 'string', 'min:3', 'max:1000'],
                'participants' => ['required', 'integer', 'min:1'],
            ],
            [
                'lab_id.required' => 'Laboratorium wajib dipilih.',
                'lab_id.integer' => 'Pilihan laboratorium tidak valid.',
                'lab_id.exists' => 'Laboratorium yang dipilih tidak ditemukan atau sedang nonaktif.',
                'booking_date.required' => 'Tanggal penggunaan wajib diisi.',
                'booking_date.date' => 'Format tanggal penggunaan tidak valid.',
                'booking_date.after_or_equal' => 'Tanggal penggunaan tidak boleh berada di masa lalu.',
                'start_time.required' => 'Jam mulai wajib diisi.',
                'start_time.date_format' => 'Format jam mulai harus JJ:MM.',
                'end_time.required' => 'Jam selesai wajib diisi.',
                'end_time.date_format' => 'Format jam selesai harus JJ:MM.',
                'end_time.after' => 'Jam selesai harus lebih besar daripada jam mulai.',
                'purpose.required' => 'Keperluan booking wajib diisi.',
                'purpose.min' => 'Keperluan booking minimal 3 karakter.',
                'purpose.max' => 'Keperluan booking maksimal 1000 karakter.',
                'participants.required' => 'Jumlah peserta wajib diisi.',
                'participants.integer' => 'Jumlah peserta harus berupa angka bulat.',
                'participants.min' => 'Jumlah peserta minimal 1 orang.',
            ]
        );

        $selectedLab = null;

        $validator->after(function ($validator) use ($request, &$selectedLab) {
            if ($validator->errors()->has('lab_id')) {
                return;
            }

            $selectedLab = Lab::query()
                ->where('is_active', true)
                ->find($request->integer('lab_id'));

            if (! $selectedLab) {
                $validator->errors()->add('lab_id', 'Laboratorium yang dipilih tidak aktif atau tidak tersedia.');

                return;
            }

            if (! $validator->errors()->has('participants')) {
                $participants = $request->integer('participants');
                if ($participants > $selectedLab->capacity) {
                    $validator->errors()->add(
                        'participants',
                        "Jumlah peserta ({$participants}) melebihi kapasitas maksimal {$selectedLab->code} ({$selectedLab->capacity} peserta)."
                    );
                }
            }

            if (
                ! $validator->errors()->has('booking_date')
                && ! $validator->errors()->has('start_time')
                && ! $validator->errors()->has('end_time')
            ) {
                $bookingDate = (string) $request->input('booking_date');
                $startTime = (string) $request->input('start_time') . ':00';
                $endTime = (string) $request->input('end_time') . ':00';

                $conflictingBooking = Booking::query()
                    ->overlappingSchedule($selectedLab->id, $bookingDate, $startTime, $endTime)
                    ->orderBy('start_time')
                    ->first();

                if ($conflictingBooking) {
                    $validator->errors()->add(
                        'start_time',
                        $this->buildConflictMessage($selectedLab, $conflictingBooking)
                    );
                }
            }
        });

        $validated = $validator->validate();

        $startTime = $validated['start_time'] . ':00';
        $endTime = $validated['end_time'] . ':00';
        $participants = (int) $validated['participants'];
        $userId = $request->user()->id;

        // Re-check lab status, capacity, and schedule overlap inside a transaction
        // to guard against concurrent submissions for the same laboratory slot.
        DB::transaction(function () use ($selectedLab, $validated, $startTime, $endTime, $participants, $userId): void {
            $lockedLab = Lab::query()
                ->whereKey($selectedLab->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedLab || ! $lockedLab->is_active) {
                throw ValidationException::withMessages([
                    'lab_id' => 'Laboratorium yang dipilih sudah tidak aktif atau tidak tersedia.',
                ]);
            }

            if ($participants > $lockedLab->capacity) {
                throw ValidationException::withMessages([
                    'participants' => "Jumlah peserta ({$participants}) melebihi kapasitas maksimal {$lockedLab->code} ({$lockedLab->capacity} peserta).",
                ]);
            }

            $conflictingBooking = Booking::query()
                ->overlappingSchedule($lockedLab->id, $validated['booking_date'], $startTime, $endTime)
                ->lockForUpdate()
                ->orderBy('start_time')
                ->first();

            if ($conflictingBooking) {
                throw ValidationException::withMessages([
                    'start_time' => $this->buildConflictMessage($lockedLab, $conflictingBooking),
                ]);
            }

            // Ownership and initial status are strictly controlled by backend logic.
            $booking = new Booking([
                'lab_id' => $lockedLab->id,
                'booking_date' => $validated['booking_date'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'purpose' => trim($validated['purpose']),
                'participants' => $participants,
            ]);
            $booking->user_id = $userId;
            $booking->status = Booking::STATUS_MENUNGGU;
            $booking->save();
        });

        $redirectTarget = Route::has('bookings.index')
            ? route('bookings.index')
            : (Route::has('bookings.create') ? route('bookings.create') : route('dashboard'));

        return redirect($redirectTarget)
            ->with('success', "Pengajuan booking untuk {$selectedLab->code} berhasil dikirim dengan status menunggu persetujuan.");
    }

    /**
     * Display details for a specific booking owned by the authenticated student.
     */
    public function show(Request $request, Booking $booking): View
    {
        $user = $request->user();
        if (! $user->isAdmin() && (int) $booking->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat detail booking milik pengguna lain.');
        }

        $booking->load(['lab', 'user']);

        return view('bookings.show', [
            'booking' => $booking,
        ]);
    }

    /**
     * Cancel a pending booking owned by the authenticated student.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && (int) $booking->user_id !== (int) $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk membatalkan booking milik pengguna lain.');
        }

        $cancelled = DB::transaction(function () use ($booking): bool {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedBooking->isCancellableByOwner()) {
                return false;
            }

            $lockedBooking->status = Booking::STATUS_DIBATALKAN;
            $lockedBooking->save();

            return true;
        });

        if (! $cancelled) {
            return back()->with('error', 'Booking hanya dapat dibatalkan apabila statusnya masih menunggu persetujuan.');
        }

        return back()->with('success', 'Pengajuan booking berhasil dibatalkan.');
    }

    /**
     * Format a clear conflict message describing the overlapping schedule slot.
     */
    private function buildConflictMessage(Lab $lab, Booking $conflictingBooking): string
    {
        $dateLabel = Carbon::parse($conflictingBooking->booking_date)->format('d/m/Y');
        $statusLabel = strtolower($conflictingBooking->statusBadge()['label']);

        return "Jadwal {$lab->code} pada {$dateLabel} pukul {$conflictingBooking->formattedTimeRange()} WIB sudah terpakai (status: {$statusLabel}). Silakan pilih jam lain.";
    }
}
