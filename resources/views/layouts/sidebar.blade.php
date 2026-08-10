<aside class="cz-sidebar">
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section-title">Management</div>
        <a class="nav-link {{ request()->routeIs('teams.*') ? 'active' : '' }}" href="{{ route('teams.index') }}">
            <i class="bi bi-people-fill"></i> Teams
        </a>
        <a class="nav-link {{ request()->routeIs('players.*') ? 'active' : '' }}" href="{{ route('players.index') }}">
            <i class="bi bi-person-badge"></i> Players
        </a>
        <a class="nav-link {{ request()->routeIs('venues.*') ? 'active' : '' }}" href="{{ route('venues.index') }}">
            <i class="bi bi-geo-alt-fill"></i> Venues / Grounds
        </a>

        <div class="nav-section-title">Cricket</div>
        <a class="nav-link {{ request()->routeIs('matches.*') ? 'active' : '' }}" href="{{ route('matches.index') }}">
            <i class="bi bi-controller"></i> Matches
        </a>
        <a class="nav-link {{ request()->routeIs('tournaments.*') ? 'active' : '' }}" href="{{ route('tournaments.index') }}">
            <i class="bi bi-trophy"></i> Tournaments
        </a>
        <a class="nav-link {{ request()->routeIs('statistics.*') ? 'active' : '' }}" href="{{ route('statistics.index') }}">
            <i class="bi bi-bar-chart-fill"></i> Statistics
        </a>

        <div class="nav-section-title">Content</div>
        <a class="nav-link {{ request()->routeIs('news.*') ? 'active' : '' }}" href="{{ route('news.index') }}">
            <i class="bi bi-newspaper"></i> News
        </a>
        <a class="nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}" href="{{ route('gallery.index') }}">
            <i class="bi bi-images"></i> Gallery
        </a>
    </nav>
</aside>
