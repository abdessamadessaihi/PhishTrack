<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight cyber-title">
            🛡️ PhishTrack — Dashboard
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="stat-card p-6 text-center rounded-xl">
                <div class="text-4xl font-bold" style="color:#00ff88;">{{ $total }}</div>
                <div class="mt-1" style="color:#6b7280;">Total Incidents</div>
            </div>
            <div class="stat-card p-6 text-center rounded-xl">
                <div class="text-4xl font-bold" style="color:#60a5fa;">{{ $nouveaux }}</div>
                <div class="mt-1" style="color:#6b7280;">🆕 Nouveaux</div>
            </div>
            <div class="stat-card p-6 text-center rounded-xl">
                <div class="text-4xl font-bold" style="color:#f59e0b;">{{ $en_cours }}</div>
                <div class="mt-1" style="color:#6b7280;">⏳ En cours</div>
            </div>
            <div class="stat-card p-6 text-center rounded-xl">
                <div class="text-4xl font-bold" style="color:#00ff88;">{{ $resolus }}</div>
                <div class="mt-1" style="color:#6b7280;">✅ Résolus</div>
            </div>
        </div>

        {{-- Graphiques --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

            {{-- Graphique par type (Donut) --}}
            <div class="bg-white rounded-xl p-6 shadow">
                <h3 class="text-lg font-semibold mb-4" style="color:#00ff88;">
                    🎯 Incidents par type
                </h3>
                <canvas id="chartType" height="250"></canvas>
            </div>

            {{-- Graphique par mois (Barres) --}}
            <div class="bg-white rounded-xl p-6 shadow">
                <h3 class="text-lg font-semibold mb-4" style="color:#00ff88;">
                    📅 Incidents par mois
                </h3>
                <canvas id="chartMois" height="250"></canvas>
            </div>

        </div>

        {{-- Derniers incidents --}}
        <div class="bg-white shadow rounded-xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" style="color:#00ff88;">
                    📋 Derniers incidents
                </h3>
                <a href="{{ route('incidents.create') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    + Signaler un incident
                </a>
            </div>

            @if($derniers->isEmpty())
                <p class="text-center py-8" style="color:#6b7280;">
                    Aucun incident signalé pour l'instant.
                </p>
            @else
                <table class="min-w-full divide-y divide-gray-800">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Titre</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Priorité</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Statut</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($derniers as $incident)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $incident->titre }}</td>
                            <td class="px-4 py-3">{{ $incident->type }}</td>
                            <td class="px-4 py-3">
                                @if($incident->priorite == 'haute')
                                    <span class="px-2 py-1 rounded-full text-xs" style="background:#3d0000;color:#ef4444;">🔴 Haute</span>
                                @elseif($incident->priorite == 'moyenne')
                                    <span class="px-2 py-1 rounded-full text-xs" style="background:#3d2600;color:#f59e0b;">🟡 Moyenne</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs" style="background:#052e16;color:#00ff88;">🟢 Faible</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($incident->statut == 'nouveau')
                                    <span class="px-2 py-1 rounded-full text-xs" style="background:#1e3a5f;color:#60a5fa;">Nouveau</span>
                                @elseif($incident->statut == 'en_cours')
                                    <span class="px-2 py-1 rounded-full text-xs" style="background:#3d2600;color:#f59e0b;">En cours</span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs" style="background:#052e16;color:#00ff88;">Résolu</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm" style="color:#6b7280;">
                                {{ $incident->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4 text-right">
                    <a href="{{ route('incidents.index') }}" style="color:#00ff88;" class="text-sm hover:underline">
                        Voir tous les incidents →
                    </a>
                </div>
            @endif
        </div>

    </div>

    {{-- Scripts Graphiques --}}
    <script>
        // Données depuis PHP
        const typeLabels = @json($parType->keys());
        const typeData   = @json($parType->values());

        const moisNoms = ['Jan','Fév','Mar','Avr','Mai','Jun','Jul','Aoû','Sep','Oct','Nov','Déc'];
        const moisLabels = @json($parMois->keys()->map(fn($m) => $m));
        const moisData   = @json($parMois->values());

        // Couleurs cyber
        const colors = [
            '#00ff88', '#60a5fa', '#f59e0b',
            '#ef4444', '#a855f7', '#06b6d4'
        ];

        // Graphique Donut - Par type
        new Chart(document.getElementById('chartType'), {
            type: 'doughnut',
            data: {
                labels: typeLabels,
                datasets: [{
                    data: typeData,
                    backgroundColor: colors,
                    borderColor: '#111827',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#e2e8f0', padding: 15 }
                    }
                }
            }
        });

        // Graphique Barres - Par mois
        new Chart(document.getElementById('chartMois'), {
            type: 'bar',
            data: {
                labels: moisLabels.map(m => moisNoms[m-1]),
                datasets: [{
                    label: 'Incidents',
                    data: moisData,
                    backgroundColor: '#00ff8866',
                    borderColor: '#00ff88',
                    borderWidth: 2,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        labels: { color: '#e2e8f0' }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#9ca3af' },
                        grid: { color: '#1f2937' }
                    },
                    y: {
                        ticks: { color: '#9ca3af' },
                        grid: { color: '#1f2937' },
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</x-app-layout>
