<?php

namespace App\Http\Controllers\Jury;

use App\Http\Controllers\Controller;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $juryId = $request->user()->id;

        $projects = Project::with(['evaluations' => fn ($q) => $q->where('jury_id', $juryId)])
            ->get()
            ->map(function ($project) {
                $project->setAttribute('my_evaluation', $project->evaluations->first());
                return $project;
            })
            ->sortBy(fn ($p) => $p->my_evaluation ? 1 : 0)
            ->values();

        return view('jury.projects.index', compact('projects'));
    }

    public function score(Request $request, Project $project)
    {
        $existing = Evaluation::with('scores')
            ->where('jury_id', $request->user()->id)
            ->where('project_id', $project->id)
            ->first();

        $criteria = Criterion::orderBy('id')->get();

        return view('jury.projects.score', compact('project', 'existing', 'criteria'));
    }
}
