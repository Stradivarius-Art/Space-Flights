<?php

namespace App\Http\Controllers\Api\Auth;

use App\Data\Auth\AuthData;
use App\Data\Auth\LoginData;
use App\Services\Auth\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        public readonly AuthService $service
    ) {}
    public function register(AuthData $data): JsonResponse
    {
        return $this->service->register($data);
    }

    public function login(LoginData $data): JsonResponse
    {
        return $this->service->login($data);
    }

    public function logout()
    {
        $accessToken = Auth::user()->token();
        $accessToken->revoke();

        return \response()->json([], 204);
    }
}