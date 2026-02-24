<div class="sidebar">
    <h2>Admin</h2>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        📊 Dashboard
    </a>

    {{-- Users (normal + profile pages) --}}
    <a href="{{ route('admin.users') }}"
       class="{{ request()->routeIs('admin.users')
                || request()->routeIs('admin.users.show')
                ? 'active' : '' }}">
        👤 Users
    </a>

    {{-- Expiring Members --}}
    <a href="{{ route('admin.users.expiring') }}"
       class="{{ request()->routeIs('admin.users.expiring') ? 'active' : '' }}">
        ⏳ Expiring Members
    </a>

    {{-- Expired Members --}}
    <a href="{{ route('admin.users.expired') }}"
       class="{{ request()->routeIs('admin.users.expired') ? 'active' : '' }}">
        ❌ Expired Members
    </a>
    {{--  Videos --}}
    <a href="{{ route('admin.videos.index') }}"
    class="{{ request()->routeIs('admin.videos.*') ? 'active' : '' }}">
        🎬 Videos
    </a>
    <a href="{{ route('admin.coupons.index') }}"
       class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
        🏷 Coupons
    </a>

    <a href="{{ route('admin.payments.index') }}"
       class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        💳 Payments
    </a>

    <a href="{{ route('admin.settings.index') }}"
       class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        ⚙️ Settings
    </a>

    <div class="spacer"></div>

    <a href="{{ url('/admin/login') }}">← Back to Login</a>
</div>
