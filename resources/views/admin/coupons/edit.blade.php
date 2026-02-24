@extends('admin.layouts.app')

@section('title', 'Edit Coupon')

@section('content')
<div class="card">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1>Edit Coupon</h1>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-muted">← Back</a>
    </div>

    <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">
        @csrf
        @method('PUT')

        <div class="form-grid">

            {{-- Coupon Code (readonly) --}}
            <div class="form-group">
                <label>Coupon Code</label>
                <input type="text"
                       value="{{ $coupon->code }}"
                       readonly
                       style="background:#f1f5f9;cursor:not-allowed;">
            </div>

            {{-- Discount Type --}}
            <div class="form-group">
                <label>Discount Type</label>
                <select name="type">
                    <option value="percent" {{ $coupon->type === 'percent' ? 'selected' : '' }}>
                        Percentage (%)
                    </option>
                    <option value="fixed" {{ $coupon->type === 'fixed' ? 'selected' : '' }}>
                        Fixed Amount (₹)
                    </option>
                </select>
            </div>

            {{-- Discount Value --}}
            <div class="form-group">
                <label>Discount Value</label>
                <input type="number"
                       name="value"
                       step="0.01"
                       required
                       value="{{ $coupon->value }}">
            </div>

            {{-- Max Uses --}}
            <div class="form-group">
                <label>Max Uses</label>
                <input type="number"
                       name="max_uses"
                       value="{{ $coupon->max_uses }}"
                       placeholder="Leave empty for unlimited">
            </div>

            {{-- Used Count (readonly info) --}}
            <div class="form-group">
                <label>Used Count</label>
                <input type="text"
                       value="{{ $coupon->used_count }}"
                       readonly
                       style="background:#f8fafc;">
            </div>

            {{-- Expiry --}}
            <div class="form-group">
                <label>Expiry Date</label>
                <input type="date"
                       name="expires_at"
                       value="{{ optional($coupon->expires_at)->format('Y-m-d') }}">
            </div>

            {{-- Active --}}
            <div class="form-group">
                <label>
                    <input type="checkbox"
                           name="is_active"
                           {{ $coupon->is_active ? 'checked' : '' }}>
                    Active
                </label>
            </div>

        </div>

        <div style="margin-top:24px;display:flex;gap:12px;">
            <button type="submit" class="btn btn-primary">
                Update Coupon
            </button>

            <a href="{{ route('admin.coupons.index') }}" class="btn btn-muted">
                Cancel
            </a>
        </div>

    </form>
</div>
@endsection
