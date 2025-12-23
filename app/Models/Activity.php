<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Activity extends Model
{
    //

    public $table = 'tb_activity';

    protected $primaryKey = 'id_activity';

    protected $fillable = [
        'title_activity',
        'description_activity',
        'question_activity',
        'status_activity',
        'fk_id_course',
    ];

    public $timestamps = false;

    protected $hidden =
        [
            'id_activity',
            'fk_id_course',
        ];

    public function alternatives()
    {
        return $this->hasMany(Alternative::class, 'fk_id_activity', 'id_activity');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'fk_id_course', 'id_course');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($activity) {
            if (empty($activity->public_id_activity)) {
                $activity->public_id_activity = (string) Str::uuid();
            }
        });
    }


}
