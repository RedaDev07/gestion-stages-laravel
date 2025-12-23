<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StageController;
use App\Http\Controllers\DemandeStageController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandesSansStageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StagiaireController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group.
|
*/

/* -------------------------------
| Routes Publiques
| ------------------------------- */
Route::get('/', function () {
    return view('home');
})->name('home');

// Offres de stage publiques
Route::get('/offres-de-stage', [StageController::class, 'index'])->name('stages.index');
Route::get('/offres-de-stage/{stage}', [StageController::class, 'show'])->name('stages.show');

// Suivi de demande (accessible sans auth)
Route::get('/suivi-demande', [DemandeStageController::class, 'suivi'])->name('suivi.demande');

/* -------------------------------
| Routes Authentifiées
| ------------------------------- */
Route::middleware('auth')->group(function () {

    // Profil Utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* ---------------
    | Routes Stagiaires
    | --------------- */
    Route::middleware(['role:stagiaire'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/contact', [ContactController::class, 'showForm'])->name('contact');

        // Demande de stage
        Route::get('/demande-stage', [DemandeController::class, 'show'])->name('demande.stage');
        Route::post('/demande-stage', [DemandeController::class, 'store'])->name('demande.stage.store');

        // Mes demandes
        Route::get('/mes-demandes', [DemandeStageController::class, 'index'])->name('demande-stages.index');
        Route::get('/demandes/suivi', [DemandeStageController::class, 'suivi'])->name('suivi.demande');

        // Postuler à un stage spécifique
        Route::get('/stages/{stage}/postuler', [DemandeStageController::class, 'create'])->name('stages.postuler');
        Route::post('/stages/{stage}/postuler', [DemandeStageController::class, 'store'])->name('stages.postuler.store');

        // Demande spontanée
        Route::get('/demande-stage-spontanee', [DemandeController::class, 'createSpontanee'])->name('demande.spontanee');
        Route::post('/demande-stage-spontanee', [DemandeController::class, 'storeSpontanee'])->name('demande.spontanee.store');
    });

    /* ---------------
    | Routes Admin
    | --------------- */
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {





  Route::post('/stagiaires/{id}/affecter', [StagiaireController::class, 'affecter'])->name('stagiaires.affecter');
    Route::put('/stagiaires/{id}/desaffecter', [StagiaireController::class, 'desaffecter'])->name('stagiaires.desaffecter');
    Route::get('/stagiaires/export', [StagiaireController::class, 'export'])->name('stagiaires.export');

       Route::get('/stagiaires', [StagiaireController::class, 'index'])->name('stagiaires.index');
Route::get('/stagiaires/create', [StagiaireController::class, 'create'])->name('stagiaires.create');
Route::post('/stagiaires', [StagiaireController::class, 'store'])->name('stagiaires.store');



        
        
   Route::get('/stagiaires', [StagiaireController::class, 'index'])->name('stagiaires.index');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
       Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
   
        //SMS
       Route::post('/send-sms', [SmsController::class, 'sendSms'])->name('send.sms');

        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/candidatures', [DashboardController::class, 'showCandidatures'])->name('dashboard.candidatures');
        Route::get('/statistiques', [DashboardController::class, 'statistiques'])->name('dashboard.statistiques');

        // Gestion des stages
      Route::get('/stages/show-all', [StageController::class, 'showAll'])->name('admin.stages.show-all');
        Route::get('/stages/create', [StageController::class, 'create'])->name('admin.stages.create');
        Route::post('/stages', [StageController::class, 'store'])->name('admin.stages.store');
        Route::get('/stages/{stage}/edit', [StageController::class, 'edit'])->name('admin.stages.edit');
        Route::put('/stages/{stage}', [StageController::class, 'update'])->name('admin.stages.update');
        Route::delete('/stages/{stage}', [StageController::class, 'destroy'])->name('admin.stages.destroy');
        Route::get('/stages/export', [StageController::class, 'export'])->name('admin.stages.export');
        Route::get('/stages/{stage}', [StageController::class, 'show'])->name('admin.stages.show');

        // Gestion des demandes
        Route::get('/demande-stages', [DemandeStageController::class, 'index'])->name('demande_stages.index');
        Route::get('/demande-stages/pending', [DemandeStageController::class, 'pending'])->name('demande-stages.pending');
        Route::get('/demande-stages/{id}', [DemandeStageController::class, 'show'])->name('demande-stages.show');
        Route::put('/demande-stages/{demande}/accept', [DemandeStageController::class, 'accept'])->name('demande-stages.accept');
        Route::put('/demande-stages/{demande}/reject', [DemandeStageController::class, 'reject'])->name('demande-stages.reject');
        Route::post('/demande-stages/send-acceptance-email/{id}', [DemandeStageController::class, 'sendAcceptanceEmail'])->name('demande-stages.sendAcceptanceEmail');

        // Gestion des demandes sans stage
        Route::get('/demandes-sans-stage', [DemandesSansStageController::class, 'index'])->name('admin.demandes-sans-stage.index');
        Route::put('/demandes-sans-stage/{id}/accept', [DemandesSansStageController::class, 'accept'])->name('admin.demandes-sans-stage.accept');
        Route::put('/demandes-sans-stage/{id}/reject', [DemandesSansStageController::class, 'reject'])->name('admin.demandes-sans-stage.reject');
      Route::post('/envoyer-email/{id}', [DemandeStageController::class, 'sendAcceptanceEmail'])->name('admin.envoyer.email');









    });
});

require __DIR__.'/auth.php';
