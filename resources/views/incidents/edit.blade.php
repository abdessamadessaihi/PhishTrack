<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ✏️ Modifier l'incident
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">

            <form method="POST" action="{{ route('incidents.update', $incident) }}">
                @csrf
                @method('PATCH')

                {{-- Titre --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Titre *</label>
                    <input type="text" name="titre" value="{{ old('titre', $incident->titre) }}"
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('titre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Type --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Type *</label>
                    <select name="type" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach(['Phishing', 'Spam', 'Fraude', 'Malware', 'Autre'] as $type)
                            <option value="{{ $type }}" {{ old('type', $incident->type) == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catégorie --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Catégorie *</label>
                    <select name="categorie_id" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ old('categorie_id', $incident->categorie_id) == $categorie->id ? 'selected' : '' }}>
                                {{ $categorie->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Priorité --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Priorité *</label>
                    <select name="priorite" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach(['faible' => '🟢 Faible', 'moyenne' => '🟡 Moyenne', 'haute' => '🔴 Haute'] as $val => $label)
                            <option value="{{ $val }}" {{ old('priorite', $incident->priorite) == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('priorite')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Statut --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Statut *</label>
                    <select name="statut" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        @foreach(['nouveau' => 'Nouveau', 'en_cours' => 'En cours', 'resolu' => 'Résolu'] as $val => $label)
                            <option value="{{ $val }}" {{ old('statut', $incident->statut) == $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('statut')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- URL Suspecte --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">URL Suspecte (optionnel)</label>
                    <input type="text" name="url_suspecte" value="{{ old('url_suspecte', $incident->url_suspecte) }}"
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('url_suspecte')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-1">Description *</label>
                    <textarea name="description" rows="4"
                              class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('description', $incident->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Boutons --}}
                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        💾 Sauvegarder
                    </button>
                    <a href="{{ route('incidents.index') }}"
                       class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>