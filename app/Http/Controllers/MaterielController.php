<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaterielRequest;
use App\Http\Requests\UpdateMaterielRequest;
use App\Models\Category;
use App\Models\Materiel;

class MaterielController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Materiel::with('category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('numero_serie', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($etat = $request->input('etat')) {
            $query->where('etat', $etat);
        }

        $materiels = $query->orderBy('nom')->paginate(10)->withQueryString();
        $categories = Category::orderBy('nom')->get();

        return view('materiels.index', compact('materiels', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('nom')->get();

        return view('materiels.create', compact('categories'));
    }

    public function store(StoreMaterielRequest $request)
    {
        Materiel::create($request->validated());

        return redirect()->route('materiels.index')
            ->with('success', 'Matériel créé avec succès.');
    }

    public function show(Materiel $materiel)
    {
        $materiel->load('category', 'emprunts.user');

        return view('materiels.show', compact('materiel'));
    }

    public function edit(Materiel $materiel)
    {
        $categories = Category::orderBy('nom')->get();

        return view('materiels.edit', compact('materiel', 'categories'));
    }

    public function update(UpdateMaterielRequest $request, Materiel $materiel)
    {
        $materiel->update($request->validated());

        return redirect()->route('materiels.index')
            ->with('success', 'Matériel mis à jour avec succès.');
    }

    public function destroy(Materiel $materiel)
    {
        if ($materiel->emprunts()->where('statut', 'en_cours')->exists()) {
            return redirect()->route('materiels.index')
                ->with('error', 'Impossible de supprimer : ce matériel a un emprunt en cours.');
        }

        $materiel->delete();

        return redirect()->route('materiels.index')
            ->with('success', 'Matériel supprimé avec succès.');
    }
}