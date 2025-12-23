<?php

namespace App\Http\Controllers\Matter;

use App\Http\Controllers\Controller;
use App\Models\Matter;
use Illuminate\Http\Request;

class MatterController extends Controller
{
    //

    public function store(Request $request){

       $request->validate([
           'name_matter' => ['required', 'string', 'max:255'],
           'description_matter' => ['required', 'string'],
       ]);

       Matter::create([
          'name_matter' => $request->name_matter,
          'description_matter' => $request->description_matter
       ]);

        return response()->json([
            'message' => 'Matéria cadastrada com sucesso!',
        ], 200);

    }
}
