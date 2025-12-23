<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    //

    protected $table = 'tb_alternative';
    protected $primaryKey = 'id_alternative';

    protected $fillable = [
        'title_alternative',
        'text_alternative',
        'correct_alternative',
        'fk_id_activity',
    ];

    protected $hidden = [
        'id_alternative',
        'fk_id_activity',
    ];

    public $timestamps = false;


    public function activity()
    {
        return $this->belongsTo(Activity::class, 'fk_id_activity', 'id_activity');
    }

}
