<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ForcedPasswordChangeController extends Controller
{
    /**
     * Show the force change password form.
     */
    public function show()
    {
        return view('auth.force-change-password');
    }

    /**
     * Update the user's password.
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $defaultPassword = env('DEFAULT_USER_PASSWORD');

        $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
                function ($attribute, $value, $fail) use ($defaultPassword) {
                    if ($value === $defaultPassword) {
                        $fail('You cannot use the default system password.');
                    }
                },

                function ($attribute, $value, $fail) use ($user) {
                    if (Hash::check($value, $user->password)) {
                        $fail('Your new password must be different from your current password.');
                    }
                },
            ],
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);


        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Password updated successfully! Login in again.',
        ]);
    }
}
