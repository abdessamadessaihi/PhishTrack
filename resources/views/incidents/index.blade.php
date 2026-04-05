<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight cyber-title">
            🛡️ PhishTrack — Mes Incidents
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Message succès --}}
        @if(session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg text-sm font-medium"
                 style="background:#052e16; color:#00ff88; border:1px solid #00ff8833;">
                ✅ {{ session('success') }}
            </div>
        @endif

        {{-- Barre recherche + filtres --}}
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <form method="GET" action="{{ route('incidents.index') }}">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3">

                    {{-- Recherche --}}
                    <div class="md:col-span-2">
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="🔍 Rechercher un incident..."
                               class="w-full px-4 py-2 rounded-lg text-sm">
                    </div>

                    {{-- Filtre Type --}}
                    <select name="type" class="px-3 py-2 rounded-lg text-sm">
                        <option value="">🎯 Tous les types</option>
                        @foreach(['Phishing','Spam','Fraude','Malware','Autre'] as $type)
                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>

                    {{-- Filtre Statut --}}
                    <select name="statut" class="px-3 py-2 rounded-lg text-sm">
                        <option value="">📌 Tous les statuts</option>
                        <option value="nouveau"  {{ request('statut') == 'nouveau'  ? 'selected' : '' }}>Nouveau</option>
                        <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="resolu"   {{ request('statut') == 'resolu'   ? 'selected' : '' }}>Résolu</option>
                    </select>

                    {{-- Filtre Priorité --}}
                    <select name="priorite" class="px-3 py-2 rounded-lg text-sm">
                        <option value="">⚡ Toutes priorités</option>
                        <option value="haute"   {{ request('priorite') == 'haute'   ? 'selected' : '' }}>🔴 Haute</option>
                        <option value="moyenne" {{ request('priorite') == 'moyenne' ? 'selected' : '' }}>🟡 Moyenne</option>
                        <option value="faible"  {{ request('priorite') == 'faible'  ? 'selected' : '' }}>🟢 Faible</option>
                    </select>

                </div>

                <div class="flex gap-2 mt-3">
                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                        🔍 Filtrer
                    </button>
                    <a href="{{ route('incidents.index') }}"
                       class="px-4 py-2 rounded-lg text-sm"
                       style="background:#1f2937; color:#9ca3af;">
                        ✖ Réinitialiser
                    </a>
                    <a href="{{ route('incidents.pdf') }}"
                        class="px-4 py-2 rounded-lg text-sm"
                        style="background:#1e3a5f; color:#60a5fa; border:1px solid #60a5fa33;">
                            📄 Exporter PDF
                    </a>
                    <a href="{{ route('incidents.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm ml-auto">
                        + Signaler un incident
                    </a>
                </div>
            </form>
        </div>

        {{-- Compteur résultats --}}
        <div class="mb-3 text-sm" style="color:#6b7280;">
            {{ $incidents->count() }} incident(s) trouvé(s)
        </div>

        {{-- Tableau --}}
        <div class="bg-white shadow rounded-xl overflow-hidden">
            <table class="min-w-full divide-y divide-gray-800">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Priorité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse($incidents as $incident)
                    <tr style="transition: background 0.2s;"
                        onmouseover="this.style.background='#1f2937'"
                        onmouseout="this.style.background='transparent'">

                        <td class="px-6 py-4 font-medium">{{ $incident->titre }}</td>
                        <td class="px-6 py-4" style="color:#9ca3af;">{{ $incident->type }}</td>

                        <td class="px-6 py-4">
                            @if($incident->priorite == 'haute')
                                <span class="px-2 py-1 rounded-full text-xs" style="background:#3d0000;color:#ef4444;">🔴 Haute</span>
                            @elseif($incident->priorite == 'moyenne')
                                <span class="px-2 py-1 rounded-full text-xs" style="background:#3d2600;color:#f59e0b;">🟡 Moyenne</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs" style="background:#052e16;color:#00ff88;">🟢 Faible</span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            @if($incident->statut == 'nouveau')
                                <span class="px-2 py-1 rounded-full text-xs" style="background:#1e3a5f;color:#60a5fa;">Nouveau</span>
                            @elseif($incident->statut == 'en_cours')
                                <span class="px-2 py-1 rounded-full text-xs" style="background:#3d2600;color:#f59e0b;">En cours</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs" style="background:#052e16;color:#00ff88;">Résolu</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('incidents.show', $incident) }}"
                                class="px-3 py-1 rounded text-sm"
                                style="background:#052e16; color:#00ff88;">
                                    👁️ Voir
                                </a>
                                <a href="{{ route('incidents.edit', $incident) }}"
                                class="px-3 py-1 rounded text-sm"
                                style="background:#3d2600; color:#f59e0b;">
                                    ✏️ Modifier
                                </a>
                                <form action="{{ route('incidents.destroy', $incident) }}"
                                    method="POST"
                                    onsubmit="return confirm('Supprimer cet incident ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 rounded text-sm"
                                            style="background:#3d0000; color:#ef4444;">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center" style="color:#6b7280;">
                            Aucun incident trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
