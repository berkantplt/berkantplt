<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ResultController extends Controller
{
    public function index()
    {
        $projects = Project::with('evaluations')->get()
            ->sort(function ($a, $b) {
                return [$b->averageScore(), $b->totalScore(), $b->juryCount()]
                    <=> [$a->averageScore(), $a->totalScore(), $a->juryCount()];
            })
            ->values();

        return view('admin.results.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $project->load(['evaluations.jury', 'evaluations.scores']);

        return view('admin.results.show', compact('project'));
    }
}
