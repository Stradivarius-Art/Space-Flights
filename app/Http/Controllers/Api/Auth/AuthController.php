<?php

namespace App\Http\Controllers\Api\Auth;

use App\Data\Auth\AuthData;
use App\Data\Auth\LoginData;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Contracts\AuthInterface;

class AuthController extends Controller
{
    public function __construct(
        public readonly AuthInterface $service
    ) {}
    public function register(RegisterRequest $registerRequest): JsonResponse
    {
        return $this->service->register($registerRequest->toArray());
    }

    public function login(LoginRequest $loginRequest): JsonResponse
    {
        return $this->service->login($loginRequest->toArray());
    }

    public function logout(): JsonResponse
    {
        Auth::user()->tokens()->delete();

        return \response()->json([], 204);
    }
}