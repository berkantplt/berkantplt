<?php

use App\Http\Controllers\Admin\CriterionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JuryController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Jury\ProjectController as JuryProjectController;
use App\Http\Controllers\Jury\ScoreController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
});

Route::get('/home', function () {
    $user = Auth::user();
    return $user->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('jury.projects.index');
})->middleware('auth')->name('home');

Route::get('/dashboard', fn () => redirect()->route('home'))
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
    Route::resource('juries', JuryController::class)->except('show');
    Route::get('projects/import', [AdminProjectController::class, 'importForm'])->name('projects.import');
    Route::post('projects/import', [AdminProjectController::class, 'import'])->name('projects.import.store');
    Route::get('projects/import/template', [AdminProjectController::class, 'importTemplate'])->name('projects.import.template');
    Route::resource('projects', AdminProjectController::class)->except('show');
    Route::resource('criteria', CriterionController::class)
        ->parameters(['criteria' => 'criterion'])
        ->except('show');
    Route::get('results', [ResultController::class, 'index'])->name('results.index');
    Route::get('results/{project}', [ResultController::class, 'show'])->name('results.show');
});

Route::middleware(['auth', 'jury'])->prefix('jury')->name('jury.')->group(function () {
    Route::get('projects', [JuryProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/{project}/score', [JuryProjectController::class, 'score'])->name('projects.score');
    Route::post('projects/{project}/score', [ScoreController::class, 'store'])->name('projects.score.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
