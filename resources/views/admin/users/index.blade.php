@extends('admin.layouts.app')

@section('title', 'Users Management')

@section('content')

<h1 style="margin-bottom:10px;">
    {{ $pageTitle ?? 'Users' }}
</h1>

{{-- Flash messages --}}
@if(session('success'))
    <div style="background:#ecfdf5;color:#065f46;padding:10px;border-radius:6px;margin-bottom:12px;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:6px;margin-bottom:12px;">
        {{ session('error') }}
    </div>
@endif

@php
    $currentUser = auth()->user();
@endphp

{{-- Search --}}
<div style="margin-bottom:12px;">
    <input type="text"
           id="userSearch"
           placeholder="Search by name or email..."
           style="padding:8px 10px;width:300px;border:1px solid #d1d5db;border-radius:6px;">
</div>

<div class="card">
<table id="usersTable" style="width:100%;border-collapse:collapse;">
<thead>
<tr style="background:#f1f5f9;">
    <th style="padding:10px;text-align:left;">Name</th>
    <th style="padding:10px;">Email</th>
    <th style="padding:10px;">Profile</th>

    <th style="padding:10px;">
        @if(request()->routeIs('admin.users.expiring'))
            Membership Ends On
        @elseif(request()->routeIs('admin.users.expired'))
            Expired On
        @else
            Membership
        @endif
    </th>

    <th style="padding:10px;">Role</th>
    <th style="padding:10px;">Status</th>
    <th style="padding:10px;">Reminder</th>
    <th style="padding:10px;">Block</th>
    <th style="padding:10px;">Admin</th>
    <th style="padding:10px;">Payments</th>
</tr>
</thead>

<tbody>
@foreach($users as $user)

@php
    $canBlock = false;
    $canToggleAdmin = false;

    if ($currentUser->isSuperAdmin()) {
        $canBlock = !$user->isSuperAdmin();
        $canToggleAdmin = !$user->isSuperAdmin();
    }

    if ($currentUser->isAdmin()) {
        $canBlock = $user->isUser();
        $canToggleAdmin = $user->isUser();
    }

    if ($currentUser->id === $user->id) {
        $canBlock = false;
        $canToggleAdmin = false;
    }
@endphp

<tr style="border-top:1px solid #e5e7eb;">
    {{-- Name --}}
    <td style="padding:10px;">
        {{ $user->name }}

        @if($user->isSuperAdmin())
            <span style="margin-left:6px;padding:2px 6px;background:#fef3c7;color:#92400e;font-size:12px;border-radius:4px;">
                👑 Super Admin
            </span>
        @elseif($user->isAdmin())
            <span style="margin-left:6px;padding:2px 6px;background:#dbeafe;color:#1e40af;font-size:12px;border-radius:4px;">
                Admin
            </span>
        @endif
    </td>

    {{-- Email --}}
    <td style="padding:10px;">{{ $user->email }}</td>

    {{-- Profile --}}
    <td style="padding:10px;">
        <a href="{{ route('admin.users.show', $user) }}"
           style="padding:6px 10px;background:#e5e7eb;border-radius:6px;text-decoration:none;color:#111;">
            View
        </a>
    </td>

    {{-- Membership --}}
    <td style="padding:10px;">
        @if(!$user->membership_expires_at)
            <span style="color:#6b7280;">—</span>

        @elseif(request()->routeIs('admin.users.expired'))
            <span style="color:#991b1b;font-weight:600;">
                {{ $user->membership_expires_at->format('d M Y') }}
            </span>

        @elseif(request()->routeIs('admin.users.expiring'))
            <span style="color:#9a3412;font-weight:600;">
                {{ $user->membership_expires_at->format('d M Y') }}
            </span>

        @else
            @if($user->membership_expires_at->isPast())
                <span style="color:#991b1b;font-weight:600;">
                    Expired on<br>
                    <small>{{ $user->membership_expires_at->format('d M Y') }}</small>
                </span>
            @else
                <span style="color:#166534;font-weight:600;">
                    Expires on<br>
                    <small>{{ $user->membership_expires_at->format('d M Y') }}</small>
                </span>
            @endif
        @endif
    </td>

    {{-- Role --}}
    <td style="padding:10px;text-transform:capitalize;">
        {{ str_replace('_', ' ', $user->role) }}
    </td>

    {{-- Status --}}
    <td style="padding:10px;">
        {!! $user->isBlocked()
            ? '<span style="color:red;font-weight:600;">Blocked</span>'
            : '<span style="color:green;font-weight:600;">Active</span>' !!}
    </td>

    {{-- Reminder --}}
    <td style="padding:10px;">
        @if(request()->routeIs('admin.users'))
            <button onclick="openReminderModal({{ $user->id }}, 'coupon')"
                    style="padding:6px 10px;background:#22c55e;color:white;border:none;border-radius:6px;">
                Send Coupon
            </button>

        @elseif(request()->routeIs('admin.users.expiring'))
            <button onclick="openReminderModal({{ $user->id }}, 'expiring')"
                    style="padding:6px 10px;background:#f59e0b;color:white;border:none;border-radius:6px;">
                Send Reminder
            </button>

        @elseif(request()->routeIs('admin.users.expired'))
            <button onclick="openReminderModal({{ $user->id }}, 'expired')"
                    style="padding:6px 10px;background:#dc2626;color:white;border:none;border-radius:6px;">
                Send Reminder
            </button>
        @endif
    </td>

    {{-- Block --}}
    <td style="padding:10px;">
        <form method="POST" id="block-form-{{ $user->id }}" action="{{ route('admin.users.toggleBlock', $user) }}">
            @csrf
            <button type="button"
                {{ !$canBlock ? 'disabled' : '' }}
                onclick="openConfirmModal(
                    'block-form-{{ $user->id }}',
                    '{{ $user->isBlocked() ? 'Unblock User' : 'Block User' }}',
                    'Are you sure you want to {{ $user->isBlocked() ? 'unblock' : 'block' }} {{ $user->name }}?'
                )"
                style="padding:6px 10px;
                       background:{{ $user->isBlocked() ? '#16a34a' : '#dc2626' }};
                       opacity:{{ $canBlock ? '1' : '0.4' }};
                       cursor:{{ $canBlock ? 'pointer' : 'not-allowed' }};
                       color:white;border:none;border-radius:6px;">
                {{ $user->isBlocked() ? 'Unblock' : 'Block' }}
            </button>
        </form>
    </td>

    {{-- Admin --}}
    <td style="padding:10px;">
        <form method="POST" id="admin-form-{{ $user->id }}" action="{{ route('admin.users.toggleAdmin', $user) }}">
            @csrf
            <button type="button"
                {{ !$canToggleAdmin ? 'disabled' : '' }}
                onclick="openConfirmModal(
                    'admin-form-{{ $user->id }}',
                    '{{ $user->isAdmin() ? 'Remove Admin' : 'Make Admin' }}',
                    'Are you sure you want to {{ $user->isAdmin() ? 'remove admin rights from' : 'make admin' }} {{ $user->name }}?'
                )"
                style="padding:6px 12px;
                       background:{{ $user->isAdmin() ? '#dc2626' : '#2563eb' }};
                       opacity:{{ $canToggleAdmin ? '1' : '0.4' }};
                       cursor:{{ $canToggleAdmin ? 'pointer' : 'not-allowed' }};
                       color:white;border:none;border-radius:6px;">
                {{ $user->isAdmin() ? 'Remove Admin' : 'Make Admin' }}
            </button>
        </form>
    </td>

    {{-- Payments --}}
    <td style="padding:10px;">
        <a href="{{ route('admin.users.payments', $user) }}"
           style="padding:6px 10px;background:#0ea5e9;color:white;text-decoration:none;border-radius:6px;">
            View
        </a>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

