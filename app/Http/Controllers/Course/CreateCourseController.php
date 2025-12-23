<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CreateCourseController extends Controller
{
    //

    public function store(Request $request)
    {
        $request->validate([
            'title_course' => 'required',
            'description_course' => 'required',
            'duration_course' => 'required',
            'image_course' => 'required',
            'fk_id_teacher' => 'required',
            'fk_id_matter' => 'required',
        ]);

        $course = Course::create($request->all());


        return response()->json([
            "message" => "Curso criado com sucesso!",
            "data" => $course
        ]);

    }
}
