<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use OpenApi\Attributes as OAT;

#[OAT\Tag(name: 'Auth', description: 'Authentication endpoints')]
class AuthController extends Controller
{
    #[OAT\Post(
        path: '/api/auth/register',
        tags: ['Auth'],
        summary: 'Register a new user',
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'User registration payload',
            content: [
                new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'name', type: 'string', example: 'John Doe'),
                        new OAT\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                        new OAT\Property(property: 'password', type: 'string', format: 'password', example: 'secret123'),
                        new OAT\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'secret123')
                    ],
                    required: ['name', 'email', 'password', 'password_confirmation']
                )
            ]
        ),
        responses: [
            new OAT\Response(response: 201, description: 'User registered'),
            new OAT\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'api_token' => Str::random(80),
        ]);

        return response()->json([
            'message' => 'Registration successful',
            'data' => [
                'user' => $user->only(['id', 'name', 'email', 'email_verified_at']),
                'token' => $user->api_token,
            ],
        ], 201);
    }

    #[OAT\Post(
        path: '/api/auth/login',
        tags: ['Auth'],
        summary: 'Login user',
        requestBody: new OAT\RequestBody(
            required: true,
            description: 'Login credentials',
            content: [
                new OAT\JsonContent(
                    type: 'object',
                    properties: [
                        new OAT\Property(property: 'email', type: 'string', format: 'email', example: 'john@example.com'),
                        new OAT\Property(property: 'password', type: 'string', format: 'password', example: 'secret123')
                    ],
                    required: ['email', 'password']
                )
            ]
        ),
        responses: [
            new OAT\Response(response: 200, description: 'Login successful'),
            new OAT\Response(response: 401, description: 'Invalid credentials')
        ]
    )]
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user->forceFill(['api_token' => Str::random(80)])->save();

        return response()->json([
            'message' => 'Login successful',
            'data' => [
                'user' => $user->only(['id', 'name', 'email', 'email_verified_at']),
                'token' => $user->api_token,
            ],
        ]);
    }

    #[OAT\Post(
        path: '/api/auth/logout',
        tags: ['Auth'],
        summary: 'Logout authenticated user',
        security: [['bearerAuth' => []]],
        responses: [
            new OAT\Response(response: 200, description: 'Logged out successfully'),
            new OAT\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $user->forceFill(['api_token' => null])->save();
        }

        return response()->json(['message' => 'Logged out successfully']);
    }

    #[OAT\Get(
        path: '/api/auth/me',
        tags: ['Auth'],
        summary: 'Get authenticated user details',
        security: [['bearerAuth' => []]],
        responses: [
            new OAT\Response(response: 200, description: 'Authenticated user data'),
            new OAT\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Authenticated user',
            'data' => $request->user()->only(['id', 'name', 'email', 'email_verified_at']),
        ]);
    }
}
