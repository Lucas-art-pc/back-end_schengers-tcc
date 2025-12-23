<?php

namespace App\Http\Controllers\Course\ActivityCourse;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Alternative;
use App\Models\Course;
use Illuminate\Http\Request;

class ProcessActivityController extends Controller
{
    //

    public function showId($coursePublicId, $activityPublicId)
    {
        $course = Course::where('public_id_course', $coursePublicId)->firstOrFail();

        $activity = Activity::where('public_id_activity', $activityPublicId)
            ->where('fk_id_course', $course->id_course)
            ->firstOrFail();

        $activity->load('alternatives');

        if (!$activity) {
            return response()->json([
                'message' => 'Atividade não encontrada para este curso.'
            ], 404);
        }

        return response()->json([
            'activity' => $activity
        ]);
    }


    public function update(Request $request, $publicId)
    {

        $request->validate([
            'title_activity' => 'sometimes|required',
            'description_activity' => 'sometimes|required',
            'question_activity' => 'sometimes|required',
            'status_activity' => 'sometimes|required|boolean',
            'fk_id_course' => 'sometimes|required|integer',

            'alternatives' => 'sometimes|array|min:1',
            'alternatives.*.id_alternative' => 'sometimes|integer',
            'alternatives.*.title_alternative' => 'required_with:alternatives|string',
            'alternatives.*.text_alternative' => 'required_with:alternatives|string',
            'alternatives.*.correct_alternative' => 'required_with:alternatives|boolean',
        ]);


        $activity = Activity::where('public_id_activity', $publicId);

        if(!$activity){
            return response()->json(['message' => 'Atividade não encontrada'], 404);
        }


        $activity->update($request->only([
            'title_activity',
            'description_activity',
            'question_activity',
            'status_activity',
            'fk_id_course'
        ]));


        if ($request->has('alternatives')) {

            $idsEnviados = collect($request->alternatives)
                ->pluck('id_alternative')
                ->filter()
                ->toArray();


            Alternative::where('fk_id_activity', $activity->id_activity)
                ->whereNotIn('id_alternative', $idsEnviados)
                ->delete();


            foreach ($request->alternatives as $alt) {


                if (isset($alt['id_alternative'])) {
                    $alternative = Alternative::find($alt['id_alternative']);

                    if ($alternative) {
                        $alternative->update([
                            'title_alternative' => $alt['title_alternative'],
                            'text_alternative' => $alt['text_alternative'],
                            'correct_alternative' => $alt['correct_alternative']
                        ]);
                    }

                } else {

                    Alternative::create([
                        'title_alternative' => $alt['title_alternative'],
                        'text_alternative' => $alt['text_alternative'],
                        'correct_alternative' => $alt['correct_alternative'],
                        'fk_id_activity' => $activity->id_activity
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Atividade e alternativas atualizadas com sucesso!',
            'activity' => $activity->load('alternatives')
        ]);
    }

    public function destroy(int $id){

        Activity::destroy($id);

        return response()->json([
            'message' => 'Atividade deleted successfully.'
        ]);
    }

}
