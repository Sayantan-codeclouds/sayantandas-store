@section('title', 'Payments')

@include('partials.header')

<div style="max-width:1000px; margin:30px auto; display:flex; gap:24px;">

    <!-- SIDE MENU -->
    <aside style="width:220px; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.06);">
        <nav>
            <ul style="list-style:none; padding:0; margin:0;">
                <li style="margin-bottom:10px;">
                    <a href="{{ route('profile') }}"
                       style="display:block; padding:10px; text-decoration:none; color:inherit;
                              {{ request()->routeIs('profile') ? 'background:#f0f8ff; font-weight:600;' : '' }}">
                        Profile
                    </a>
                </li>

                <li style="margin-bottom:10px;">
                    <a href="{{ route('profile.videos') }}"
                       style="display:block; padding:10px; text-decoration:none; color:inherit;
                              {{ request()->routeIs('profile.videos') ? 'background:#f0f8ff; font-weight:600;' : '' }}">
                        Videos
                    </a>
                </li>

                <li>
                    <a href="{{ route('profile.payments') }}"
                       style="display:block; padding:10px; text-decoration:none; color:inherit;
                              {{ request()->routeIs('profile.payments') ? 'background:#f0f8ff; font-weight:600;' : '' }}">
                        Payments
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main style="flex:1; background:white; padding:24px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
        <h1>Payment History</h1>

        @if(isset($payments) && count($payments))
            <table style="width:100%; border-collapse:collapse; margin-top:20px;">
                <thead>
                    <tr style="background:#f7f7f7;">
                        <th style="padding:12px; border:1px solid #ddd;">Date</th>
                        <th style="padding:12px; border:1px solid #ddd;">Amount</th>
                        <th style="padding:12px; border:1px solid #ddd;">Method</th>
                        <th style="padding:12px; border:1px solid #ddd;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td style="padding:12px; border:1px solid #ddd;">{{ $payment->created_at->format('M d, Y') }}</td>
                            <td style="padding:12px; border:1px solid #ddd;">₹{{ $payment->amount }}</td>
                            <td style="padding:12px; border:1px solid #ddd;">{{ $payment->method }}</td>
                            <td style="padding:12px; border:1px solid #ddd;">{{ ucfirst($payment->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No payments found.</p>
        @endif
    </main>
</div>

@include('partials.footer')
