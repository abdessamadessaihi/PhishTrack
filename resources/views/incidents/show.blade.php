<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl leading-tight cyber-title">
                🔍 Détail de l'incident
            </h2>
            <a href="{{ route('incidents.index') }}"
               style="background:#1f2937; color:#9ca3af;
                      padding:6px 14px; border-radius:8px; font-size:0.85rem;">
                ← Retour
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">

        {{-- Card principale --}}
        <div class="bg-white rounded-xl shadow p-6 mb-6">

            {{-- Titre + badges --}}
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-2xl font-bold mb-2" style="color:#e2e8f0;">
                        {{ $incident->titre }}
                    </h1>
                    <div class="flex gap-2 flex-wrap">

                        {{-- Badge Type --}}
                        <span class="px-3 py-1 rounded-full text-xs font-bold"
                              style="background:#1f2937; color:#00ff88; border:1px solid #00ff8833;">
                            🎯 {{ $incident->type }}
                        </span>

                        {{-- Badge Priorité --}}
                        @if($incident->priorite == 'haute')
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                  style="background:#3d0000; color:#ef4444;">🔴 Haute priorité</span>
                        @elseif($incident->priorite == 'moyenne')
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                  style="background:#3d2600; color:#f59e0b;">🟡 Priorité moyenne</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                  style="background:#052e16; color:#00ff88;">🟢 Faible priorité</span>
                        @endif

                        {{-- Badge Statut --}}
                        @if($incident->statut == 'nouveau')
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                  style="background:#1e3a5f; color:#60a5fa;">🆕 Nouveau</span>
                        @elseif($incident->statut == 'en_cours')
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                  style="background:#3d2600; color:#f59e0b;">⏳ En cours</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                  style="background:#052e16; color:#00ff88;">✅ Résolu</span>
                        @endif

                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex gap-2">
                    <a href="{{ route('incidents.edit', $incident) }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium"
                       style="background:#3d2600; color:#f59e0b;">
                        ✏️ Modifier
                    </a>
                    <form action="{{ route('incidents.destroy', $incident) }}"
                          method="POST"
                          onsubmit="return confirm('Supprimer cet incident ?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-4 py-2 rounded-lg text-sm font-medium"
                                style="background:#3d0000; color:#ef4444;">
                            🗑️ Supprimer
                        </button>
                    </form>
                </div>
            </div>

            {{-- Infos principales --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                <div class="rounded-lg p-4" style="background:#0a0e1a; border:1px solid #1f2937;">
                    <div class="text-xs uppercase mb-1" style="color:#6b7280;">📁 Catégorie</div>
                    <div class="font-medium" style="color:#e2e8f0;">
                        {{ $incident->categorie->nom ?? '—' }}
                    </div>
                </div>

                <div class="rounded-lg p-4" style="background:#0a0e1a; border:1px solid #1f2937;">
                    <div class="text-xs uppercase mb-1" style="color:#6b7280;">📅 Date de signalement</div>
                    <div class="font-medium" style="color:#e2e8f0;">
                        {{ $incident->created_at->format('d/m/Y à H:i') }}
                    </div>
                </div>

                <div class="rounded-lg p-4" style="background:#0a0e1a; border:1px solid #1f2937;">
                    <div class="text-xs uppercase mb-1" style="color:#6b7280;">🔄 Dernière mise à jour</div>
                    <div class="font-medium" style="color:#e2e8f0;">
                        {{ $incident->updated_at->format('d/m/Y à H:i') }}
                    </div>
                </div>

            </div>

            {{-- URL Suspecte --}}
            @if($incident->url_suspecte)
            <div class="rounded-lg p-4 mb-6"
                 style="background:#3d0000; border:1px solid #ef444433;">
                <div class="text-xs uppercase mb-1" style="color:#6b7280;">🔗 URL Suspecte</div>
                <div class="font-mono text-sm" style="color:#ef4444;">
                    ⚠️ {{ $incident->url_suspecte }}
                </div>
            </div>
            @endif

            {{-- Description --}}
            <div class="rounded-lg p-4"
                 style="background:#0a0e1a; border:1px solid #1f2937;">
                <div class="text-xs uppercase mb-3" style="color:#6b7280;">📝 Description</div>
                <div class="leading-relaxed" style="color:#cbd5e1;">
                    {{ $incident->description }}
                </div>
            </div>

        </div>

        {{-- Timeline statut --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-sm font-semibold uppercase mb-4" style="color:#00ff88;">
                📊 Progression du statut
            </h3>
            <div class="flex items-center gap-0">

                {{-- Nouveau --}}
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm"
                         style="background:{{ in_array($incident->statut, ['nouveau','en_cours','resolu']) ? '#1e3a5f' : '#1f2937' }};
                                color:{{ in_array($incident->statut, ['nouveau','en_cours','resolu']) ? '#60a5fa' : '#4b5563' }};
                                border:2px solid {{ in_array($incident->statut, ['nouveau','en_cours','resolu']) ? '#60a5fa' : '#374151' }};">
                        1
                    </div>
                    <div class="text-xs mt-1" style="color:#6b7280;">Nouveau</div>
                </div>

                {{-- Ligne --}}
                <div class="flex-1 h-1 mx-2"
                     style="background:{{ in_array($incident->statut, ['en_cours','resolu']) ? '#f59e0b' : '#1f2937' }};"></div>

                {{-- En cours --}}
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm"
                         style="background:{{ in_array($incident->statut, ['en_cours','resolu']) ? '#3d2600' : '#1f2937' }};
                                color:{{ in_array($incident->statut, ['en_cours','resolu']) ? '#f59e0b' : '#4b5563' }};
                                border:2px solid {{ in_array($incident->statut, ['en_cours','resolu']) ? '#f59e0b' : '#374151' }};">
                        2
                    </div>
                    <div class="text-xs mt-1" style="color:#6b7280;">En cours</div>
                </div>

                {{-- Ligne --}}
                <div class="flex-1 h-1 mx-2"
                     style="background:{{ $incident->statut == 'resolu' ? '#00ff88' : '#1f2937' }};"></div>

                {{-- Résolu --}}
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm"
                         style="background:{{ $incident->statut == 'resolu' ? '#052e16' : '#1f2937' }};
                                color:{{ $incident->statut == 'resolu' ? '#00ff88' : '#4b5563' }};
                                border:2px solid {{ $incident->statut == 'resolu' ? '#00ff88' : '#374151' }};">
                        3
                    </div>
                    <div class="text-xs mt-1" style="color:#6b7280;">Résolu</div>
                </div>

            </div>
        </div>

    </div>
</x-app-layout>