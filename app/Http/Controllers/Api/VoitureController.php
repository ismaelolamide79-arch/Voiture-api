<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Voiture;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VoitureController extends Controller
{
    // GET /api/voitures
    public function index()
    {
        $voitures = Voiture::orderBy('id', 'desc')->get();

        return response()->json($voitures, Response::HTTP_OK);
    }

    // POST /api/voitures
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'marque' => 'required|string|max:255',
            'vitesse' => 'required|integer|min:0',
        ]);

        $voiture = Voiture::create($validated);

        return response()->json($voiture, Response::HTTP_CREATED);
    }

    // GET /api/voitures/{id}
    public function show(Voiture $voiture)
    {
        return response()->json($voiture, Response::HTTP_OK);
    }

    // PUT/PATCH /api/voitures/{id}
    public function update(Request $request, Voiture $voiture)
    {
        $validated = $request->validate([
            'marque' => 'sometimes|required|string|max:255',
            'vitesse' => 'sometimes|required|integer|min:0',
        ]);

        $voiture->update($validated);

        return response()->json($voiture, Response::HTTP_OK);
    }

    // DELETE /api/voitures/{id}
    public function destroy(Voiture $voiture)
    {
        $voiture->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}