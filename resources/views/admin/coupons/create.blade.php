@extends('admin.layouts.app')

@section('title','Create Coupon')

@section('content')
<div class="card">
    <h1>Create Coupon</h1>

    <form method="POST" action="{{ route('admin.coupons.store') }}">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label>Coupon Code</label>
                <input name="code" required>
            </div>

            <div class="form-group">
                <label>Type</label>
                <select name="type">
                    <option value="percent">Percentage</option>
                    <option value="fixed">Fixed Amount</option>
                </select>
            </div>

            <div class="form-group">
                <label>Value</label>
                <input name="value" type="number" step="0.01">
            </div>

            <div class="form-group">
                <label>Max Uses</label>
                <input name="max_uses" type="number">
            </div>

            <div class="form-group">
                <label>Expiry Date</label>
                <input name="expires_at" type="date">
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="is_active" checked> Active
                </label>
            </div>
        </div>

        <div style="margin-top:20px;">
            <button class="btn btn-primary">Save Coupon</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-muted">Cancel</a>
        </div>
    </form>
</div>
@endsection
