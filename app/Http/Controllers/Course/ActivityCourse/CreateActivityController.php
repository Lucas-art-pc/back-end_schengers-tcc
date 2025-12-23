<?php

namespace App\Http\Controllers\Course\ActivityCourse;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Alternative;
use Illuminate\Http\Request;

class CreateActivityController extends Controller
{
    //

    public function store(Request $request)
    {
        $request->validate([
            'title_activity' => 'required',
            'description_activity' => 'required',
            'question_activity' => 'required',
            'status_activity' => 'required',
            'fk_id_course' => 'required|integer',

            'alternatives' => 'required|array|min:1',
            'alternatives.*.title_alternative' => 'required|string',
            'alternatives.*.text_alternative' => 'required|string',
            'alternatives.*.correct_alternative' => 'required|boolean'
        ]);


        $activity = Activity::create([
            'title_activity' => $request->title_activity,
            'description_activity' => $request->description_activity,
            'question_activity' => $request->question_activity,
            'status_activity' => $request->status_activity,
            'fk_id_course' => $request->fk_id_course
        ]);


        $alternatives = [];
        foreach ($request->alternatives as $alt) {
            $alternatives[] = Alternative::create([
                'title_alternative' => $alt['title_alternative'],
                'text_alternative' => $alt['text_alternative'],
                'correct_alternative' => $alt['correct_alternative'],
                'fk_id_activity' => $activity->id_activity
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Atividade e alternativas criadas com sucesso!',
            'activity' => $activity,
            'alternatives' => $alternatives
        ]);


    }



}
