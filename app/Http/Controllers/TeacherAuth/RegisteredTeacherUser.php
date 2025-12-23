<?php

namespace App\Http\Controllers\TeacherAuth;

use App\Http\Controllers\Controller;
use App\Models\Teacheruser;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;

class RegisteredTeacherUser extends Controller
{
    //

    public function store(Request $request){

        $request->validate([
            'name_teacherUser' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'password_confirmation' => ['required', 'string'],
        ]);

        $user = TeacherUser::create([
            'name_teacherUser' => $request->name_teacherUser,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'remember_token' => $request->remember_token

        ]);


        Auth::login($user);
        event(new Registered($user));

        return response()->json([
            'message' => 'Usuário de professor cadastrado com sucesso.',
            'user' => $user
        ], 200);

    }
}
