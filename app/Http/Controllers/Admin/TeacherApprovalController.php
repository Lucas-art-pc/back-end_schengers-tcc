<?php

namespace App\Http\Controllers\Admin;

use App\Events\TeacherApproved;
use App\Http\Controllers\Controller;
use App\Mail\TeacherApprovedMail;
use App\Models\Teacher;
use Illuminate\Support\Facades\Mail;

class TeacherApprovalController extends Controller
{
    //
        public function approve(string $public_id)
        {
            $teacher = Teacher::where('public_id_teacher', $public_id)->first();

            if (!$teacher) {
                return response()->json([
                    'message' => 'Professor não encontrado.'
                ], 404);
            }

            $teacher->update([
                'status_teacher' => 'aprovado',
                'approved_at' => now()
            ]);

            Mail::to($teacher->email)
                ->queue(new TeacherApprovedMail($teacher));

            return response()->json([
                'message' => 'Professor aprovado e e-mail enviado.'
            ]);
        }

    public function reject(string $public_id)
    {
        $teacher = Teacher::where('public_id_teacher', $public_id)->first();

        if (!$teacher) {
            return response()->json([
                'message' => 'Professor não encontrado.'
            ], 404);
        }

        $teacher->update([
            'status_teacher' => 'invalido'
        ]);

        return response()->json([
            'message' => 'Currículo recusado.'
        ]);
    }


}
