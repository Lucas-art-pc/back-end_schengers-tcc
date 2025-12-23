<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matter extends Model
{
    //

    protected $table = "tb_matter";

    protected $primaryKey = "id_matter";

    protected $fillable = [
        'id_matter',
        'name_matter',
        'description_matter'
    ];

    protected $hidden = [
        'id_matter'
    ];

    public $timestamps = false;

}
