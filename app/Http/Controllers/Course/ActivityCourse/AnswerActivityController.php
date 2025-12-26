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


    public function dashboard()
    {
        $user = auth()->user();

        $dashboard = VwDashboardAnswer::where(
            'fk_id_student',
            $user->id
        )->get();

        return response()->json([
            'user' => [
                'name' => $user->name,
                'email'=> $user->email
            ],
            'performance' => $dashboard
        ], 200);
    }





}
