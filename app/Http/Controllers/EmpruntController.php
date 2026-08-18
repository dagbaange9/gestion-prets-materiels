<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmpruntRequest;
use App\Models\Emprunt;
use App\Models\Materiel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpruntController extends Controller
{
    public function index(Request $request)
    {
        $query = Emprunt::with(['user', 'materiel']);

        // Un employé ne voit que ses propres emprunts, l'admin voit tout
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($statut = $request->input('statut')) {
            $query->where('statut', $statut);
        }

        $emprunts = $query->orderByDesc('date_emprunt')->paginate(10)->withQueryString();

        return view('emprunts.index', compact('emprunts'));
    }

    public function create()
    {
        $materiels = Materiel::where('etat', 'disponible')
            ->where('quantite_disponible', '>', 0)
            ->orderBy('nom')
            ->get();

        return view('emprunts.create', compact('materiels'));
    }

    public function store(StoreEmpruntRequest $request)
    {
        $materiel = Materiel::findOrFail($request->validated('materiel_id'));

        if (! $materiel->estEmpruntable()) {
            return back()
                ->withInput()
                ->with('error', 'Ce matériel n\'est pas disponible pour un emprunt (stock épuisé, en maintenance ou hors service).');
        }

        DB::transaction(function () use ($request, $materiel) {
            Emprunt::create([
                'user_id' => $request->user()->id,
                'materiel_id' => $materiel->id,
                'date_emprunt' => now()->toDateString(),
                'date_prevue_retour' => $request->validated('date_prevue_retour'),
                'statut' => 'en_cours',
            ]);

            $materiel->decrement('quantite_disponible');
        });

        return redirect()->route('emprunts.index')
            ->with('success', 'Emprunt enregistré avec succès.');
    }

    public function show(Emprunt $emprunt)
    {
        $this->authorizeAccess($emprunt);

        $emprunt->load('user', 'materiel');

        return view('emprunts.show', compact('emprunt'));
    }

    public function retour(Request $request, Emprunt $emprunt)
    {
        $this->authorizeAccess($emprunt);

        if ($emprunt->statut === 'retourne') {
            return back()->with('error', 'Cet emprunt a déjà été retourné.');
        }

        DB::transaction(function () use ($emprunt) {
            $emprunt->update([
                'statut' => 'retourne',
                'date_effective_retour' => now()->toDateString(),
            ]);

            $emprunt->materiel->increment('quantite_disponible');
        });

        return redirect()->route('emprunts.index')
            ->with('success', 'Retour enregistré avec succès.');
    }

    private function authorizeAccess(Emprunt $emprunt): void
    {
        $user = request()->user();

        if (! $user->isAdmin() && $emprunt->user_id !== $user->id) {
            abort(403, 'Accès non autorisé à cet emprunt.');
        }
    }
}