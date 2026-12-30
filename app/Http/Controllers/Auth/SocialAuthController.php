<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/* START: SocialAuthController - Handles OAuth redirect and callback for Google and GitHub sign-in */
class SocialAuthController extends Controller
{
    private const ALLOWED_PROVIDERS = ['google', 'github'];

    /* START: redirect - Send the learner to the selected OAuth provider consent screen */
    public function redirect(string $provider): RedirectResponse
    {
        $normalized = strtolower(trim($provider));
        abort_unless(in_array($normalized, self::ALLOWED_PROVIDERS, true), 404);

        if (empty(config("services.{$normalized}.client_id")) || empty(config("services.{$normalized}.client_secret"))) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'social' => ucfirst($normalized) . ' sign-in is not configured yet. Add its Client ID and Secret in .env.',
                ]);
        }

        return Socialite::driver($normalized)->redirect();
    }
    /* END: redirect */

    /* START: callback - Create or link user account from verified OAuth profile and sign them in */
    public function callback(string $provider): RedirectResponse
    {
        $normalized = strtolower(trim($provider));
        abort_unless(in_array($normalized, self::ALLOWED_PROVIDERS, true), 404);

        try {
            $socialUser = Socialite::driver($normalized)->user();
        } catch (Throwable) {
            return redirect()
                ->route('login')
                ->withErrors(['social' => 'Unable to complete ' . ucfirst($normalized) . ' sign-in. Please try again.']);
        }

        $email = $socialUser->getEmail();
        if (! $email) {
            return redirect()
                ->route('login')
                ->withErrors(['social' => ucfirst($normalized) . ' did not share an email address for this account.']);
        }

        $user = User::where('provider', $normalized)
            ->where('provider_id', (string) $socialUser->getId())
            ->first();

        if (! $user) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $socialUser->getName() ?: ($socialUser->getNickname() ?: Str::before($email, '@')),
                    'password' => Hash::make(Str::random(32)),
                    'provider' => $normalized,
                    'provider_id' => (string) $socialUser->getId(),
                    'email_verified_at' => now(),
                ]
            );

            if (! $user->provider_id) {
                $user->update([
                    'provider' => $normalized,
                    'provider_id' => (string) $socialUser->getId(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            }
        }

        Auth::login($user, true);

        return $user->hasCompletedOnboarding()
            ? redirect()->intended(route('dashboard'))
            : redirect()->route('dashboard', ['welcome' => 1]);
    }
    /* END: callback */
}
/* END: SocialAuthController */
