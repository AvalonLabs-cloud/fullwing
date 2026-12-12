<?php

namespace App\Http\Controllers;

use App\Models\RegistrationPhase;
use App\Models\User;
use App\RegistrationPhase as RegistarionPhaseEnum;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::where('email', $googleUser->getEmail())->first();
        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
            ]);

            RegistrationPhase::updateOrCreate(
                ['user_id' => $user->id],
                ['phase' => RegistarionPhaseEnum::PhoneNumber]
            );
            Auth::login($user);

            request()->session()->regenerate();

            return redirect()->route('providePhoneNumber');
        }
        Auth::login($user);
        request()->session()->regenerate();

        return redirect()->route('');
    }
}
