<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Support\Facades\Hash;

class LoginUserAction
{
    public function execute(array $credentials): bool
    {
        $login = $credentials['email'];
        $password = $credentials['password'];

        $user = User::where('email', $login)->first();
    
        return $user && Hash::check($password, $user->password);
    }
}
