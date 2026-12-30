<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cadet extends Model
{
    use HasFactory;

    protected $fillable = [
        'unit_id',
        'roll_number',
        'enrollment_no',
        'name',
        'date_of_birth',
        'gender',
        'category',
        'rank',
        'wing',
        'college',
        'course',
        'year',
        'phone',
        'email',
        'address',
        'blood_group',
        'ncc_certificate',
        'camp_attended',
        'status',
        'photo',
        'joined_date',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joined_date' => 'date',
        'year' => 'integer',
    ];

    /**
     * Get the unit that the cadet belongs to.
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Get the login user account associated with this cadet.
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /**
     * Wing badge color class helper.
     */
    public function getWingBadgeClassAttribute(): string
    {
        return match ($this->wing) {
            'Army' => 'badge-army',
            'Navy' => 'badge-navy',
            'Air Force' => 'badge-airforce',
            default => 'badge-secondary',
        };
    }

    /**
     * Status badge color class helper.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Active' => 'bg-success text-white',
            'Inactive' => 'bg-warning text-dark',
            'Passed Out' => 'bg-secondary text-white',
            default => 'bg-light text-dark',
        };
    }

    /**
     * Check whether the cadet is eligible for a completion certificate.
     */
    public function getIsPassedOutAttribute(): bool
    {
        return $this->status === 'Passed Out';
    }

    /**
     * Deterministic official-style certificate reference number.
     */
    public function getCertificateNumberAttribute(): string
    {
        $wingCode = match ($this->wing) {
            'Army' => 'ARMY',
            'Navy' => 'NAVY',
            'Air Force' => 'AIR',
            default => 'NCC',
        };

        $certCode = $this->ncc_certificate !== 'None'
            ? $this->ncc_certificate
            : 'COMP';

        $year = $this->updated_at?->format('Y') ?? date('Y');

        return sprintf('NCC/GUJ/%s/%s/%s/%04d', $wingCode, $certCode, $year, $this->id);
    }

    /**
     * Photo URL helper (handles default avatar if photo is null).
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && file_exists(public_path('uploads/cadets/' . $this->photo))) {
            return asset('uploads/cadets/' . $this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=0d2b45&color=ffffff&size=150&bold=true';
    }
}

