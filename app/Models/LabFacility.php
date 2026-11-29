<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabFacility extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'lab_id',
        'name',
        'quantity',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'lab_id' => 'integer',
        'quantity' => 'integer',
    ];

    /**
     * Get the laboratory that owns this facility.
     */
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }
}
