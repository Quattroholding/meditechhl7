<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Categoría asignada por un doctor a un paciente, con el gasto que la originó.
 *
 * @property int $id
 * @property int $client_id
 * @property int $practitioner_id
 * @property int $patient_id
 * @property int|null $patient_category_id
 * @property string $total_spent
 * @property bool $is_manual
 * @property string|null $manual_reason
 * @property Carbon|null $calculated_at
 */
class PatientCategoryAssignment extends BaseModel
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'practitioner_id',
        'patient_id',
        'patient_category_id',
        'total_spent',
        'is_manual',
        'manual_reason',
        'calculated_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_spent' => 'decimal:2',
            'is_manual' => 'boolean',
            'calculated_at' => 'datetime',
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

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PatientCategory::class, 'patient_category_id');
    }
}
