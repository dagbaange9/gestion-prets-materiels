<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Emprunt;
use App\Models\Materiel;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'categories_count' => Category::count(),
            'materiels_count' => Materiel::count(),
            'materiels_disponibles' => Materiel::where('etat', 'disponible')->count(),
            'materiels_maintenance' => Materiel::where('etat', 'maintenance')->count(),
            'materiels_hors_service' => Materiel::where('etat', 'hors_service')->count(),
            'emprunts_en_cours' => Emprunt::where('statut', 'en_cours')->count(),
            'emprunts_retournes' => Emprunt::where('statut', 'retourne')->count(),
        ];

        $derniersEmprunts = Emprunt::with(['user', 'materiel'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'derniersEmprunts'));
    }
}