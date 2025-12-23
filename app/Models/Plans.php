<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plans extends Model
{
    //

    use HasFactory;

    protected $table = 'tb_plans';
    protected $primaryKey = 'id_plan';

    protected $fillable = [
        'id_plan',
        'name_plan',
        'slug_plan',
        'price_plan',
    ];




}
