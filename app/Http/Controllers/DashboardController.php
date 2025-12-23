<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DemandeStage;
use App\Models\Stage;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard based on user role.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return view('admin.dashboard', [
                'usersCount' => User::whereHas('demandeStages', function ($query) {
                    $query->whereNotNull('stage_id')->where('statut', 'en attente');
                })->count(),
                'demandeStagesCount' => DemandeStage::whereNull('stage_id')
                    ->where('statut', 'en attente')
                    ->count(),
                'stagesCount' => Stage::count(),
                'stagiaireCount' => DemandeStage::where('statut', 'acceptée')->count(),
                'serviceCount'=>Service::count()
            ]);
        }

        // Pour les stagiaires, affiche une vue simple ou personnalisée
        return view('dashboard'); // => resources/views/dashboard.blade.php
    }
}
