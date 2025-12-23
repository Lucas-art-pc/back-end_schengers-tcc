<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\RelStudentCourse;
use App\Models\User;
use Illuminate\Http\Request;

class ProcessStudentController extends Controller
{
    //

    public function countStudent()
    {
        $students = User::all()->count();
        return response()->json([
            'students' => $students
        ]);
    }

    public function relStudentCourse(string $publicIdCourse, Request $request)
    {

        $student = $request->user();


        $course = Course::where('public_id_course', $publicIdCourse)->first();

        if (!$course) {
            return response()->json([
                'message' => 'Curso não encontrado.'
            ], 404);
        }


        if ($student->courses()->where('id_course', $course->id_course)->exists()) {
            return response()->json([
                'message' => 'Aluno já matriculado neste curso.'
            ], 409);
        }


        $student->courses()->attach($course->id_course);

        return response()->json([
            'message' => 'Aluno matriculado com sucesso.'
        ], 201);
    }


}