{{-- Pagination --}}
<div style="margin-top:16px;">
    {{ $users->links() }}
</div>


{{-- Reminder Modal --}}
<div id="reminderModal"
     style="display:none;
            position:fixed;
            inset:0;
            background:rgba(0,0,0,0.5);
            align-items:center;
            justify-content:center;
            z-index:9999;">

    <div style="background:white;
                width:420px;
                padding:20px;
                border-radius:8px;">

        <h3 style="font-size:16px;font-weight:600;margin-bottom:10px;">
            Send Email
        </h3>

        <p id="reminderText"
           style="font-size:14px;color:#555;margin-bottom:14px;">
        </p>

        <form method="POST"
              action="{{ route('admin.users.sendReminder') }}">
            @csrf

            <input type="hidden" name="user_id" id="reminderUserId">
            <input type="hidden" name="type" id="reminderType">

            {{-- Coupon Search --}}
            <input type="text"
                   placeholder="Search coupons..."
                   onkeyup="filterCoupons(this.value)"
                   style="width:100%;
                          padding:8px;
                          border:1px solid #d1d5db;
                          border-radius:6px;
                          margin-bottom:8px;">

            {{-- Coupon List --}}
            <div id="couponList"
                 style="max-height:160px;
                        overflow:auto;
                        border:1px solid #e5e7eb;
                        border-radius:6px;
                        padding:6px;
                        margin-bottom:14px;">

                @foreach($coupons as $coupon)
                    <label style="display:block;font-size:14px;">
                        <input type="checkbox"
                               name="coupons[]"
                               value="{{ $coupon->id }}">
                        {{ $coupon->code }} — {{ $coupon->discount }}%
                    </label>
                @endforeach
            </div>

            <div style="text-align:right;">
                <button type="button"
                        onclick="closeReminderModal()"
                        style="margin-right:10px;">
                    Cancel
                </button>

                <button
                    style="background:#2563eb;
                           color:white;
                           padding:6px 14px;
                           border:none;
                           border-radius:6px;">
                    Send
                </button>
            </div>
        </form>
    </div>
</div>


<script>
function openReminderModal(userId, type) {
    document.getElementById('reminderUserId').value = userId;
    document.getElementById('reminderType').value = type;

    let text = '';
    if (type === 'coupon') {
        text = 'Send a promotional coupon email to this user.';
    } else if (type === 'expiring') {
        text = 'Send a membership expiring reminder email.';
    } else if (type === 'expired') {
        text = 'Send a membership expired reminder email.';
    }

    document.getElementById('reminderText').innerText = text;
    document.getElementById('reminderModal').style.display = 'flex';
}

function closeReminderModal() {
    document.getElementById('reminderModal').style.display = 'none';
}

function filterCoupons(value) {
    value = value.toLowerCase();
    document.querySelectorAll('#couponList label').forEach(label => {
        label.style.display = label.innerText.toLowerCase().includes(value)
            ? 'block' : 'none';
    });
}
</script>

@endsection
