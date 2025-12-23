<?php

namespace App\Http\Controllers\TeacherAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class LoginTeacherUserController extends Controller
{
    //

    public function store(LoginRequest $request)
    {
        $request->authenticate();


        $user = $request->user();


        $token = $request->user()->createToken('auth-token')->plainTextToken;


        return response()->json([
            'message' => 'Login efetuado com sucesso',
            'token' => $token,
            'user' => $user
        ], 200);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): Response
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->noContent();
    }
}
