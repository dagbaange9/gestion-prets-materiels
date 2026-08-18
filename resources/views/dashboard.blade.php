<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Cartes statistiques principales --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Utilisateurs</p>
                    <p class="text-3xl font-bold text-gray-800 dark:text-gray-100">{{ $stats['users_count'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Catégories</p>
                    <p class="text-3xl font-bold text-gray-800 dark:text-gray-100">{{ $stats['categories_count'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Matériels</p>
                    <p class="text-3xl font-bold text-gray-800 dark:text-gray-100">{{ $stats['materiels_count'] }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-5">
                    <p class="text-sm text-gray-500">Emprunts en cours</p>
                    <p class="text-3xl font-bold text-gray-800 dark:text-gray-100">{{ $stats['emprunts_en_cours'] }}</p>
                </div>
            </div>

            {{-- État du parc matériel --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">État du parc matériel</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-md">
                        <p class="text-sm text-green-700 dark:text-green-400">Disponibles</p>
                        <p class="text-2xl font-bold text-green-800 dark:text-green-300">{{ $stats['materiels_disponibles'] }}</p>
                    </div>
                    <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-md">
                        <p class="text-sm text-yellow-700 dark:text-yellow-400">En maintenance</p>
                        <p class="text-2xl font-bold text-yellow-800 dark:text-yellow-300">{{ $stats['materiels_maintenance'] }}</p>
                    </div>
                    <div class="p-4 bg-red-50 dark:bg-red-900/20 rounded-md">
                        <p class="text-sm text-red-700 dark:text-red-400">Hors service</p>
                        <p class="text-2xl font-bold text-red-800 dark:text-red-300">{{ $stats['materiels_hors_service'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Emprunts --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">Emprunts</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-md">
                        <p class="text-sm text-blue-700 dark:text-blue-400">En cours</p>
                        <p class="text-2xl font-bold text-blue-800 dark:text-blue-300">{{ $stats['emprunts_en_cours'] }}</p>
                    </div>
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/40 rounded-md">
                        <p class="text-sm text-gray-700 dark:text-gray-400">Retournés</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-300">{{ $stats['emprunts_retournes'] }}</p>
                    </div>
                </div>
            </div>

            {{-- Derniers emprunts --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-4">Derniers emprunts</h3>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse ($derniersEmprunts as $emprunt)
                        <li class="py-2 flex justify-between">
                            <span>{{ $emprunt->user->name }} — {{ $emprunt->materiel->nom }}</span>
                            <span class="text-gray-500">{{ $emprunt->date_emprunt->format('d/m/Y') }}</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500">Aucun emprunt récent.</li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>