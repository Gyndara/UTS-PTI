<?php

namespace App\Models;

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
}
