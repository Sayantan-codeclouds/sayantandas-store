
@php
    $isRoute = function($patterns) {
        foreach ((array)$patterns as $p) {
            if (request()->routeIs($p)) return 'sidebar-item--active';
        }
        return '';
    };
@endphp

<aside class="sidebar-card" aria-label="Account navigation">
    <nav class="sidebar-nav">
        <a href="{{ route('profile') }}" class="sidebar-item {{ $isRoute('profile') }}">
            Profile
        </a>

        <a href="{{ route('videos.index') }}" class="sidebar-item {{ $isRoute('videos.*') }}">
            Videos
        </a>

        <a href="{{ route('payments.index') }}" class="sidebar-item {{ $isRoute('payments.*') }}">
            Payments
        </a>
    </nav>
</aside>
