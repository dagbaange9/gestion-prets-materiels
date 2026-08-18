<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">{{ $user->name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 space-y-2 text-sm">
                <p><strong>Email :</strong> {{ $user->email }}</p>
                <p><strong>Rôle :</strong> {{ $user->role === 'administrateur' ? 'Administrateur' : 'Employé' }}</p>
                <p><strong>Statut :</strong> {{ $user->status === 'active' ? 'Actif' : 'Inactif' }}</p>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-3">Emprunts ({{ $user->emprunts->count() }})</h3>
                <ul class="divide-y divide-gray-100 text-sm">
                    @forelse ($user->emprunts as $emprunt)
                        <li class="py-2">
                            {{ $emprunt->materiel->nom }} — {{ $emprunt->statut === 'en_cours' ? 'En cours' : 'Retourné' }}
                        </li>
                    @empty
                        <li class="py-2 text-gray-500">Aucun emprunt.</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('users.index') }}" class="text-indigo-600 hover:underline text-sm">← Retour à la liste</a>
        </div>
    </div>
</x-app-layout>