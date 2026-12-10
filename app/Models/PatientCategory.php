<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Categoría configurable de pacientes según su gasto en facturas, definida por un doctor.
 *
 * @property int $id
 * @property int $client_id
 * @property int $practitioner_id
 * @property string $name
 * @property string|null $color
 * @property string $min_amount
 * @property string|null $max_amount
 * @property int $position
 * @property string|null $benefit_description
 * @property bool $is_active
 */
class PatientCategory extends BaseModel
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'practitioner_id',
        'name',
        'color',
        'min_amount',
        'max_amount',
        'position',
        'benefit_description',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'min_amount' => 'decimal:2',
            'max_amount' => 'decimal:2',
            'position' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function practitioner(): BelongsTo
    {
        return $this->belongsTo(Practitioner::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(PatientCategoryAssignment::class);
    }

    /**
     * @param  Builder<PatientCategory>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Indica si un gasto cae dentro del rango de la categoría (mínimo inclusivo, máximo inclusivo).
     */
    public function matchesAmount(float $amount): bool
    {
        if ($amount < (float) $this->min_amount) {
            return false;
        }

        return $this->max_amount === null || $amount <= (float) $this->max_amount;
    }
}
