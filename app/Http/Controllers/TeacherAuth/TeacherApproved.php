<?php

namespace App\Http\Controllers\TeacherAuth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginTeacherUserRequest;
use App\Models\TeacherUser;

use Illuminate\Support\Facades\Hash;

class TeacherApproved extends Controller
{
    public function login(LoginTeacherUserRequest $request)
    {

        $teacherUser = TeacherUser::where('email', $request->email)->first();


        if (!$teacherUser || !Hash::check($request->password, $teacherUser->password)) {
            return response()->json([
                'message' => 'Credenciais incorretas',
            ], 404);
        }

        $teacher = $teacherUser->teacher;

        if (!$teacher) {
            return response()->json([
                'message' => 'Nenhum cadastro de professor encontrado para este usuário.',
            ], 403);
        }


        $approvedToken = null;
        if ($teacher->status_teacher === 'aprovado') {
            $approvedToken = $teacherUser->createToken('teacher-approved-auth')->plainTextToken;
        } else if ($teacher->status_teacher === 'pendente' || $teacher->status_teacher === 'reprovado') {
            return response()->json([
                'message' => "Não é um professor autorizado à essa área"
            ]);
        }


        return response()->json([
            'message'       => 'Login efetuado com sucesso',
            'approvedToken' => $approvedToken,

            'user' => [
                'id'    => $teacherUser->id_teacherUser,
                'name'  => $teacherUser->name_teacherUser,
                'email' => $teacherUser->email,
            ],

            'teacher' => [
                'id'     => $teacher->id_teacher,
                'status' => $teacher->status_teacher,
                'matter' => $teacher->fk_id_matter,
                'vacancy'=> $teacher->fk_id_vacancy,
            ]
        ], 200);
    }
}

