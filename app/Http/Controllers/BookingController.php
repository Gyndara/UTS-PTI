<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lab;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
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
        });

        $validated = $validator->validate();

        // Ownership and initial status are strictly controlled by backend logic.
        $booking = new Booking([
            'lab_id' => $selectedLab->id,
            'booking_date' => $validated['booking_date'],
            'start_time' => $validated['start_time'] . ':00',
            'end_time' => $validated['end_time'] . ':00',
            'purpose' => trim($validated['purpose']),
            'participants' => (int) $validated['participants'],
        ]);
        $booking->user_id = $request->user()->id;
        $booking->status = Booking::STATUS_MENUNGGU;
        $booking->save();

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
}
