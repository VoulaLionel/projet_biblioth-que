<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6|confirmed',
            'role'=>'sometimes|string'
        ]);

        $user = User::create([
            'name'=>$validated['name'],
            'email'=>$validated['email'],
            'password'=>Hash::make($validated['password']),
            'role'=>$validated['role'] ?? 'user'
        ]);
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'status'=>'success',
            'user'=>$user,
            'token' => $token,
            'role' => $user->role,
            'redirect_to' => '/home'
        ], 201);
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

        if(!Auth::attempt($request->only('email','password'))){


            return response()->json(['message'=>'Email ou mot de passe incorrect'],401);
        }

        $user = Auth::user();


        return response()->json([
            'status'=>'success',
            'user'=>$user
        ]);
    }

    // Logout (supprime la session)
    public function logout(Request $request)
    {
        Auth::logout();

        return response()->json(['status'=>'success','message'=>'Déconnecté']);
    }
}
