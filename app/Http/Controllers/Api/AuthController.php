<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    //Inscription
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nom'=>'required|string',
            'login'=>'required|string|unique:users',
            'email'=>'required|email|unique:users',
            'password'=>'required|string|min:6',
            'role_id'=>'required|exist:roles,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        return response()->json($user, 201);
    }

    //Connexion
    public function login(Request $request)
    {
        $user = User::where('email',$request->email)->first();

        if (!$user || !Hash::check($request->password)){
            return response()->json(['message'=>'Identifiants invalides'], 401);
        }

        // Generation du token avec sanctum
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['token' => $token,'user' => $user]);
    }
}
