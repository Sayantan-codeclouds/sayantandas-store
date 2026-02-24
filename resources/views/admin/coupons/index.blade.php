@extends('admin.layouts.app')

@section('title','Coupons')

@section('content')
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;">
        <h1>Coupons</h1>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">+ Add Coupon</a>
    </div>

    @if(session('success'))
        <div class="membership-active">{{ session('success') }}</div>
    @endif

    <table style="width:100%;margin-top:20px;border-collapse:collapse;">
        <thead>
        <tr style="background:#f8fafc;">
            <th>Code</th>
            <th>Type</th>
            <th>Value</th>
            <th>Usage</th>
            <th>Expires</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($coupons as $c)
            <tr>
                <td><strong>{{ $c->code }}</strong></td>
                <td>{{ ucfirst($c->type) }}</td>
                <td>
                    {{ $c->type === 'percent' ? $c->value.'%' : '₹'.$c->value }}
                </td>
                <td>
                    {{ $c->used_count }}
                    @if($c->max_uses)
                        / {{ $c->max_uses }}
                    @endif
                </td>
                <td>{{ $c->expires_at ? $c->expires_at->format('d M Y') : '—' }}</td>
                <td>
    <form method="POST" action="{{ route('admin.coupons.toggle', $c) }}">
        @csrf
        @method('PATCH')

        <button
            class="btn btn-sm {{ $c->is_active ? 'btn-success' : 'btn-muted' }}"
            onclick="return confirm('Change coupon status?')"
        >
            {{ $c->is_active ? 'Active' : 'Inactive' }}
        </button>
    </form>
</td>

                <td>
                    <a href="{{ route('admin.coupons.edit',$c) }}">Edit</a>
                    |
                    <form action="{{ route('admin.coupons.destroy',$c) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Delete coupon?')" style="border:none;background:none;color:red;">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
