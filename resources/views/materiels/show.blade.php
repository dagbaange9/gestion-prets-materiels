<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">{{ $materiel->nom }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Catégorie :</strong> {{ $materiel->category->nom }}</p>
                <p><strong>N° série :</strong> {{ $materiel->numero_serie }}</p>
                <p><strong>Quantité disponible :</strong> {{ $materiel->quantite_disponible }}</p>
                <p><strong>État :</strong> {{ ucfirst(str_replace('_', ' ', $materiel->etat)) }}</p>
                <p><strong>Description :</strong> {{ $materiel->description ?: '—' }}</p>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Historique des emprunts</h3>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse ($materiel->emprunts as $emprunt)
                        <li class="py-2">
                            {{ $emprunt->user->name }} — du {{ $emprunt->date_emprunt->format('d/m/Y') }}
                            au {{ $emprunt->date_prevue_retour->format('d/m/Y') }}
                            ({{ $emprunt->statut === 'en_cours' ? 'En cours' : 'Retourné' }})
                        </li>
                    @empty
                        <li class="py-2 text-gray-500">Aucun emprunt pour ce matériel.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('materiels.index') }}" class="text-indigo-600 hover:underline text-sm">← Retour à la liste</a>
        </div>
    </div>
</x-app-layout>