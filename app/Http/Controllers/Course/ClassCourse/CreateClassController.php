<?php

namespace App\Http\Controllers\Course\ClassCourse;

use App\Http\Controllers\Controller;
use App\Models\ClassCourse;
use Illuminate\Http\Request;

class CreateClassController extends Controller
{
    //

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_class' => 'required|string|max:255',
            'file_class' => 'required',
            'description_class' => 'required|string',
            'duration_class' => 'required|integer|min:1',
            'status_class' => 'required|boolean',
            'fk_id_course' => 'required|exists:tb_course,id_course'
        ]);



        $class = ClassCourse::create([
            'title_class' => $validated['title_class'],
            'file_class' => $validated['file_class'],
            'description_class' => $validated['description_class'],
            'duration_class' => $validated['duration_class'],
            'status_class' => $validated['status_class'],
            'fk_id_course' => $validated['fk_id_course']
        ]);

        $class->load('course');

        return response()->json([
            'success' => true,
            'message' => 'Aula cadastrada com sucesso!',
            'class' => [
                'id' => $class->id_class,
                'title_class' => $class->title_class,
                'file_class' => $class->file_class,
                'description_class' => $class->description_class,
                'duration_class' => $class->duration_class,
                'status_class' => $class->status_class,
                'course' => [
                    'title_course' => $class->course->title_course
                ]
            ]
        ], 201);
    }

}
