<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🛡️ PhishTrack — Mes Incidents
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Bouton Ajouter --}}
        <div class="mb-4">
            <a href="{{ route('incidents.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Signaler un incident
            </a>
        </div>

        {{-- Tableau des incidents --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priorité</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($incidents as $incident)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $incident->titre }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $incident->type }}</td>
                        <td class="px-6 py-4">
                            @if($incident->priorite == 'haute')
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">🔴 Haute</span>
                            @elseif($incident->priorite == 'moyenne')
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">🟡 Moyenne</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">🟢 Faible</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($incident->statut == 'nouveau')
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Nouveau</span>
                            @elseif($incident->statut == 'en_cours')
                                <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded-full text-xs">En cours</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Résolu</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">{{ $incident->created_at->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 flex gap-2">
                            <a href="{{ route('incidents.edit', $incident) }}"
                               class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600">
                                ✏️ Modifier
                            </a>
                            <form action="{{ route('incidents.destroy', $incident) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cet incident ?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            Aucun incident signalé pour l'instant.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>