<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Project;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $juryCount = User::where('role', 'jury')->count();
        $projectCount = Project::count();
        $evaluationCount = Evaluation::count();
        $expectedEvaluations = $juryCount * $projectCount;
        $completionRate = $expectedEvaluations > 0
            ? round(($evaluationCount / $expectedEvaluations) * 100)
            : 0;

        return view('admin.dashboard', [
            'juryCount' => $juryCount,
            'projectCount' => $projectCount,
            'scoreCount' => $evaluationCount,
            'expectedScores' => $expectedEvaluations,
            'completionRate' => $completionRate,
        ]);
    }
}
