<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class TeacherUser extends Authenticatable
{
    //

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'tb_teacherUser';

    protected $primaryKey = 'id_teacherUser';
    protected $fillable = [
      'name_teacherUser',
      'email',
      'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'fk_id_teacher_user', 'id_teacherUser');
    }



}
