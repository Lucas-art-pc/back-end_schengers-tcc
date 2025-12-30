<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'dateBirth_std' => ['required', 'date'],
            'telephone_std' => ['required', 'unique:users,telephone_std'],
            'formation_std' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'fk_id_plan' => ['required'],
        ], [
            'email.unique' => 'Este email já está cadastrado.',
            'telephone_std.unique' => 'Este número de telefone já está em uso.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'dateBirth_std' => $request->dateBirth_std,
            'telephone_std' => $request->telephone_std,
            'formation_std' => $request->formation_std,
            'password' => Hash::make($request->string('password')),
            'fk_id_plan' => $request->fk_id_plan
        ]);

        return response()->json(['message' => 'Registered'], 201);

    }
}
