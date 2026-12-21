<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    public function redirect(string $provider)
    {
        if (! config("services.$provider.client_id")) {
            return redirect()->route('login')->withErrors(['email' => ucfirst($provider).' login abhi set nahi hua.']);
        }
        return Socialite::driver($provider)->redirect();
    }

    public function callback(string $provider)
    {
        $fail = fn (string $msg) => redirect()->route('login')->withErrors(['email' => $msg]);
        try {
            $social = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            report($e);
            return $fail('Login nahi ho saka, dobara koshish karen.');
        }
        if (! $social->getEmail()) {
            return $fail('Is account se email nahi mili. Email se register karen.');
        }
        $user = User::firstOrNew(['email' => $social->getEmail()]);
        if ($user->exists && $user->canAccessPanel(filament()->getPanel('admin'))) {
            return $fail('Admin account password se login kare.');
        }
        if (! $user->email_verified_at) {
            $user->forceFill([
                'name' => $user->name ?: ($social->getName() ?: 'User'),
                'password' => Str::random(40),
                'email_verified_at' => now(),
            ])->save();
        }
        Auth::login($user, true);
        request()->session()->regenerate();
        return redirect()->intended(route('seller.ads'));
    }
}