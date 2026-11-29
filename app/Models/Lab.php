<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'location',
        'capacity',
        'description',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'capacity' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the facilities belonging to this laboratory.
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(LabFacility::class);
    }

    /**
     * Alias for facilities relationship.
     */
    public function labFacilities(): HasMany
    {
        return $this->facilities();
    }

    /**
     * Get the bookings associated with this laboratory.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
