<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specialty extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_combo',
        'duration_minutes',
        'price',
        'commission_type',
        'commission_value',
        'cabin_type',
    ];

    protected $casts = [
        'is_combo' => 'boolean',
        'duration_minutes' => 'integer',
        'price' => 'decimal:2',
        'commission_value' => 'decimal:2',
    ];

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // Servicios individuales que forman esta combinación
    public function comboServices(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'specialty_combo_items',
            'combo_specialty_id',
            'service_specialty_id'
        )->withTimestamps();
    }

    // Combinaciones en las que participa este servicio individual
    public function includedInCombos(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'specialty_combo_items',
            'service_specialty_id',
            'combo_specialty_id'
        )->withTimestamps();
    }

    public function scopeIndividual($query)
    {
        return $query->where('is_combo', false);
    }

    public function scopeCombos($query)
    {
        return $query->where('is_combo', true);
    }

    public function calculateCommission(?float $amount = null, int $quantity = 1): float
    {
        $baseAmount = $amount ?? (float) ($this->price ?? 0);
        $qty = max(1, $quantity);
        $rate = (float) ($this->commission_value ?? 0);

        if ($this->commission_type === 'fixed') {
            return round($rate * $qty, 2);
        }

        return round(($baseAmount * $qty) * ($rate / 100), 2);
    }
}