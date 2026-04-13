<?php

namespace App\Http\Controllers;

use App\Http\Requests\Login;
use App\Http\Requests\Register;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class UserController extends Controller
{
    public function index()
    {
        $users=User::all();

        // return view('components.user.index',compact('users'));
        return response()->json($users);
    }

    public function register(Register $request)
{
    $validated = $request->validated();

    $user = User::create($validated);

    $token = $user->createToken('auth_token')->plainTextToken;

    return [
        'message' => 'successfully registered',
        'user' => $user,
        'token' => $token
    ];
}
    public function login(Login $request)
    {
        $validated=$request->validated();
        $user = User::where('email', $validated['email'])->first();
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid login details'
            ], 401);
        }

        $token = $user->createToken('login');

        return response()->json([
            'message' => 'Successfully logged in',
            'user'=>$user,
            'token' => $token->plainTextToken
        ]);
    }

    public function logout(Request $request)
    {
        // Revoke the user's current token
        $request->user()->tokens()->delete();

        return [
            'message' => 'user logged out successfully'
        ];
        //tokens() delete all token for the user with access token
        //currentAccessToken() delete only the token with this request
}

}
