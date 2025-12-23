<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ClassCourse extends Model
{
    //

    protected $table = 'tb_class';
    protected $primaryKey = 'id_class';
    public $timestamps = false;
    protected $fillable = [
        'title_class',
        'file_class',
        'description_class',
        'duration_class',
        'status_class',
        'fk_id_course',
    ];

    protected $hidden =
        [
            'id_class',
            'fk_id_course',

        ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'fk_id_course', 'id_course');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($classCourse) {
            if (empty($classCourse->public_id_class)) {
                $classCourse->public_id_class = (string) Str::uuid();
            }
        });
    }
}
