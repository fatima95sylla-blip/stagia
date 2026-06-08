<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationGrille extends Model
{
    use HasFactory;

    protected $table = 'evaluation_grilles';

    protected $fillable = [
        'critere',
        'categorie',
        'poids_defaut',
        'description',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'poids_defaut' => 'decimal:2',
            'active' => 'boolean',
        ];
    }
}