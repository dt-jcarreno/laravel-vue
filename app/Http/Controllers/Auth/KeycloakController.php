<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Laravel\Socialite\Socialite;

class KeycloakController extends Controller
{
    public function create()
    {
        return Inertia::render('auth/Register');
    }

    public function store(Request $request)
    {
        $keycloakUrl = config('services.keycloak.base_url');
        $realm = config('services.keycloak.realms');

        // Token endpoint
        $url = "{$keycloakUrl}/realms/{$realm}/protocol/openid-connect/token";
        $adminUrl = "{$keycloakUrl}/admin/realms/{$realm}/users";

        $tokenResponse = Http::asForm()->post($url, [
            'grant_type' => 'client_credentials',
            'client_id' => config('services.keycloak.client_id'),
            'client_secret' => config('services.keycloak.client_secret'),
        ]);

        $adminToken = $tokenResponse->json('access_token');
        dd($tokenResponse->json());
    }

    public function redirect()
    {
        return Socialite::driver('keycloak')
            ->scopes(['openid', 'profile', 'email'])
            ->redirect();
    }

    public function callback()
    {
        try {
            $kcUser = Socialite::driver('keycloak')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['keycloak' => 'Error al autenticar con Keycloak.']);
        }

        session([
            'keycloak_token' => $kcUser->token,
            'keycloak_id_token' => $kcUser->accessTokenResponseBody['id_token'] ?? null,
        ]);

        $user = User::updateOrCreate(
            ['keycloak_id' => $kcUser->getId()],
            [
                'name' => $kcUser->getName(),
                'email' => $kcUser->getEmail(),
            ]
        );

        Auth::login($user, remember: true);

        session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logoutKc()
    {
        $idToken = session('keycloak_id_token');

        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        $realm = config('services.keycloak.realm');
        $baseUrl = config('services.keycloak.base_url');

        $params = http_build_query([
            'post_logout_redirect_uri' => config('app.url'),
            'id_token_hint' => $idToken,
        ]);

        return redirect("{$baseUrl}/realms/{$realm}/protocol/openid-connect/logout?{$params}");
    }
}
