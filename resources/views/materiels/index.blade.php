<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">Gestion des matériels</h2>
            <a href="{{ route('materiels.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                + Nouveau matériel
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                {{-- Filtres --}}
                <form method="GET" action="{{ route('materiels.index') }}" class="flex flex-wrap gap-3 mb-6">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Rechercher (nom, n° série)..."
                           class="border-gray-300 rounded-md text-sm dark:bg-gray-900 dark:border-gray-700">

                    <select name="category_id" class="border-gray-300 rounded-md text-sm dark:bg-gray-900 dark:border-gray-700">
                        <option value="">Toutes les catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') === $category->id)>
                                {{ $category->nom }}
                            </option>
                        @endforeach
                    </select>

                    <select name="etat" class="border-gray-300 rounded-md text-sm dark:bg-gray-900 dark:border-gray-700">
                        <option value="">Tous les états</option>
                        <option value="disponible" @selected(request('etat') === 'disponible')>Disponible</option>
                        <option value="maintenance" @selected(request('etat') === 'maintenance')>En maintenance</option>
                        <option value="hors_service" @selected(request('etat') === 'hors_service')>Hors service</option>
                    </select>

                    <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-md text-sm hover:bg-gray-800">
                        Filtrer
                    </button>
                    <a href="{{ route('materiels.index') }}" class="px-4 py-2 text-gray-600 text-sm">Réinitialiser</a>
                </form>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="text-left text-sm font-semibold text-gray-600 dark:text-gray-300">
                            <th class="py-2">Nom</th>
                            <th class="py-2">Catégorie</th>
                            <th class="py-2">N° série</th>
                            <th class="py-2">Quantité</th>
                            <th class="py-2">État</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($materiels as $materiel)
                            <tr class="text-sm text-gray-700 dark:text-gray-200">
                                <td class="py-3">{{ $materiel->nom }}</td>
                                <td class="py-3">{{ $materiel->category->nom }}</td>
                                <td class="py-3">{{ $materiel->numero_serie }}</td>
                                <td class="py-3">{{ $materiel->quantite_disponible }}</td>
                                <td class="py-3">
                                    @php
                                        $etatLabels = ['disponible' => 'Disponible', 'maintenance' => 'En maintenance', 'hors_service' => 'Hors service'];
                                        $etatColors = ['disponible' => 'bg-green-100 text-green-800', 'maintenance' => 'bg-yellow-100 text-yellow-800', 'hors_service' => 'bg-red-100 text-red-800'];
                                    @endphp
                                    <span class="px-2 py-1 rounded-full text-xs {{ $etatColors[$materiel->etat] }}">
                                        {{ $etatLabels[$materiel->etat] }}
                                    </span>
                                </td>
                                <td class="py-3 space-x-2">
                                    <a href="{{ route('materiels.show', $materiel) }}" class="text-blue-600 hover:underline">Voir</a>
                                    <a href="{{ route('materiels.edit', $materiel) }}" class="text-indigo-600 hover:underline">Modifier</a>
                                    <form action="{{ route('materiels.destroy', $materiel) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Confirmer la suppression ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-500">Aucun matériel trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $materiels->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>