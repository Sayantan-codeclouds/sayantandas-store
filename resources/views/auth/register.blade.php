@section('title', 'Register')

@include('partials.header')

<div style="
    background:white; 
    padding:25px; 
    border-radius:8px; 
    max-width:600px; 
    margin:auto;
">
    <h1 style="margin-top:0;">Create Your Account</h1>

    <form method="POST" action="/register">
        @csrf

        <!-- NAME -->
        <div style="margin-bottom:15px;">
            <label>Name</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required 
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
            
            @error('name')
                <p style="color:red; margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- EMAIL -->
        <div style="margin-bottom:15px;">
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">

            @error('email')
                <p style="color:red; margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- PHONE -->
        <div style="margin-bottom:15px;">
            <label>Phone</label><br>
            <input type="text" name="phone" value="{{ old('phone') }}" required 
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">

            @error('phone')
                <p style="color:red; margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- ADDRESS -->
        <div style="margin-bottom:15px;">
            <label>Address</label><br>
            <textarea name="address" required 
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; height:80px;">{{ old('address') }}</textarea>

            @error('address')
                <p style="color:red; margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- PASSWORD -->
        <div style="margin-bottom:15px;">
            <label>Password</label><br>
            <input type="password" name="password" required 
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">

            @error('password')
                <p style="color:red; margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <!-- CONFIRM PASSWORD -->
        <div style="margin-bottom:15px;">
            <label>Confirm Password</label><br>
            <input type="password" name="password_confirmation" required 
                style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">

            @error('password_confirmation')
                <p style="color:red; margin-top:5px;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            style="background:#28a745; color:white; padding:12px 20px; border:none; 
                   border-radius:6px; cursor:pointer;">
            Register
        </button>
    </form>
</div>

@include('partials.footer')
