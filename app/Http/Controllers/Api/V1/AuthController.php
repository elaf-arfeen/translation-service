<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\HttpStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Services\ResponseService;

class AuthController extends Controller
{
    public function __construct(private AuthService $service) {}

    public function register(RegisterUserRequest $request)
    {
        $user = $this->service->register($request->all());

        return ResponseService::success([
            'token' => $this->service->createApiToken($user),
            'user' => new UserResource($user)
        ], ' User Registered Successfully',HttpStatusEnum::CREATED);
    }

    public function login(LoginUserRequest $request)
    {
        $user = $this->service->login($request->all(),false);
        if($user){
            return ResponseService::success([
                'token' => $this->service->createApiToken($user),
                'user' => new UserResource($user),
            ], ' User Logged In Successfully');
        }else{
             return ResponseService::error('Invalid credentials.', null, HttpStatusEnum::UNAUTHORIZED);
        }

        
    }

    public function logout()
    {
        $user = auth('sanctum')->user(); // explicitly use Sanctum guard

        if ($user) {
            $user?->tokens()->delete();
            return ResponseService::success([], 'User Logged Out Successfully');
        }else{
             return ResponseService::error('Unauthenticated.', null, HttpStatusEnum::UNAUTHORIZED);
        }
        
    }
}
