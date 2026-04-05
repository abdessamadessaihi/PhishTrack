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