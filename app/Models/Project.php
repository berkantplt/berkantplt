<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['poster_id', 'name', 'description', 'team_name'])]
class Project extends Model
{
    public static function nextPosterId(): string
    {
        $max = self::where('poster_id', 'like', 'P%')
            ->pluck('poster_id')
            ->map(fn ($id) => (int) substr($id, 1))
            ->max() ?? 0;

        return 'P' . str_pad((string) ($max + 1), 3, '0', STR_PAD_LEFT);
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function totalScore(): int
    {
        return (int) $this->evaluations->sum('total_score');
    }

    public function averageScore(): float
    {
        $count = $this->evaluations->count();
        if ($count === 0) {
            return 0.0;
        }
        return round((float) $this->evaluations->sum('average_score') / $count, 2);
    }

    public function juryCount(): int
    {
        return $this->evaluations->count();
    }
}
