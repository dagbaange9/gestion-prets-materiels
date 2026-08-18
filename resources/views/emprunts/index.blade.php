<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
                {{ auth()->user()->isAdmin() ? 'Tous les emprunts' : 'Mes emprunts' }}
            </h2>
            <a href="{{ route('emprunts.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                + Nouvel emprunt
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">{{ session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="GET" class="mb-6">
                    <select name="statut" onchange="this.form.submit()"
                            class="border-gray-300 rounded-md text-sm dark:bg-gray-900 dark:border-gray-700">
                        <option value="">Tous les statuts</option>
                        <option value="en_cours" @selected(request('statut') === 'en_cours')>En cours</option>
                        <option value="retourne" @selected(request('statut') === 'retourne')>Retourné</option>
                    </select>
                </form>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="text-left text-sm font-semibold text-gray-600 dark:text-gray-300">
                            @if (auth()->user()->isAdmin())
                                <th class="py-2">Employé</th>
                            @endif
                            <th class="py-2">Matériel</th>
                            <th class="py-2">Date emprunt</th>
                            <th class="py-2">Retour prévu</th>
                            <th class="py-2">Statut</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($emprunts as $emprunt)
                            <tr class="text-sm text-gray-700 dark:text-gray-200">
                                @if (auth()->user()->isAdmin())
                                    <td class="py-3">{{ $emprunt->user->name }}</td>
                                @endif
                                <td class="py-3">{{ $emprunt->materiel->nom }}</td>
                                <td class="py-3">{{ $emprunt->date_emprunt->format('d/m/Y') }}</td>
                                <td class="py-3">{{ $emprunt->date_prevue_retour->format('d/m/Y') }}</td>
                                <td class="py-3">
                                    @if ($emprunt->statut === 'en_cours')
                                        <span class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">En cours</span>
                                    @else
                                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">Retourné</span>
                                    @endif
                                </td>
                                <td class="py-3 space-x-2">
                                    <a href="{{ route('emprunts.show', $emprunt) }}" class="text-blue-600 hover:underline">Voir</a>
                                    @if ($emprunt->statut === 'en_cours')
                                        <form action="{{ route('emprunts.retour', $emprunt) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Confirmer le retour du matériel ?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-600 hover:underline">Marquer retourné</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-500">Aucun emprunt.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $emprunts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>