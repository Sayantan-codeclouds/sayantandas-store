@extends('admin.layouts.app')

@section('title', 'User Profile')

@section('content')

{{-- Header --}}
<div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
    <a href="{{ route('admin.users') }}"
       style="text-decoration:none;color:#2563eb;">
        ← Back
    </a>
    <h1 style="font-size:22px;font-weight:700;">User Profile</h1>
</div>

<div class="card" style="padding:20px;max-width:800px;">

    {{-- Avatar + Name --}}
    <div style="display:flex;gap:20px;align-items:center;margin-bottom:20px;">
        <img src="{{ $user->avatar
            ? asset('storage/'.$user->avatar)
            : 'https://ui-avatars.com/api/?name='.urlencode($user->name)
        }}"
        style="width:90px;height:90px;border-radius:50%;object-fit:cover;">

        <div>
            <h2 style="margin:0;font-size:20px;">{{ $user->name }}</h2>
            <p style="margin:4px 0;color:#555;">{{ $user->email }}</p>

            {{-- Role --}}
            <span style="padding:4px 10px;
                         border-radius:999px;
                         font-size:12px;
                         background:#f1f5f9;">
                {{ ucfirst(str_replace('_',' ', $user->role)) }}
            </span>

            {{-- Status --}}
            <span style="margin-left:6px;
                         padding:4px 10px;
                         border-radius:999px;
                         font-size:12px;
                         background:{{ $user->isBlocked() ? '#fee2e2' : '#dcfce7' }};
                         color:{{ $user->isBlocked() ? '#991b1b' : '#166534' }};">
                {{ $user->isBlocked() ? 'Blocked' : 'Active' }}
            </span>
        </div>
    </div>

    {{-- Details --}}
    <table style="width:100%;border-collapse:collapse;">
        <tr>
            <td style="padding:8px;color:#555;">Phone</td>
            <td style="padding:8px;">{{ $user->phone ?? '—' }}</td>
        </tr>

        <tr style="background:#f9fafb;">
            <td style="padding:8px;color:#555;">Address</td>
            <td style="padding:8px;">{{ $user->address ?? '—' }}</td>
        </tr>

        <tr>
            <td style="padding:8px;color:#555;">Joined</td>
            <td style="padding:8px;">
                {{ $user->created_at->format('d M Y') }}
            </td>
        </tr>

        <tr style="background:#f9fafb;">
            <td style="padding:8px;color:#555;">Membership Ends</td>
            <td style="padding:8px;">
                {{ $user->membership_expires_at
                    ? $user->membership_expires_at->format('d M Y')
                    : '—'
                }}
            </td>
        </tr>
    </table>

    {{-- Quick Actions --}}
    <div style="margin-top:20px;display:flex;gap:10px;">
        <a href="{{ route('admin.users.payments', $user) }}"
           style="padding:8px 14px;
                  background:#2563eb;
                  color:white;
                  border-radius:6px;
                  text-decoration:none;">
            View Payments
        </a>
    </div>

</div>

@endsection
