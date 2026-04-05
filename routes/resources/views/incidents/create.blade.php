<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            ➕ Signaler un incident
        </h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">

            <form method="POST" action="{{ route('incidents.store') }}">
                @csrf

                {{-- Titre --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Titre *</label>
                    <input type="text" name="titre" value="{{ old('titre') }}"
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                           placeholder="Ex: Email suspect reçu de PayPal">
                    @error('titre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Type --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Type *</label>
                    <select name="type" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">-- Choisir un type --</option>
                        <option value="Phishing" {{ old('type') == 'Phishing' ? 'selected' : '' }}>🎣 Phishing</option>
                        <option value="Spam" {{ old('type') == 'Spam' ? 'selected' : '' }}>📧 Spam</option>
                        <option value="Fraude" {{ old('type') == 'Fraude' ? 'selected' : '' }}>💰 Fraude</option>
                        <option value="Malware" {{ old('type') == 'Malware' ? 'selected' : '' }}>🦠 Malware</option>
                        <option value="Autre" {{ old('type') == 'Autre' ? 'selected' : '' }}>❓ Autre</option>
                    </select>
                    @error('type')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Catégorie --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">Catégorie *</label>
                    <select name="categorie_id" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">-- Choisir une catégorie --</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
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
                        <option value="">-- Choisir une priorité --</option>
                        <option value="faible" {{ old('priorite') == 'faible' ? 'selected' : '' }}>🟢 Faible</option>
                        <option value="moyenne" {{ old('priorite') == 'moyenne' ? 'selected' : '' }}>🟡 Moyenne</option>
                        <option value="haute" {{ old('priorite') == 'haute' ? 'selected' : '' }}>🔴 Haute</option>
                    </select>
                    @error('priorite')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- URL Suspecte --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-1">URL Suspecte (optionnel)</label>
                    <input type="text" name="url_suspecte" value="{{ old('url_suspecte') }}"
                           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                           placeholder="https://site-suspect.com">
                    @error('url_suspecte')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-1">Description *</label>
                    <textarea name="description" rows="4"
                              class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                              placeholder="Décris l'incident en détail...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Boutons --}}
                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        ✅ Signaler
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