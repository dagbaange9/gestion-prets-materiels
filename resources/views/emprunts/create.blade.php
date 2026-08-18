<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Nouvel emprunt</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                @if ($materiels->isEmpty())
                    <p class="text-gray-500">Aucun matériel disponible actuellement pour un emprunt.</p>
                @else
                    <form method="POST" action="{{ route('emprunts.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="materiel_id" value="Matériel" />
                            <select id="materiel_id" name="materiel_id" required
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                <option value="">-- Choisir --</option>
                                @foreach ($materiels as $materiel)
                                    <option value="{{ $materiel->id }}" @selected(old('materiel_id') === $materiel->id)>
                                        {{ $materiel->nom }} ({{ $materiel->quantite_disponible }} disponible(s))
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('materiel_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="date_prevue_retour" value="Date prévue de retour" />
                            <x-text-input id="date_prevue_retour" name="date_prevue_retour" type="date" class="mt-1 block w-full"
                                           value="{{ old('date_prevue_retour') }}" required />
                            <x-input-error :messages="$errors->get('date_prevue_retour')" class="mt-2" />
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                                Emprunter
                            </button>
                            <a href="{{ route('emprunts.index') }}" class="px-4 py-2 text-gray-600 text-sm">Annuler</a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>