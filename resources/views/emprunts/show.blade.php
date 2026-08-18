<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Détail de l'emprunt</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Employé :</strong> {{ $emprunt->user->name }}</p>
                <p><strong>Matériel :</strong> {{ $emprunt->materiel->nom }}</p>
                <p><strong>Date d'emprunt :</strong> {{ $emprunt->date_emprunt->format('d/m/Y') }}</p>
                <p><strong>Date prévue de retour :</strong> {{ $emprunt->date_prevue_retour->format('d/m/Y') }}</p>
                <p><strong>Date effective de retour :</strong> {{ $emprunt->date_effective_retour?->format('d/m/Y') ?? '—' }}</p>
                <p><strong>Statut :</strong> {{ $emprunt->statut === 'en_cours' ? 'En cours' : 'Retourné' }}</p>
            </div>

            @if ($emprunt->statut === 'en_cours')
                <form action="{{ route('emprunts.retour', $emprunt) }}" method="POST"
                      onsubmit="return confirm('Confirmer le retour du matériel ?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">
                        Marquer comme retourné
                    </button>
                </form>
            @endif

            <a href="{{ route('emprunts.index') }}" class="text-indigo-600 hover:underline text-sm">← Retour à la liste</a>
        </div>
    </div>
</x-app-layout>