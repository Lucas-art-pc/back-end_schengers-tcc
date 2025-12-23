<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class Teacher extends Authenticatable
{
    //

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    //

    protected $table = 'tb_teacher_vacancy';

    protected $primaryKey = 'id_teacher';

    protected $fillable = [
        'name_teacher',
        'email',
        'dateBirth_teacher',
        'cpf_teacher',
        'phone_teacher',
        'formation_teacher',
        'motivation_teacher',
        'status_teacher',
        'fileDocPersonal_teacher',
        'fileDocTeacher_teacher',
        'fk_id_matter',
        'fk_id_vacancy',
        'fk_id_teacher_user'
    ];

    public $timestamps = false;

    public function user()
    {
        return $this->belongsTo(
            TeacherUser::class,
            'fk_id_teacher_user',
            'id_teacherUser'
        );
    }


    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class, 'fk_id_vacancy', 'id_vac');
    }

    public function matter()
    {
        return $this->belongsTo(Matter::class, 'fk_id_matter', 'id_matter');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($teacher) {
            if (empty($teacher->public_id_teacher)) {
                $teacher->public_id_teacher = (string) Str::uuid();
            }
        });
    }
}
