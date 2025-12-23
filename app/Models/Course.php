<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    //

    use HasFactory;

    protected $table = 'tb_course';
    protected $primaryKey = 'id_course';

    protected $hidden = ['id_course'];

    protected $fillable = [
        'title_course',
        'description_course',
        'duration_course',
        'image_course',
        'status_course',
        'fk_id_teacher',
        'fk_id_matter',
    ];

    public $timestamps = false;

    public function classCourse()
    {
        return $this->hasMany(ClassCourse::class, 'fk_id_course', 'id_course');
    }

    public function activityCourse()
    {
        return $this->hasMany(Activity::class, 'fk_id_course', 'id_course');
    }

    public function teacher(){
        return $this->belongsTo(Teacher::class, 'fk_id_teacher', 'id_teacher');
    }

    public function matter(){
        return $this->belongsTo(Matter::class, 'fk_id_matter', 'id_matter');
    }

    public function students()
    {
        return $this->belongsToMany(
            User::class,
            'rel_student_course',
            'fk_id_course',
            'fk_id_student',
            'id_course',
            'id'
        );
    }




    protected static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            if (empty($course->public_id_course)) {
                $course->public_id_course = (string) Str::uuid();
            }
        });
    }
}
