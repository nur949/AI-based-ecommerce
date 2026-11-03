<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

/** Sign up, sign in and status page for sellers. New vendors wait for admin approval. */
class AuthController extends Controller
{
    public function showRegister()
    {
        abort_unless(setting('vendors_enabled', '0') === '1', 404);

        return view('vendor.auth.register');
    }

    public function register(Request $request)
    {
        abort_unless(setting('vendors_enabled', '0') === '1', 404);
        $request->merge([
            'phone' => bd_phone($request->input('phone')) ?? $request->input('phone'),
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);
        $data = $request->validate([
            'shop_name' => 'required|string|max:120',
            'owner_name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:160', Rule::unique('vendors', 'email')],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('vendors', 'phone')],
            'address' => 'required|string|max:500',
            'about' => 'nullable|string|max:2000',
            'trade_license' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'mimetypes:application/pdf,image/jpeg,image/png', 'max:4096'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->mixedCase()->numbers()],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, for example 01712345678.',
            'email.unique' => 'A seller account with this email already exists.',
            'phone.unique' => 'A seller account with this mobile number already exists.',
        ]);

        $vendor = Vendor::create([
            'shop_name' => clean_dashes($data['shop_name']),
            'owner_name' => clean_dashes($data['owner_name']),
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => clean_dashes($data['address']),
            'about' => isset($data['about']) ? clean_dashes($data['about']) : null,
            'trade_license' => $request->file('trade_license')?->store('vendor-licences', 'local'),
            'password' => $data['password'],
        ]);

        Auth::guard('vendor')->login($vendor);
        $request->session()->regenerate();

        Notifier::send('New seller application: '.$vendor->shop_name, [
            'Shop' => $vendor->shop_name,
            'Owner' => $vendor->owner_name.' / '.$vendor->phone,
            'Email' => $vendor->email,
            'Review' => route('admin.vendors.show', $vendor),
        ], $vendor->email);

        return redirect()->route('vendor.status');
    }

    public function showLogin()
    {
        return view('vendor.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $key = 'vendor-login:'.Str::lower($data['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }
        if (! Auth::guard('vendor')->attempt(['email' => Str::lower($data['email']), 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 300);
            throw ValidationException::withMessages(['email' => 'Email or password is not correct.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        Auth::guard('vendor')->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended(route('vendor.dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::guard('vendor')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('vendor.login');
    }

    public function status(Request $request)
    {
        $vendor = $request->user('vendor');
        if ($vendor->isApproved()) {
            return redirect()->route('vendor.dashboard');
        }

        return view('vendor.auth.status', ['vendor' => $vendor]);
    }
}
