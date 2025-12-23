<?php

namespace App\Http\Controllers\TeacherAuth;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;


class TeacherVacancyController extends Controller
{
    //
    public function store(Request $request){

        $user = $request->user();

        $exists = Teacher::where('fk_id_teacher_user', $user->id_teacherUser)
            ->where('fk_id_vacancy', $request->fk_id_vacancy)
            ->exists();



        if ($exists) {
            return response()->json([
                'erro' => 'Você já enviou currículo para esta vaga.'
            ], 409);
        }


        $request->validate([
            'name_teacher' => 'required',
            'email' => 'required|email',
            'dateBirth_teacher' => 'required|date',
            'cpf_teacher'=> 'required|max:14',
            'phone_teacher'=> 'required',
            'formation_teacher'=> 'required',
            'motivation_teacher'=> 'required',
            'status_teacher'=> 'required',
            'fileDocPersonal_teacher'=> 'required',
            'fileDocTeacher_teacher'=> 'required',
            'fk_id_matter' => 'required',
            'fk_id_vacancy' => 'required'
        ]);

        $user = Teacher::create([
            'name_teacher' => $request->name_teacher,
            'email' => $request->email,
            'dateBirth_teacher' => $request->dateBirth_teacher,
            'cpf_teacher'=> $request->cpf_teacher,
            'phone_teacher'=> $request->phone_teacher,
            'formation_teacher'=> $request->formation_teacher,
            'motivation_teacher'=> $request->motivation_teacher,
            'status_teacher'=> $request->status_teacher,
            'fileDocPersonal_teacher'=> $request->fileDocPersonal_teacher,
            'fileDocTeacher_teacher'=> $request->fileDocTeacher_teacher,
            'fk_id_matter' => $request->fk_id_matter,
            'fk_id_vacancy' => $request->fk_id_vacancy,
            'fk_id_teacher_user' => $user->id_teacherUser

        ]);



        event(new Registered($user));

        return response()->json([
            'message' => 'Currículo enviado com sucesso!'
        ], 201);
    }


    public function showId(string $publicId)
    {
        $teacher = Teacher::with(['user', 'vacancy', 'matter'])->where('public_id_teacher', $publicId)->first();

        if (!$teacher) {
            return response()->json(['erro' => 'Currículo não encontrado'], 404);
        }


        $response = [
            'id_teacher' => $teacher->id_teacher,
            'name_teacher' => $teacher->name_teacher,
            'email' => $teacher->email,
            'dateBirth_teacher' => $teacher->dateBirth_teacher,
            'cpf_teacher' => $teacher->cpf_teacher,
            'phone_teacher' => $teacher->phone_teacher,
            'formation_teacher' => $teacher->formation_teacher,
            'motivation_teacher' => $teacher->motivation_teacher,
            'status_teacher' => $teacher->status_teacher,
            'fileDocPersonal_teacher' => $teacher->fileDocPersonal_teacher,
            'fileDocTeacher_teacher' => $teacher->fileDocTeacher_teacher,


            'teacherUser' => [
                'name_teacherUser' => $teacher->user->name_teacherUser ?? null,
                'email' => $teacher->user->email ?? null,
            ],

            'vacancy' => $teacher->vacancy->title_vac ?? null,

            'matter' => $teacher->matter->name_matter ?? null,
        ];

        return response()->json([
            'teacher' => $response
        ]);
    }

    public function update(string $publicId, Request $request)
    {
        $teacherVacancy = Teacher::where('public_id_teacher', $publicId)->first();

        if (!$teacherVacancy) {
            return response()->json([
                'message' => 'Este currículo não existe.'
            ]);
        }

        $teacherVacancy->update($request->all());

        return response()->json([
            'message' => 'Currículo atualizado com sucesso!'
        ]);
    }







}
