<div class="mb-4">
    <x-input-label for="nom" value="Nom" />
    <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full"
                   value="{{ old('nom', $category->nom ?? '') }}" required autofocus />
    <x-input-error :messages="$errors->get('nom')" class="mt-2" />
</div>

<div class="mb-4">
    <x-input-label for="description" value="Description" />
    <textarea id="description" name="description" rows="4"
              class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description', $category->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>