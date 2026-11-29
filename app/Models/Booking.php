<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    /**
     * Allowed booking statuses.
     *
     * @var array<int, string>
     */
    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
        self::STATUS_DIBATALKAN,
    ];

    /**
     * Statuses that occupy a laboratory schedule slot.
     *
     * @var array<int, string>
     */
    public const ACTIVE_SCHEDULE_STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
    ];

    /**
     * Bootstrap badge styles and labels keyed by booking status.
     *
     * @var array<string, array{class: string, label: string}>
     */
    public const STATUS_BADGES = [
        self::STATUS_MENUNGGU => ['class' => 'bg-warning text-dark', 'label' => 'Menunggu'],
        self::STATUS_DISETUJUI => ['class' => 'bg-success', 'label' => 'Disetujui'],
        self::STATUS_DITOLAK => ['class' => 'bg-danger', 'label' => 'Ditolak'],
        self::STATUS_DIBATALKAN => ['class' => 'bg-secondary', 'label' => 'Dibatalkan'],
    ];

    /**
     * The attributes that are mass assignable from student booking input.
     * user_id, status, and admin_note are intentionally excluded so they must
     * be assigned explicitly by backend logic.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'lab_id',
        'booking_date',
        'start_time',
        'end_time',
        'purpose',
        'participants',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'lab_id' => 'integer',
        'booking_date' => 'date',
        'participants' => 'integer',
    ];

    /**
     * Get the user (mahasiswa) who owns this booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the laboratory associated with this booking.
     */
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    /**
     * Determine whether this booking is still waiting for admin review.
     */
    public function isPending(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Determine whether the booking owner may cancel this booking.
     */
    public function isCancellableByOwner(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Determine whether this booking occupies a schedule slot against overlaps.
     */
    public function occupiesScheduleSlot(): bool
    {
        return in_array($this->status, self::ACTIVE_SCHEDULE_STATUSES, true);
    }

    /**
     * Get the Bootstrap badge class and label for the current booking status.
     *
     * @return array{class: string, label: string}
     */
    public function statusBadge(): array
    {
        return self::STATUS_BADGES[$this->status] ?? [
            'class' => 'bg-secondary',
            'label' => ucfirst((string) $this->status),
        ];
    }

    /**
     * Format the start and end time range as HH:MM - HH:MM.
     */
    public function formattedTimeRange(): string
    {
        return substr((string) $this->start_time, 0, 5) . ' - ' . substr((string) $this->end_time, 0, 5);
    }

    /**
     * Scope active bookings (menunggu or disetujui) that overlap a given schedule window.
     */
    public function scopeOverlappingSchedule(
        Builder $query,
        int $labId,
        string $bookingDate,
        string $startTime,
        string $endTime,
        ?int $ignoreBookingId = null
    ): Builder {
        return $query
            ->where('lab_id', $labId)
            ->whereDate('booking_date', $bookingDate)
            ->whereIn('status', self::ACTIVE_SCHEDULE_STATUSES)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->when(
                $ignoreBookingId !== null,
                fn (Builder $subQuery) => $subQuery->where('id', '!=', $ignoreBookingId)
            );
    }
}
