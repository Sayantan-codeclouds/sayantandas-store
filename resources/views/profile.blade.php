@section('title', 'Your Profile')
@include('partials.header')

@php
  $user = auth()->user();
  $price = (float) \App\Models\Setting::where('key','membership_price')->value('value') ?? 0;
  $taxPercent = (float) \App\Models\Setting::where('key','tax_percentage')->value('value') ?? 0;

  $expires = $user->membership_expires_at;
  $isActive = $expires && now()->lt($expires);
@endphp

<div class="account-container">
  <div class="account-grid">

    @include('partials.sidebar')

    <main class="card">

      <h1>Your Profile</h1>

      @if(session('success'))
        <div class="membership-active">{{ session('success') }}</div>
      @endif

      {{-- PROFILE --}}
      <div style="display:flex;gap:28px;flex-wrap:wrap;margin-bottom:32px;">

        <div class="avatar-box">
          <div class="avatar-frame">
            <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : asset('storage/avatars/avatar.jpg') }}">
          </div>
        </div>

        <div style="flex:1;min-width:280px;">
          <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf

            <label class="label">Avatar</label>
            <input type="file" name="avatar" class="input">

            <label class="label">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" class="input">

            <label class="label">Email</label>
            <input type="email" value="{{ $user->email }}" readonly
                   class="input" style="background:#f1f5f9;cursor:not-allowed;">

            <label class="label">Phone</label>
            <input type="text" name="phone" value="{{ $user->phone }}" class="input">

            <label class="label">Address</label>
            <textarea name="address" rows="3" class="input">{{ $user->address }}</textarea>

            <button class="btn btn-primary" style="margin-top:12px;">Save Profile</button>
          </form>
        </div>
      </div>

      <hr>

      {{-- MEMBERSHIP --}}
      <h2>Membership</h2>

      @if($isActive)
        <div class="membership-active">
          Active until <strong>{{ $expires->format('d M Y') }}</strong>
        </div>
      @else

        {{-- Coupon --}}
        <div style="max-width:360px;margin-bottom:16px;">
          <label class="label">Coupon Code</label>
          <div style="display:flex;gap:8px;">
            <input id="couponCode" class="input" placeholder="Enter coupon">
            <button id="applyCouponBtn" class="btn btn-ghost" type="button">Apply</button>
          </div>
          <p id="couponMsg" style="font-size:14px;margin-top:6px;"></p>
        </div>

        {{-- ORDER SUMMARY --}}
        <div style="background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;padding:18px;max-width:420px;margin-bottom:18px;">
          <h3>Order Summary</h3>

          <div class="os-row">
            <span>Base Price</span>
            <span>₹<span id="osBase">{{ number_format($price,2) }}</span></span>
          </div>

          <div id="discountRow" class="os-row" style="display:none;color:#16a34a;">
            <span>Discount</span>
            <span>−₹<span id="osDiscount">0.00</span></span>
          </div>

          <div class="os-row">
            <span>Tax ({{ $taxPercent }}%)</span>
            <span>₹<span id="osTax">0.00</span></span>
          </div>

          <hr>

          <div class="os-row" style="font-weight:700;font-size:18px;">
            <span>Total</span>
            <span>₹<span id="osTotal">0.00</span></span>
          </div>
        </div>

        <button id="buyMembership" class="btn btn-primary">Buy Membership</button>

      @endif

    </main>
  </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
const BASE_PRICE = {{ $price }};
const TAX_PERCENT = {{ $taxPercent }};
const COUPON_URL = "{{ route('coupon.apply') }}";

let appliedCouponId = null;
let finalAmount = BASE_PRICE;

// initial calc
function recalc(discount = 0) {
  const taxable = BASE_PRICE - discount;
  const tax = (taxable * TAX_PERCENT) / 100;
  finalAmount = taxable + tax;

  document.getElementById('osTax').textContent = tax.toFixed(2);
  document.getElementById('osTotal').textContent = finalAmount.toFixed(2);
}

recalc();

$(document).ready(function () {

  const COUPON_URL = "{{ route('coupon.apply') }}";

  $('#applyCouponBtn').on('click', function () {
    const code = $('#couponCode').val().trim();
    const msg  = $('#couponMsg');

    if (!code) {
      msg.css('color', '#dc2626').text('Please enter a coupon code');
      return;
    }

    msg.text('Applying coupon...').css('color', '#475569');

    $.ajax({
      url: COUPON_URL,
      type: 'POST',
      dataType: 'json',
      data: {
        code: code,
        _token: '{{ csrf_token() }}'
      },

      success: function (data) {

        if (data.error) {
          msg.css('color', '#dc2626').text(data.error);
          return;
        }

        // ✅ success UI update
        msg.css('color', '#16a34a').text('Coupon applied successfully');

        $('#discountRow').show();
        $('#osDiscount').text(data.discount);
        $('#osTax').text(data.tax);
        $('#osTotal').text(data.total);

        // store coupon id for payment
        window.appliedCouponId = data.coupon_id;
      },

      error: function (xhr) {
        console.error(xhr.responseText);
        msg.css('color', '#dc2626')
           .text('Coupon service unavailable');
      }
    });
  });

});
</script>
<script>
$(document).ready(function () {

  $('#buyMembership').on('click', function () {

    console.log('Applied coupon id:', window.appliedCouponId);
    $(this).prop('disabled', true).text('Processing...');

    $.ajax({
      url: "{{ url('/payment/create-order') }}",
      type: "POST",
      dataType: "json",
      data: {
        coupon_id: window.appliedCouponId ? window.appliedCouponId : '',
        _token: "{{ csrf_token() }}"
      },

      success: function (data) {

        if (!data.order_id) {
          alert('Order creation failed');
          $('#buyMembership').prop('disabled', false).text('Buy Membership');
          return;
        }

        const options = {
          key: data.key,
          amount: data.amount, // ✅ already discounted + tax (paise)
          currency: data.currency,
          name: "Sayantan Store",
          description: "Membership Purchase",
          order_id: data.order_id,

          handler: function (response) {

            $.ajax({
              url: "{{ url('/payment/verify') }}",
              type: "POST",
              dataType: "json",
              data: {
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_order_id: response.razorpay_order_id,
                razorpay_signature: response.razorpay_signature,
                _token: "{{ csrf_token() }}"
              },

              success: function (res) {
                if (res.success) {
                  alert('Payment successful!');
                  window.location.reload();
                } else {
                  alert('Payment verification failed');
                }
              }
            });
          }
        };

        const rzp = new Razorpay(options);
        rzp.open();

        $('#buyMembership').prop('disabled', false).text('Buy Membership');
      },

      error: function () {
        alert('Server error while creating order');
        $('#buyMembership').prop('disabled', false).text('Buy Membership');
      }
    });

  });

});
</script>

@include('partials.footer')
