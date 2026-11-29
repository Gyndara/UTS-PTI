<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Lab;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class BookingManagementController extends Controller
{
    /**
     * Display all bookings with student and laboratory relations and filters.
     */
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        $statusFilter = trim((string) $request->query('status', ''));
        if (! in_array($statusFilter, Booking::STATUSES, true)) {
            $statusFilter = '';
        }

        $rawDateFilter = trim((string) $request->query('booking_date', ''));
        $parsedDate = \DateTimeImmutable::createFromFormat('Y-m-d', $rawDateFilter);
        $dateFilter = ($parsedDate && $parsedDate->format('Y-m-d') === $rawDateFilter)
            ? $rawDateFilter
            : '';

        $labFilter = $request->integer('lab_id') ?: null;
        $search = trim((string) $request->query('search', ''));

        $query = Booking::query()
            ->with(['user', 'lab'])
            ->orderByRaw("CASE WHEN status = ? THEN 0 ELSE 1 END", [Booking::STATUS_MENUNGGU])
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->orderByDesc('id');

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        if ($dateFilter !== '') {
            $query->whereDate('booking_date', $dateFilter);
        }

        if ($labFilter !== null) {
            $query->where('lab_id', $labFilter);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('purpose', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('lab', function ($labQuery) use ($search) {
                        $labQuery->where('code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->get();
        $labs = Lab::query()->orderBy('code')->get();

        $statusCounts = Booking::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $summary = [
            'total' => (int) $statusCounts->sum(),
            'menunggu' => (int) ($statusCounts[Booking::STATUS_MENUNGGU] ?? 0),
            'disetujui' => (int) ($statusCounts[Booking::STATUS_DISETUJUI] ?? 0),
            'ditolak' => (int) ($statusCounts[Booking::STATUS_DITOLAK] ?? 0),
            'dibatalkan' => (int) ($statusCounts[Booking::STATUS_DIBATALKAN] ?? 0),
        ];

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'labs' => $labs,
            'statuses' => Booking::STATUS_BADGES,
            'statusFilter' => $statusFilter,
            'dateFilter' => $dateFilter,
            'labFilter' => $labFilter,
            'search' => $search,
            'summary' => $summary,
        ]);
    }

    /**
     * Display full booking details and any conflicting schedule slots for admin review.
     */
    public function show(Request $request, Booking $booking): View
    {
        $this->ensureAdmin($request);

        $booking->load(['user', 'lab']);

        $conflictingBookings = collect();
        if ($booking->booking_date !== null) {
            $conflictingBookings = Booking::query()
                ->with('user')
                ->overlappingSchedule(
                    $booking->lab_id,
                    $booking->booking_date->toDateString(),
                    (string) $booking->start_time,
                    (string) $booking->end_time,
                    $booking->id
                )
                ->orderBy('start_time')
                ->get();
        }

        return view('admin.bookings.show', [
            'booking' => $booking,
            'conflictingBookings' => $conflictingBookings,
        ]);
    }

    /**
     * Approve a pending booking after re-checking lab availability and schedule overlaps.
     */
    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate(
            [
                'admin_note' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'admin_note.max' => 'Catatan admin maksimal 1000 karakter.',
            ]
        );

        $note = isset($validated['admin_note']) ? trim((string) $validated['admin_note']) : null;
        if ($note === '') {
            $note = null;
        }

        $result = DB::transaction(function () use ($booking, $note): array {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedBooking->isPending()) {
                $label = strtolower($lockedBooking->statusBadge()['label']);

                return [
                    'ok' => false,
                    'message' => "Booking #{$lockedBooking->id} berstatus {$label} sehingga tidak dapat disetujui.",
                ];
            }

            $lockedLab = Lab::query()
                ->whereKey($lockedBooking->lab_id)
                ->lockForUpdate()
                ->first();

            if (! $lockedLab || ! $lockedLab->is_active) {
                return [
                    'ok' => false,
                    'message' => 'Laboratorium terkait sedang nonaktif atau tidak tersedia sehingga booking tidak dapat disetujui.',
                ];
            }

            if ($lockedBooking->participants > $lockedLab->capacity) {
                return [
                    'ok' => false,
                    'message' => "Jumlah peserta ({$lockedBooking->participants}) melebihi kapasitas maksimal {$lockedLab->code} ({$lockedLab->capacity} peserta).",
                ];
            }

            $conflictingBooking = Booking::query()
                ->overlappingSchedule(
                    $lockedLab->id,
                    $lockedBooking->booking_date->toDateString(),
                    (string) $lockedBooking->start_time,
                    (string) $lockedBooking->end_time,
                    $lockedBooking->id
                )
                ->lockForUpdate()
                ->orderBy('start_time')
                ->first();

            if ($conflictingBooking) {
                $dateLabel = Carbon::parse($conflictingBooking->booking_date)->format('d/m/Y');
                $conflictStatus = strtolower($conflictingBooking->statusBadge()['label']);

                return [
                    'ok' => false,
                    'message' => "Tidak dapat menyetujui booking #{$lockedBooking->id} karena bertabrakan dengan booking #{$conflictingBooking->id} ({$dateLabel}, {$conflictingBooking->formattedTimeRange()} WIB, status: {$conflictStatus}).",
                ];
            }

            $lockedBooking->status = Booking::STATUS_DISETUJUI;
            if ($note !== null) {
                $lockedBooking->admin_note = $note;
            }
            $lockedBooking->save();

            return [
                'ok' => true,
                'message' => "Booking #{$lockedBooking->id} untuk {$lockedLab->code} berhasil disetujui.",
            ];
        });

        return $this->redirectAfterAction($booking, $result['ok'], $result['message']);
    }

    /**
     * Reject a pending booking with a mandatory rejection note.
     */
    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate(
            [
                'admin_note' => ['required', 'string', 'min:3', 'max:1000'],
            ],
            [
                'admin_note.required' => 'Catatan atau alasan penolakan wajib diisi.',
                'admin_note.min' => 'Alasan penolakan minimal 3 karakter.',
                'admin_note.max' => 'Alasan penolakan maksimal 1000 karakter.',
            ]
        );

        $note = trim((string) $validated['admin_note']);

        $result = DB::transaction(function () use ($booking, $note): array {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedBooking->isPending()) {
                $label = strtolower($lockedBooking->statusBadge()['label']);

                return [
                    'ok' => false,
                    'message' => "Booking #{$lockedBooking->id} berstatus {$label} sehingga tidak dapat ditolak.",
                ];
            }

            $lockedBooking->status = Booking::STATUS_DITOLAK;
            $lockedBooking->admin_note = $note;
            $lockedBooking->save();

            return [
                'ok' => true,
                'message' => "Booking #{$lockedBooking->id} telah ditolak beserta catatan penolakan.",
            ];
        });

        return $this->redirectAfterAction($booking, $result['ok'], $result['message']);
    }

    /**
     * Cancel a pending or approved booking by admin when needed.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate(
            [
                'admin_note' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'admin_note.max' => 'Catatan pembatalan maksimal 1000 karakter.',
            ]
        );

        $note = isset($validated['admin_note']) ? trim((string) $validated['admin_note']) : null;
        if ($note === '') {
            $note = null;
        }

        $result = DB::transaction(function () use ($booking, $note): array {
            $lockedBooking = Booking::query()
                ->whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedBooking->occupiesScheduleSlot()) {
                $label = strtolower($lockedBooking->statusBadge()['label']);

                return [
                    'ok' => false,
                    'message' => "Booking #{$lockedBooking->id} sudah berstatus {$label} dan tidak dapat dibatalkan.",
                ];
            }

            $lockedBooking->status = Booking::STATUS_DIBATALKAN;
            if ($note !== null) {
                $lockedBooking->admin_note = $note;
            }
            $lockedBooking->save();

            return [
                'ok' => true,
                'message' => "Booking #{$lockedBooking->id} berhasil dibatalkan oleh admin.",
            ];
        });

        return $this->redirectAfterAction($booking, $result['ok'], $result['message']);
    }

    /**
     * Enforce admin authorization as defense-in-depth inside the controller.
     */
    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'Hanya admin yang dapat mengelola atau memproses status booking.');
        }
    }

    /**
     * Redirect safely back to admin booking detail or index with a flash message.
     */
    private function redirectAfterAction(Booking $booking, bool $success, string $message): RedirectResponse
    {
        $flashKey = $success ? 'success' : 'error';

        if (Route::has('admin.bookings.show')) {
            return redirect()
                ->route('admin.bookings.show', $booking)
                ->with($flashKey, $message);
        }

        if (Route::has('admin.bookings.index')) {
            return redirect()
                ->route('admin.bookings.index')
                ->with($flashKey, $message);
        }

        return back()->with($flashKey, $message);
    }
}
