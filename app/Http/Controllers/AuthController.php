<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Services\MailerService;


class AuthController extends Controller
{

 public function logout(Request $request)
    {
        // If you use session-based auth:
        Auth::logout();

        // Invalidate the session & regenerate CSRF token to be safe
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to homepage (or login) with a message
        return redirect('/')->with('success', 'Logged out successfully.');
    }

function showRegister()
{
    return view('auth.register');
}
public function postregister(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|string|max:20',
        'address' => 'required|string|max:500',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'address' => $validated['address'],
        'password' => Hash::make($validated['password']),
    ]);

    try {
        app(MailerService::class)->sendNow(
            $user->email,
            'emails.welcome',
            ['user' => $user],
            'Welcome to Sayantan Store 🎉',
        );
    } catch (\Throwable $e) {
        \Log::error('Welcome mail failed', ['error' => $e->getMessage()]);
    }

    return redirect('/login')->with('success', 'Registration successful!');
}


function showLogin()
{
    return view('auth.login');
}

function postLogin(Request $request)
{
    // 1. Validate login input
$credentials = $request->validate([
    'email' => 'required|email',
    'password' => 'required|min:6'
]);
    
    // 2. Attempt login
    if (!auth()->attempt($credentials)) {
        return back()->with('error', 'Invalid email or password.');
    }
    
    $user = auth()->user();

    if ($user->is_blocked) {
        auth()->logout();
    
        return back()->withErrors([
            'email' => 'Your account has been blocked. Please contact support.',
        ]);
    }
    // 3. Regenerate session to prevent fixation attacks
    $request->session()->regenerate();

    // 4. Redirect to profile or home
    return redirect('/profile')->with('success', 'Logged in successfully!');
}

/**
 * Show profile page
 */
public function profile()
{
    $user = auth()->user();
    return view('profile', compact('user'));
}

/**
 * Handle profile update (name, phone, address, avatar upload)
 */
public function updateProfile(Request $request)
{
    $user = auth()->user();

    $validated = $request->validate([
        'name' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:50',
        'address' => 'nullable|string|max:500',
        'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
    ]);

    // If file uploaded
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');

        if ($file->isValid()) {
            // optional: delete old avatar file
            if ($user->avatar) {
                // ensure it's stored under 'public' disk and path like avatars/...
                Storage::disk('public')->delete($user->avatar);
            }

            // create filename
            $filename = 'avatars/' . $user->id . '-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();

            // store on the public disk (storage/app/public/avatars/...)
            $path = $file->storeAs('avatars', basename($filename), 'public');

            // save path to DB (just the relative path inside storage/app/public)
            $user->avatar = $path;
        } else {
            return back()->withErrors(['avatar' => 'Uploaded file is not valid.']);
        }
    }

    // other fields
    if (isset($validated['name'])) $user->name = $validated['name'];
    if (isset($validated['phone'])) $user->phone = $validated['phone'];
    if (isset($validated['address'])) $user->address = $validated['address'];

    $user->save();

    return back()->with('success', 'Profile updated.');
}

/**
 * Videos placeholder
 */
public function videos()
{
    $user = auth()->user();

    if (!$user->membership_expires_at || now()->gte($user->membership_expires_at)) {
        return redirect('/profile')->with('error', 'Your membership is not active.');
    }

    return view('profile_videos', compact('user'));
}


/**
 * Payments placeholder
 */
public function payments()
{
    $user = auth()->user();
    return view('profile_payments', compact('user'));
}


}

