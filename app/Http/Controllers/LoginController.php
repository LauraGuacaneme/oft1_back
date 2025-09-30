<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    public function index()
    {
        try {
            return response()->json([
                'success' => true,
                'message' => 'User list',
                'data' => User::all()
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }
    public function register(Request $request)
    {
        try {
            $user = new User();

            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            // dump($user);
            $user->save();

            $token = JWTAuth::fromUser($user);

            // Auth::login($user);
            return response()->json([
                'success' => true,
                'message' => 'Registro exitoso',
                'token' => $token,
                'data' => $user,
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function login(Request $request)
    {
        try {
            $$credentials = $request->only('email', 'password');

            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->json(['error' => 'Credenciales inválidas'], 401);
            }
            return response()->json([
                'token' => $token,
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return response()->json([
                'success' => true,
                'message' => 'Successfully logged out',
            ], 200);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function authenticate(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);
              
            if (Auth::atempt($credentials)) {
                $request->session()->regenerate();
                $user = Auth::user();

                return response()->json([
                    'success' => true,
                    'message' => 'Login exitoso',
                    'data' => $user,
                ], 200);
            }
            return response()->json([
                'errors' => [
                'email' => 'The provided credentials do not MATCH our records.',
                ],
            ], 422);
        } catch (\Throwable $th) {
            // return response()->json([
            //     'errors' => [
            //         'email' => 'The provided credentials do not match our records.',
            //     ],
            // ], 422);
            throw $th;
        }
    }
}
