<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'description'])]
class Criterion extends Model
{
    protected $table = 'criteria';

    public const SCALE = [
        1 => 'Çok zayıf / yetersiz',
        2 => 'Geliştirilmeye açık',
        3 => 'Orta düzey / kabul edilebilir',
        4 => 'İyi / güçlü',
        5 => 'Çok iyi / mükemmel',
    ];

    public const MAX_SCORE = 5;

    public function evaluationScores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class);
    }
}
