<aside class="sidebar">
    <!-- Logo -->
   <div class="sidebar-logo">
    <img src="{{ asset('image/logo-anptic.jpeg') }}"
         alt="Logo ANPTIC"
         style="width:38px; height:38px; object-fit:contain;
                border-radius:8px; background:white; padding:2px">
    <div>
        <div class="logo-text">SIGSAR</div>
        <div class="logo-sub">ANPTIC · Stocks</div>
    </div>
</div>
    <!-- Navigation -->
    <div class="nav-section">
        <div class="nav-section-label">Principal</div>

        <a href="{{ route('dashboard') }}"
           class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid nav-icon"></i> Tableau de bord
        </a>
    </div>

    @if(auth()->user()->isAdmin() || auth()->user()->isMagasinier())
    <div class="nav-section">
        <div class="nav-section-label">Gestion des stocks</div>

        <a href="{{ route('magasins.index') }}"
           class="nav-link-custom {{ request()->routeIs('magasins.*') ? 'active' : '' }}">
            <i class="bi bi-building nav-icon"></i> Magasins
        </a>

        <a href="{{ route('rapports.index') }}"
   class="nav-link-custom {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-bar-graph nav-icon"></i> Rapports
        </a>

        <a href="{{ route('categories.index') }}"
   class="nav-link-custom {{ request()->routeIs('categories.*') ? 'active' : '' }}">
    <i class="bi bi-tags nav-icon"></i> Catégories
        </a>

        <a href="{{ route('materiels.index') }}"
           class="nav-link-custom {{ request()->routeIs('materiels.*') ? 'active' : '' }}">
            <i class="bi bi-laptop nav-icon"></i> Matériels
        </a>

        <a href="{{ route('stocks.index') }}"
           class="nav-link-custom {{ request()->routeIs('stocks.*') ? 'active' : '' }}">
            <i class="bi bi-archive nav-icon"></i> Stocks
        </a>

        <a href="{{ route('mouvements.index') }}"
           class="nav-link-custom {{ request()->routeIs('mouvements.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right nav-icon"></i> Mouvements
        </a>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="nav-section">
        <div class="nav-section-label">Opérations</div>

        <a href="{{ route('users.index') }}"
   class="nav-link-custom {{ request()->routeIs('users.*') ? 'active' : '' }}">
    <i class="bi bi-people nav-icon"></i> Utilisateurs
        </a>


        <a href="{{ route('affectations.index') }}"
           class="nav-link-custom {{ request()->routeIs('affectations.*') ? 'active' : '' }}">
            <i class="bi bi-person-check nav-icon"></i> Affectations
        </a>

        <a href="{{ route('roles.index') }}"
   class="nav-link-custom {{ request()->routeIs('roles.*') ? 'active' : '' }}">
    <i class="bi bi-shield-check nav-icon"></i> Rôles
</a>

<a href="{{ route('permissions.index') }}"
   class="nav-link-custom {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
    <i class="bi bi-key nav-icon"></i> Permissions
</a>

        <a href="{{ route('rebuts.index') }}"
           class="nav-link-custom {{ request()->routeIs('rebuts.*') ? 'active' : '' }}">
            <i class="bi bi-trash nav-icon"></i> Rebuts
            @php $rebuts = \App\Models\Rebut::whereNull('valide_par')->count(); @endphp
            @if($rebuts > 0)
                <span class="nav-badge">{{ $rebuts }}</span>
            @endif
        </a>

        <a href="{{ route('agents.index') }}"
           class="nav-link-custom {{ request()->routeIs('agents.*') ? 'active' : '' }}">
            <i class="bi bi-people nav-icon"></i> Agents
        </a>
    </div>
    @endif

    <!-- Footer utilisateur -->
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
    @csrf
    <button type="submit"
            style="width:100%; background:rgba(255,255,255,0.10);
                   border:1px solid rgba(255,255,255,0.20);
                   color:rgba(255,255,255,0.80); border-radius:10px;
                   padding:8px; font-size:13px; cursor:pointer;
                   display:flex; align-items:center;
                   justify-content:center; gap:6px;
                   transition:all 0.2s"
            onmouseover="this.style.background='rgba(255,255,255,0.18)'"
            onmouseout="this.style.background='rgba(255,255,255,0.10)'">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </button>
</form>
    </div>
</aside>