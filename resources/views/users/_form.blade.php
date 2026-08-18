<div class="mb-4">
    <x-input-label for="name" value="Nom" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                   value="{{ old('name', $user->name ?? '') }}" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="email" value="Email" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                   value="{{ old('email', $user->email ?? '') }}" required />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="password" :value="isset($user) ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe'" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" {{ isset($user) ? '' : 'required' }} />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="role" value="Rôle" />
    <select id="role" name="role" required
            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
        <option value="employe" @selected(old('role', $user->role ?? 'employe') === 'employe')>Employé</option>
        <option value="administrateur" @selected(old('role', $user->role ?? '') === 'administrateur')>Administrateur</option>
    </select>
    <x-input-error :messages="$errors->get('role')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="status" value="Statut" />
    <select id="status" name="status" required
            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
        <option value="active" @selected(old('status', $user->status ?? 'active') === 'active')>Actif</option>
        <option value="inactive" @selected(old('status', $user->status ?? '') === 'inactive')>Inactif</option>
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>