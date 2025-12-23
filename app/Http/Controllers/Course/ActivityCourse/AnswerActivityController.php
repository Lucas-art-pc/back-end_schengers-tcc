<?php

namespace App\Http\Controllers\Course\ActivityCourse;

use App\Http\Controllers\Controller;
use App\Models\StudentAnswer;
use App\Models\User;
use App\Models\VwDashboardAnswer;
use Illuminate\Http\Request;

class AnswerActivityController extends Controller
{
    //

    public function store(Request $request){

        $user = $request->user();
        $idUser = $user->id;

        $request->validate([
           'fk_id_activity' => 'required',
           'fk_id_alternative' => 'required',
        ]);

        $alreadyAnswered = StudentAnswer::where('fk_id_student', $idUser)
            ->where('fk_id_activity', $request->fk_id_activity)
            ->exists();

        if ($alreadyAnswered) {
            return response()->json([
                'message' => 'Pergunta já respondida'
            ], 409);
        }

        StudentAnswer::create([
            'fk_id_student' => $idUser,
            'fk_id_activity' => $request->fk_id_activity,
            'fk_id_alternative' => $request->fk_id_alternative,
        ]);

        return response()->json([
            'message' => 'Pergunta respondida'
        ], 201);


    }


    public function dashboard(string $public_id)
    {
        $authUser = auth()->user();

        $user = User::where('public_id_user', $public_id)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Aluno não encontrado'
            ], 404);
        }

        if ($user->id !== $authUser->id) {
            return response()->json([
                'message' => 'Acesso não autorizado'
            ], 403);
        }

        $dashboard = VwDashboardAnswer::where(
            'fk_id_student', $authUser->id
        )->get();

        return response()->json([
            'user' => [
                'name' => $user->name
            ],
            'performance' => $dashboard
        ]);


    }




}
