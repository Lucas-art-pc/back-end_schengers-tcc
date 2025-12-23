<?php

namespace App\Http\Controllers\Course\ClassCourse;

use App\Http\Controllers\Controller;
use App\Models\ClassCourse;
use App\Models\Course;
use Illuminate\Http\Request;

class ProcessClassController extends Controller
{
    //

    public function showId($coursePublicId, $classPublicId)
    {

        $course = Course::where('public_id_course', $coursePublicId)->firstOrFail();

        $class = ClassCourse::where('public_id_class', $classPublicId)
            ->where('fk_id_course', $course->id_course)
            ->firstOrFail();


        if (!$class) {
            return response()->json([
                'message' => 'Aula não encontrada para este curso.'
            ], 404);
        }

        return response()->json([
            'class' => $class
        ]);
    }

    public function update(Request $request, $coursePublicId, $classPublicId)
    {
        $course = Course::where('public_id_course', $coursePublicId)->firstOrFail();

        $class = ClassCourse::where('public_id_class', $classPublicId)
            ->where('fk_id_course', $course->id_course)
            ->firstOrFail();

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Aula não encontrada!'
            ]);
        }

        $class->update($request->all());

        return response()->json([
            'message' => 'Aula atualizada com sucesso!'
        ]);
    }




    public function destroy( int $courseId, int $classId){

        $class = ClassCourse::where('public_id_class', $classId)
            ->where('fk_id_course', $courseId)
            ->first();


        $class->delete();

        return response()->json([
            'message' => 'Aula deletada com sucesso!'
        ]);

    }

}
