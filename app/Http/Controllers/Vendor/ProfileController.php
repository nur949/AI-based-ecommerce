<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Support\Uploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        return view('vendor.profile', ['vendor' => $request->user('vendor')]);
    }

    public function update(Request $request)
    {
        $vendor = $request->user('vendor');
        $data = $request->validate([
            'shop_name' => 'required|string|max:120',
            'owner_name' => 'required|string|max:120',
            'address' => 'required|string|max:500',
            'about' => 'nullable|string|max:2000',
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=3000,max_height=3000'],
            'payout_method' => ['nullable', Rule::in(array_keys(Vendor::PAYOUT_METHODS))],
            'payout_account' => 'nullable|string|max:300',
        ]);
        if (! empty($data['payout_method']) && blank($data['payout_account'] ?? null) && blank($vendor->payout_account)) {
            throw ValidationException::withMessages(['payout_account' => 'Enter the account number (and bank details for bank transfer).']);
        }

        if ($request->hasFile('logo')) {
            $old = $vendor->logo;
            $vendor->logo = Uploader::store($request->file('logo'), 'vendors');
            Uploader::delete($old);
        }
        $vendor->fill([
            'shop_name' => clean_dashes($data['shop_name']),
            'owner_name' => clean_dashes($data['owner_name']),
            'address' => clean_dashes($data['address']),
            'about' => isset($data['about']) ? clean_dashes($data['about']) : null,
            'payout_method' => $data['payout_method'] ?? null,
            // Blank keeps the saved account: it is encrypted and never shown back in full.
            'payout_account' => filled($data['payout_account'] ?? null) ? trim($data['payout_account']) : $vendor->payout_account,
        ])->save();

        return back()->with('success', 'Shop profile saved.');
    }

    public function password(Request $request)
    {
        $vendor = $request->user('vendor');
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->mixedCase()->numbers()],
        ]);
        if (! Hash::check($data['current_password'], $vendor->password)) {
            throw ValidationException::withMessages(['current_password' => 'Current password is not correct.']);
        }
        $vendor->forceFill(['password' => $data['password']])->save();
        $request->session()->regenerate();

        return back()->with('success', 'Password changed.');
    }
}
