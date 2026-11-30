<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'district',
        'group_hq',
        'state',
    ];

    /**
     * Get the cadets associated with this unit.
     */
    public function cadets(): HasMany
    {
        return $this->hasMany(Cadet::class);
    }
}

