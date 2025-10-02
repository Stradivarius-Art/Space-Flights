<?php

namespace App\Services\Auth;

use App\Data\Auth\AuthData;
use App\Data\Auth\LoginData;
use App\Data\Auth\RegistrationResponseData;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use App\Contracts\AuthInterface;

class AuthService implements AuthInterface
{
    public function register(array $data): JsonResponse
    {
        $user = User::query()->create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'patronymic' => $data['patronymic'],
            'email' => $data['email'],
            'password' => $data['password'],
            'birth_date' => $data['birth_date']
        ]);

        $userDataForResponse = [
            'name' => "{$user->last_name} {$user->first_name} {$user->patronymic}",
            'email' => $user->email
        ];

        return response()->json([
            'data' => [
                'user' => $userDataForResponse,
                'code' => 201,
                'message' => 'Пользователь создан'
            ]
        ], 201);
    }

    public function login(array $data): JsonResponse
    {
        $user = User::query()->where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return \response()->json([
                'message' => 'Login failed'
            ], 403);
        }

        $tokenResult = $user->createToken('Auth token');
        $token = $tokenResult->plainTextToken;

        return \response()->json([
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => "{$user->last_name} {$user->first_name} {$user->patronymic}",
                    'birth_date' => $user->birth_date,
                    'email' => $user->email
                ],
                'token' => $token
            ]
        ]);
    }
}
