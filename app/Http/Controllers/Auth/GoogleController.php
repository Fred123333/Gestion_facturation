<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Connexion / inscription via Google (Laravel Socialite).
 * Un nouvel utilisateur Google reçoit automatiquement le rôle « client ».
 */
class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            } catch (Throwable $e) {
                dd(get_class($e), $e->getMessage(), $e->getCode());
            }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if (! $user) {
            $clientRole = Role::where('slug', Role::CLIENT)->firstOrFail();

            $user = User::create([
                'name' => $googleUser->getName() ?: 'Utilisateur Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'role_id' => $clientRole->id,
                'email_verified_at' => now(), // Google fournit un e-mail déjà vérifié
                'is_active' => true,
            ]);

            Client::create([
                'user_id' => $user->id,
                'company_name' => $user->name,
                'contact_name' => $user->name,
                'email' => $user->email,
            ]);
        } elseif (! $user->google_id) {
            // Rattache le compte Google à un compte e-mail existant.
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $user->avatar ?: $googleUser->getAvatar(),
            ]);
        }

        if (! $user->is_active) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte a été désactivé.']);
        }

        Auth::login($user, true);

        return redirect()->route($user->dashboardRoute());
    }
}
