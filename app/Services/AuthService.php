<?php

namespace App\Services;

use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\LoginUserAction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{

    public function register(array $data): User
    {
        return app(RegisterUserAction::class)->execute($data);
    }

    public function login(array $credentials,bool $web = true): ?User
    {
        // Call Action to validate credentials
        $is_valid = app(LoginUserAction::class)->execute($credentials);
        if (!$is_valid) return null;

        // Fetch the user
        $user = User::where('email', $credentials['email'])->first();
       
        if ($web) Auth::login($user);

        return $user;
    }

    public function createApiToken(User $user)
    {

        $token = $user->createToken(
            'api_token',
            [],
            now()->addHours(2) // <- expiration
        );
        return $token->plainTextToken;
    }
}
