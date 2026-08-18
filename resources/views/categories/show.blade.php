<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">{{ $category->nom }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700 dark:text-gray-300">{{ $category->description ?: 'Aucune description.' }}</p>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Matériels ({{ $category->materiels->count() }})</h3>
                <ul class="divide-y divide-gray-100">
                    @forelse ($category->materiels as $materiel)
                        <li class="py-2 text-sm">{{ $materiel->nom }} — {{ $materiel->numero_serie }}</li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">Aucun matériel dans cette catégorie.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('categories.index') }}" class="text-indigo-600 hover:underline text-sm">← Retour à la liste</a>
        </div>
    </div>
</x-app-layout>