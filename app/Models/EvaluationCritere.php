<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationCritere extends Model
{
    use HasFactory;

    protected $table = 'evaluation_criteres';

    protected $fillable = [
        'evaluation_id',
        'critere',
        'note',
        'poids',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'note' => 'decimal:2',
            'poids' => 'decimal:2',
        ];
    }

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }

    public function getNotePondereeAttribute(): float
    {
        return ($this->note * $this->poids) / 100;
    }

    public function getBarColorAttribute(): string
    {
        $ratio = $this->note / 20;
        if ($ratio >= 0.8) return 'bg-emerald-500';
        if ($ratio >= 0.6) return 'bg-amber-500';
        if ($ratio >= 0.4) return 'bg-orange-500';
        return 'bg-red-500';
    }
}