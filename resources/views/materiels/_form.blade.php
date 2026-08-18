<div class="mb-4">
    <x-input-label for="category_id" value="Catégorie" />
    <select id="category_id" name="category_id" required
            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
        <option value="">-- Choisir --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $materiel->category_id ?? '') === $category->id)>
                {{ $category->nom }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="nom" value="Nom" />
    <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full"
                   value="{{ old('nom', $materiel->nom ?? '') }}" required />
    <x-input-error :messages="$errors->get('nom')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="3"
              class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description', $materiel->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="numero_serie" value="Numéro de série" />
    <x-text-input id="numero_serie" name="numero_serie" type="text" class="mt-1 block w-full"
                   value="{{ old('numero_serie', $materiel->numero_serie ?? '') }}" required />
    <x-input-error :messages="$errors->get('numero_serie')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="quantite_disponible" value="Quantité disponible" />
    <x-text-input id="quantite_disponible" name="quantite_disponible" type="number" min="0" class="mt-1 block w-full"
                   value="{{ old('quantite_disponible', $materiel->quantite_disponible ?? 0) }}" required />
    <x-input-error :messages="$errors->get('quantite_disponible')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="etat" value="État" />
    <select id="etat" name="etat" required
            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
        @foreach (['disponible' => 'Disponible', 'maintenance' => 'En maintenance', 'hors_service' => 'Hors service'] as $value => $label)
            <option value="{{ $value }}" @selected(old('etat', $materiel->etat ?? 'disponible') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('etat')" class="mt-2" />
</div>