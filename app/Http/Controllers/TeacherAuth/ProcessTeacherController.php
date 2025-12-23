<?php

namespace App\Http\Controllers\TeacherAuth;

use App\Http\Controllers\Controller;
use App\Models\Teacher;

class ProcessTeacherController extends Controller
{
    //

    public function countTeachersApproved()
    {
        $teacher = Teacher::where('status_teacher', 'aprovado')->count();

        return response()->json([
            'teachers' => $teacher,
        ]);
    }
}
