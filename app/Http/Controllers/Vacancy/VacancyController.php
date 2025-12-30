<?php

namespace App\Http\Controllers\Vacancy;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use function Pest\Laravel\json;

class VacancyController extends Controller
{
    //

    public function store(Request $request)
    {
        $request->validate([
            'fk_id_matter' => 'required',
            'title_vac' => 'required|min:10',
            'description_vac' => 'required|min:10',
            'requirements_vac' => 'required',
            'benefits_vac' => 'required',
            'status_vac' => 'required',
        ]);

        $vacancy = Vacancy::create([
            'fk_id_matter' => $request->fk_id_matter,
            'title_vac' => $request->title_vac,
            'description_vac' => $request->description_vac,
            'requirements_vac' => $request->requirements_vac,
            'benefits_vac' => $request->benefits_vac,
            'status_vac' => $request->status_vac,
        ]);

        // Carregar a matéria
        $vacancy->load('matter');

        // Substituir o ID pela matéria
        $vacancy->matter_name = $vacancy->matter->name_matter;
        unset($vacancy->fk_id_matter);
        unset($vacancy->matter);

        return response()->json([
            'message' => 'Vaga cadastrada com sucesso',
            'vaga' => $vacancy
        ]);
    }

    public function showAll()
    {
        $vacancies = Vacancy::with('matter:id_matter,name_matter')->get();

        if ($vacancies->isEmpty()) {
            return response()->json([
                'message' => 'Nenhuma vaga encontrada'
            ], 404);
        }

        $vacancies->transform(function ($vacancy) {
            $vacancy->matter = $vacancy->matter->name_matter ?? null;
            return $vacancy;
        });

        return response()->json([
            'vacancies' => $vacancies
        ], 200);
    }

    public function update(Request $request, string $publicId)
    {
        $vacancy = Vacancy::where('public_id_vac', $publicId);

        if (!$vacancy) {
            return response()->json([
                'message' => 'Essa vaga não existe'
            ]);
        }

        $vacancy->update($request->all());

        return response()->json([
            'message' => 'Vaga atualizada com sucesso'
        ]);
    }

    public function showId(string $publicId)
    {

        $vacancy = Vacancy::where('public_id_vac', $publicId)->first();

        if (!$vacancy) {
            return response()->json([
                'message' => 'Essa vaga não existe'
            ], 404);
        }


        return response()->json([
            'vacancy' => $vacancy
        ], 200);
    }



}
