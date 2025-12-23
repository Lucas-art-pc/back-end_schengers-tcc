<?php

namespace App\Http\Controllers\TeacherAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginTeacherUserRequest;
use App\Models\TeacherUser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TeacherAuthController extends Controller
{
    //

    public function login(LoginTeacherUserRequest $request)
    {

        $teacherUser = TeacherUser::where('email', $request->email)->first();


        if (!$teacherUser || !Hash::check($request->password, $teacherUser->password)) {
            return response()->json([
                'message' => 'Credenciais incorretas',
            ], 404);
        }

        $tokenResult = $teacherUser->createToken('teacher-auth', ['teacher']);
        $token = $tokenResult->plainTextToken;


        $expiresAt = match (true) {
            $teacherUser instanceof \App\Models\TeacherUser => now()->addHours(2),
        };

        $tokenResult->accessToken->update([
            'expires_at' => $expiresAt
        ]);


        return response()->json([
            'message'       => 'Login efetuado com sucesso',
            'token'         => $token,
            'type'          => 'teacher'

        ], 200);
    }




}
