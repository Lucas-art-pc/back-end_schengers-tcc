<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\TeacherUser;
use Illuminate\Http\Request;

class ProcessCourseController extends Controller
{
    //

    public function getClassesAndActivity(Request $request, string $publicId)
    {
        $user = $request->user();

        $course = Course::where('public_id_course', $publicId)
            ->with([
                'classCourse:public_id_class,title_class,fk_id_course',
                'activityCourse:public_id_activity,title_activity,fk_id_course'
            ])
            ->first();

        if (!$course) {
            return response()->json([
                'message' => 'Curso não encontrado.'
            ], 404);
        }

        if ($course->is_premium && !$user->isPremium()) {
            return response()->json([
                'message' => 'Este curso é exclusivo para usuários do plano premium.'
            ], 403);
        }

        return response()->json([
            'course' => [
                'public_id_course'   => $course->public_id_course,
                'title_course'       => $course->title_course,
                'description_course' => $course->description_course,
                'classes'            => $course->classCourse,
                'activities'         => $course->activityCourse,
            ]
        ]);
    }



    public function update(Request $request, int $publicId)
    {
        $course = Course::where('public_id_course', $publicId)->first();

        if (!$course) {
            return response()->json([
                'message' => 'Course not found.'
            ]);
        }

        $course->update($request->all());

        return response()->json([
            'message' => 'Course updated successfully.',
            'course' => $course
        ]);
    }


    public function showAllTrue(Request $request)
    {
        $user = $request->user();

        if ($user->isPremium()){

            $courses = Course::all()->where('status_course', true);

        }else{

            $courses = Course::all()->where('is_premium_course', false)->where('status_course', true);
        }

        return response()->json([
            'courses' => $courses
        ]);
    }

    public function showAll(){

        $courses = Course::all();

        return response()->json([
            'courses' => $courses
        ]);
    }

    public function destroy(int $id){

        Course::destroy($id);

        return response()->json([
            'message' => 'Course deleted successfully.'
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->query('q');

        if(!$query){
            return response()->json([
                'message' => 'Name is required.'
            ]);
        }

        $courseSearch = Course::where('title_course', 'ILIKE', "%{$query}%")
            ->orWhere('description_course', 'ILIKE', "%{$query}%")
            ->get();

        if ($courseSearch->isEmpty()) {
            return response()->json([
                'message' => 'Nenhum curso encontrado com esse nome.'
            ], 404);
        }


            return response()->json([
            'courses' => $courseSearch
        ]);
    }

    public function courseByTeacher(Request $request)
    {

        $idTeacherUser = $request->user()->id_teacherUser;

        $teacher = Teacher::where('fk_id_teacher_user', $idTeacherUser)->first();

        if (!$teacher) {
            return response()->json([
                'message' => 'Professor não encontrado.'
            ], 404);
        }


        $courseTeacher = Course::where('fk_id_teacher', $teacher->id_teacher)->get();

        if ($courseTeacher->isEmpty()) {
            return response()->json([
                'message' => 'Não possui nenhum curso cadastrado.'
            ], 404);
        }

        return response()->json([
            'courseTeacher' => $courseTeacher
        ], 200);
    }

}
