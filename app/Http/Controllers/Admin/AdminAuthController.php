<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;

class AdminAuthController extends Controller
{
    // REGISTRO
    public function store(Request $request)
    {
        $request->validate([
            'name_admin' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'unique:tb_admin,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $admin = Admin::create([
            'name_admin' => $request->name_admin,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($admin));

        return response()->json([
            'message' => 'Admin cadastrado com sucesso.',
            'admin' => $admin
        ], 201);
    }

    // LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string']
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json(['message' => 'Credenciais inválidas'], 401);
        }

        $tokenObject = $admin->createToken('admin-token');
        $plainTextToken = $tokenObject->plainTextToken;

        $accessToken = $admin->tokens()->latest()->first();


        $expiresAt = now()->addHours(1);
        $expiresAt->locale('pt_BR');

        $accessToken->update([
            'expires_at' => $expiresAt
        ]);


        return response()->json([
            'message' => 'Login realizado com sucesso.',
            'token' => $plainTextToken,
            'type' => 'admin',
        ], 200);
    }



    public function profile(Request $request)
    {
        return response()->json([
            'admin' => $request->user()
        ]);
    }


    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logout efetuado com sucesso']);
    }
}
