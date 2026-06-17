<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\FileRepositoryController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Portfolio
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Jadwal Kuliah
    Route::resource('schedules', ScheduleController::class);

    // Tugas dan Deadline
    Route::resource('assignments', AssignmentController::class);

    // Repository File
    Route::resource('files', FileRepositoryController::class);

    // Portofolio
    Route::resource('skills', SkillController::class);
    Route::resource('certificates', CertificateController::class);
    Route::resource('projects', ProjectController::class);

    // AI Assistant — chat sessions
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::post('/chats/new', [ChatController::class, 'newSession'])->name('chats.new');
    Route::get('/chats/{chatSession}', [ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats/{chatSession}/message', [ChatController::class, 'sendMessage'])->name('chats.message');
    Route::delete('/chats/{chatSession}', [ChatController::class, 'destroy'])->name('chats.destroy');

    // Export
    Route::get('/export/cv', [\App\Http\Controllers\ExportController::class, 'exportCV'])->name('export.cv');
    Route::get('/export/portfolio', [\App\Http\Controllers\ExportController::class, 'exportPortfolio'])->name('export.portfolio');
    Route::get('/export/transcript', [\App\Http\Controllers\ExportController::class, 'exportTranscript'])->name('export.transcript');

});

require __DIR__.'/auth.php';
