@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')

<style>
/* ===== Admin Settings UI ===== */

.admin-settings {
    max-width: 720px;
}

.settings-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px 22px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: span 2;
}

.form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}

.form-group input {
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}

.form-group input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.12);
}

.form-group small {
    margin-top: 4px;
    font-size: 12px;
    color: #6b7280;
}

.alert-success {
    background: #ecfdf5;
    border: 1px solid #bbf7d0;
    color: #065f46;
    padding: 12px 14px;
    border-radius: 10px;
    margin-bottom: 18px;
}
</style>

<div class="card admin-settings">

    <h1 style="margin-bottom:6px;">Settings</h1>
    <p style="color:#6b7280;margin-top:0;margin-bottom:22px;">
        Manage pricing, tax, membership and email configuration
    </p>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf

        <div class="settings-grid">

            {{-- Membership Price --}}
            <div class="form-group">
                <label>Membership Price (₹)</label>
                <input type="number" step="0.01"
                       name="membership_price"
                       value="{{ $settings['membership_price'] }}">
                <small>Base price before tax</small>
            </div>

            {{-- Tax --}}
            <div class="form-group">
                <label>Tax Percentage (%)</label>
                <input type="number" step="0.01"
                       name="tax_percentage"
                       value="{{ $settings['tax_percentage'] }}">
                <small>Applied during checkout & invoice</small>
            </div>

            {{-- Duration --}}
            <div class="form-group">
                <label>Membership Duration (Days)</label>
                <input type="number"
                       name="membership_duration_days"
                       value="{{ $settings['membership_duration_days'] }}">
            </div>

            {{-- Currency --}}
            <div class="form-group">
                <label>Currency</label>
                <input type="text"
                       name="membership_currency"
                       value="{{ $settings['membership_currency'] }}">
            </div>

            {{-- Site Name --}}
            <div class="form-group full">
                <label>Site Name</label>
                <input type="text"
                       name="site_name"
                       value="{{ $settings['site_name'] }}">
            <!--    <small>All contact & invoice emails are sent here</small> -->
            </div>

        </div>

        <div style="margin-top:26px;">
            <button class="btn btn-primary">
                Save Settings
            </button>
        </div>
    </form>

</div>
@endsection
