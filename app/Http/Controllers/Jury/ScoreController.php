<?php

namespace App\Http\Controllers\Jury;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\EvaluationScore;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScoreController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $exists = Evaluation::where('jury_id', $request->user()->id)
            ->where('project_id', $project->id)
            ->exists();

        if ($exists) {
            return redirect()->route('jury.projects.index')
                ->with('status', 'Bu projeyi daha önce değerlendirdiniz. Aynı proje için tekrar puan veremezsiniz.');
        }

        $criteria = Criterion::orderBy('id')->get();

        if ($criteria->isEmpty()) {
            return redirect()->route('jury.projects.index')
                ->with('status', 'Henüz değerlendirme kriteri tanımlanmamış. Lütfen yöneticiyle iletişime geçin.');
        }

        $rules = [
            'comment' => ['nullable', 'string', 'max:1000'],
            'scores' => ['required', 'array'],
        ];
        foreach ($criteria as $criterion) {
            $rules["scores.{$criterion->id}"] = ['required', 'integer', 'between:1,5'];
        }

        $data = $request->validate($rules);

        $total = array_sum($data['scores']);
        $count = count($data['scores']);
        $average = $count > 0 ? round($total / $count, 2) : 0;

        DB::transaction(function () use ($request, $project, $data, $criteria, $total, $average) {
            $evaluation = Evaluation::create([
                'jury_id' => $request->user()->id,
                'project_id' => $project->id,
                'total_score' => $total,
                'average_score' => $average,
                'comment' => $data['comment'] ?? null,
            ]);

            foreach ($criteria as $criterion) {
                EvaluationScore::create([
                    'evaluation_id' => $evaluation->id,
                    'criterion_id' => $criterion->id,
                    'score' => $data['scores'][$criterion->id],
                ]);
            }
        });

        return redirect()->route('jury.projects.index')
            ->with('status', "\"{$project->name}\" projesi için değerlendirmeniz başarıyla kaydedildi.");
    }
}
