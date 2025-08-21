<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * @OA\Info(
 *     title="Anser Property Booking API",
 *     version="1.0.0",
 *     description="API for property booking and management system"
 * )
 * 
 * @OA\Server(url="http://localhost:8000/api")
 * @OA\SecurityScheme(securityScheme="bearerAuth", type="http", scheme="bearer")
 */
class AuthController extends Controller
{
    /**
     * @OA\Post(path="/register", tags={"Auth"}, summary="Register user", 
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(required={"name","email","password","password_confirmation","role"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
     *             @OA\Property(property="role", type="string", enum={"admin","guest"}, example="guest")
     *         )
     *     ),
     *     @OA\Response(response=201, description="User registered successfully"))
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,guest',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    /**
     * @OA\Post(path="/login", tags={"Auth"}, summary="Login user", 
     *     @OA\RequestBody(required=true, 
     *         @OA\JsonContent(required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Login successful"))
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * @OA\Post(path="/logout", tags={"Auth"}, summary="Logout user", security={{"bearerAuth":{}}}, 
     *     @OA\Response(response=200, description="Logout successful"))
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * @OA\Get(path="/user", tags={"Auth"}, summary="Get user info", security={{"bearerAuth":{}}}, 
     *     @OA\Response(response=200, description="User info retrieved"))
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}

