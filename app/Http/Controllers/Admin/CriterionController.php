<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CriterionController extends Controller
{
    public function index()
    {
        $criteria = Criterion::orderBy('id')->get();
        $evaluationCount = Evaluation::count();

        return view('admin.criteria.index', compact('criteria', 'evaluationCount'));
    }

    public function create()
    {
        return view('admin.criteria.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        Criterion::create($data);

        return redirect()->route('admin.criteria.index')->with('status', 'Kriter eklendi.');
    }

    public function edit(Criterion $criterion)
    {
        return view('admin.criteria.edit', compact('criterion'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $criterion->update($data);

        return redirect()->route('admin.criteria.index')->with('status', 'Kriter güncellendi.');
    }

    public function destroy(Criterion $criterion)
    {
        DB::transaction(function () use ($criterion) {
            $affectedEvaluationIds = $criterion->evaluationScores()->pluck('evaluation_id')->unique();

            $criterion->delete();

            Evaluation::whereIn('id', $affectedEvaluationIds)->get()->each->recalcTotals();
        });

        return redirect()->route('admin.criteria.index')->with('status', 'Kriter silindi ve etkilenen değerlendirme toplamları yeniden hesaplandı.');
    }
}
