<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['jury_id', 'project_id', 'total_score', 'average_score', 'comment'])]
class Evaluation extends Model
{
    public function jury(): BelongsTo
    {
        return $this->belongsTo(User::class, 'jury_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class);
    }

    public function recalcTotals(): void
    {
        $sum = (int) $this->scores()->sum('score');
        $count = $this->scores()->count();

        $this->total_score = $sum;
        $this->average_score = $count > 0 ? round($sum / $count, 2) : 0;
        $this->save();
    }
}
