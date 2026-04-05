<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    
  Route::get('/dashboard', function () {
    $userId = auth()->id();

    $total    = \App\Models\Incident::where('user_id', $userId)->count();
    $nouveaux = \App\Models\Incident::where('user_id', $userId)->where('statut', 'nouveau')->count();
    $en_cours = \App\Models\Incident::where('user_id', $userId)->where('statut', 'en_cours')->count();
    $resolus  = \App\Models\Incident::where('user_id', $userId)->where('statut', 'resolu')->count();
    $derniers = \App\Models\Incident::where('user_id', $userId)->latest()->take(5)->get();

    // Données pour graphiques
    $parType = \App\Models\Incident::where('user_id', $userId)
        ->selectRaw('type, count(*) as total')
        ->groupBy('type')
        ->pluck('total', 'type');

    $parMois = \App\Models\Incident::where('user_id', $userId)
        ->selectRaw('MONTH(created_at) as mois, count(*) as total')
        ->groupBy('mois')
        ->orderBy('mois')
        ->pluck('total', 'mois');

    return view('dashboard', compact(
        'total', 'nouveaux', 'en_cours', 'resolus',
        'derniers', 'parType', 'parMois'
    ));
})->name('dashboard');

    // Routes Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes Incidents
    Route::get('/incidents/export-pdf', [IncidentController::class, 'exportPdf'])->name('incidents.pdf');
    Route::resource('incidents', IncidentController::class);
    Route::post('/theme', [ThemeController::class, 'change'])->name('theme.change');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
});

require __DIR__.'/auth.php';