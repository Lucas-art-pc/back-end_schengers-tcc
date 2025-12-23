<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAnswer extends Model
{
    //

    protected $table = 'tb_student_answer';
    protected $primaryKey = 'id_student_answer';

    public $timestamps = false;

    protected $fillable = [
        'fk_id_student',
        'fk_id_activity',
        'fk_id_alternative',
        'answered_at'
    ];

    public function alternative()
    {
        return $this->belongsTo(
            Alternative::class,
            'fk_id_alternative',
            'id_alternative'
        );
    }

    public function activity()
    {
        return $this->belongsTo(
            Activity::class,
            'fk_id_activity',
            'id_activity'
        );
    }
}
