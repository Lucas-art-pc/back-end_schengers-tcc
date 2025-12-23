<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Vacancy extends Model
{
    //
    use HasFactory;

    protected $table = 'tb_vacancies';
    protected $primaryKey = 'id_vac';
    protected $fillable = [
        'fk_id_matter',
        'title_vac',
        'description_vac',
        'requirements_vac',
        'benefits_vac',
        'status_vac',
    ];

    protected $hidden = [
        'id_vac'
    ];

    public $timestamps = false;

    public function matter(){
        return $this->belongsTo(Matter::class, 'fk_id_matter', 'id_matter');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'fk_id_teacher', 'id_teacher');
    }


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vacancy) {
            if (empty($vacancy->public_id_vac)) {
                $vacancy->public_id_vac = (string) Str::uuid();
            }
        });
    }





}
