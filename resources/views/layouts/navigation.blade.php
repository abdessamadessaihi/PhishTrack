<nav class="border-b border-gray-800" style="background-color:#111827;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <span style="color:#00ff88; font-size:1.5rem;">🛡️</span>
                    <span style="color:#00ff88; font-weight:800; font-size:1.2rem;
                                 text-shadow: 0 0 10px #00ff8855;">
                        PhishTrack
                    </span>
                </a>

                <!-- Links -->
                <div class="hidden sm:flex sm:items-center sm:ml-8 gap-6">
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-medium transition-colors duration-200
                       {{ request()->routeIs('dashboard') ? 'text-green-400' : 'text-gray-400 hover:text-green-400' }}">
                        📊 Dashboard
                    </a>
                    <a href="{{ route('incidents.index') }}"
                       class="text-sm font-medium transition-colors duration-200
                       {{ request()->routeIs('incidents.*') ? 'text-green-400' : 'text-gray-400 hover:text-green-400' }}">
                        🛡️ Incidents
                    </a>
                    <a href="{{ route('incidents.create') }}"
                       class="text-sm font-medium transition-colors duration-200
                       {{ request()->routeIs('incidents.create') ? 'text-green-400' : 'text-gray-400 hover:text-green-400' }}">
                        ➕ Signaler
                    </a>
                </div>
            </div>

            <!-- User menu -->
            <div class="flex items-center gap-4">
                <span class="text-gray-400 text-sm">
                    👤 {{ Auth::user()->name }}
                </span>
                {{-- Cloche Notifications --}}
<div class="relative mr-3" x-data="{ open: false }">

    <button @click="open = !open"
            style="position:relative; background:#1f2937; border:none;
                   padding:8px 12px; border-radius:8px; cursor:pointer;
                   color:#e2e8f0; font-size:1rem;">
        🔔
        @if($notifCount > 0)
            <span style="position:absolute; top:-5px; right:-5px;
                         background:#ef4444; color:white; border-radius:50%;
                         width:18px; height:18px; font-size:0.65rem;
                         display:flex; align-items:center; justify-content:center;
                         font-weight:bold;">
                {{ $notifCount }}
            </span>
        @endif
    </button>

    <div x-show="open"
         @click.away="open = false"
         style="position:absolute; right:0; top:45px; width:350px;
                background:#111827; border:1px solid #1f2937;
                border-radius:12px; box-shadow:0 10px 40px rgba(0,0,0,0.5);
                z-index:1000; overflow:hidden;">

        <div style="padding:12px 16px; border-bottom:1px solid #1f2937;
                    display:flex; justify-content:space-between; align-items:center;">
            <span style="color:#e2e8f0; font-weight:600; font-size:0.9rem;">
                🔔 Notifications
                @if($notifCount > 0)
                    <span style="background:#ef444422; color:#ef4444;
                                 padding:2px 8px; border-radius:10px;
                                 font-size:0.75rem; margin-left:5px;">
                        {{ $notifCount }} nouvelles
                    </span>
                @endif
            </span>
            @if($notifCount > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit"
                            style="background:none; border:none; color:#00ff88;
                                   font-size:0.75rem; cursor:pointer;">
                        Tout lire ✓
                    </button>
                </form>
            @endif
        </div>

        <div style="max-height:350px; overflow-y:auto;">
            @forelse($notifications as $notif)
                <div style="padding:12px 16px; border-bottom:1px solid #1f2937;
                            display:flex; gap:10px; align-items:flex-start;
                            background:{{ !$notif->lu ? '#1f293766' : 'transparent' }};">
                    <span style="font-size:1.2rem; flex-shrink:0;">{{ $notif->icon }}</span>
                    <div style="flex:1; min-width:0;">
                        <div style="color:#e2e8f0; font-size:0.8rem; font-weight:600;">
                            {{ $notif->titre }}
                        </div>
                        <div style="color:#9ca3af; font-size:0.75rem; margin-top:2px;">
                            {{ $notif->message }}
                        </div>
                        <div style="color:#4b5563; font-size:0.7rem; margin-top:4px;">
                            {{ $notif->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:4px; flex-shrink:0;">
                        @if(!$notif->lu)
                            <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                @csrf
                                <button type="submit"
                                        style="background:none; border:none; color:#00ff88;
                                               font-size:0.7rem; cursor:pointer;">
                                    ✓ Lu
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    style="background:none; border:none; color:#ef4444;
                                           font-size:0.7rem; cursor:pointer;">
                                🗑️
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="padding:30px; text-align:center; color:#4b5563;">
                    <div style="font-size:2rem; margin-bottom:8px;">🔕</div>
                    <div style="font-size:0.85rem;">Aucune notification</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
                {{-- Switcher Thème --}}
                
<div class="flex items-center gap-1 mr-3"
     style="background:#1f2937; border-radius:10px; padding:4px; border:1px solid #374151;">

    {{-- Cyber Vert --}}
    <form method="POST" action="{{ route('theme.change') }}">
        @csrf
        <input type="hidden" name="theme" value="cyber">
        <button type="submit" title="Thème Cyber"
                style="display:flex; align-items:center; gap:4px;
                       padding:5px 10px; border-radius:7px; border:none;
                       cursor:pointer; font-size:0.75rem; font-weight:600;
                       background: {{ session('theme','cyber') == 'cyber' ? '#00ff8822' : 'transparent' }};
                       color: {{ session('theme','cyber') == 'cyber' ? '#00ff88' : '#6b7280' }};
                       border: 1px solid {{ session('theme','cyber') == 'cyber' ? '#00ff8844' : 'transparent' }};">
            🌿 Cyber
        </button>
    </form>

    {{-- Light Clair --}}
    <form method="POST" action="{{ route('theme.change') }}">
        @csrf
        <input type="hidden" name="theme" value="theme-light">
        <button type="submit" title="Thème Clair"
                style="display:flex; align-items:center; gap:4px;
                       padding:5px 10px; border-radius:7px; border:none;
                       cursor:pointer; font-size:0.75rem; font-weight:600;
                       background: {{ session('theme','cyber') == 'theme-light' ? '#0f766e22' : 'transparent' }};
                       color: {{ session('theme','cyber') == 'theme-light' ? '#0f766e' : '#6b7280' }};
                       border: 1px solid {{ session('theme','cyber') == 'theme-light' ? '#0f766e44' : 'transparent' }};">
            ☀️ Clair
        </button>
    </form>

    {{-- Blue Pro --}}
    <form method="POST" action="{{ route('theme.change') }}">
        @csrf
        <input type="hidden" name="theme" value="theme-blue">
        <button type="submit" title="Thème Bleu"
                style="display:flex; align-items:center; gap:4px;
                       padding:5px 10px; border-radius:7px; border:none;
                       cursor:pointer; font-size:0.75rem; font-weight:600;
                       background: {{ session('theme','cyber') == 'theme-blue' ? '#3b82f622' : 'transparent' }};
                       color: {{ session('theme','cyber') == 'theme-blue' ? '#60a5fa' : '#6b7280' }};
                       border: 1px solid {{ session('theme','cyber') == 'theme-blue' ? '#3b82f644' : 'transparent' }};">
            🌊 Bleu
        </button>
    </form>

</div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            style="background-color:#1f2937; color:#ef4444;
                                   border:1px solid #ef444455; padding: 6px 14px;
                                   border-radius:8px; font-size:0.85rem; cursor:pointer;"
                            onmouseover="this.style.backgroundColor='#ef444422'"
                            onmouseout="this.style.backgroundColor='#1f2937'">
                        🚪 Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>