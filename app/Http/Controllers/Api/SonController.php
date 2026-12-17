<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Son;
use App\Http\Resources\SonResource;
use Exception;

class SonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sons = Son::All();
        //return response()->json($sons);

        return SonResource::collection($sons);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
        // Validation des données en entrée
        $valide = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'string|max:255',
            'url' => 'required|string|max:255',
            'format' => 'required|string|max:255',
            'duree' => 'nullable|integer|min:0',
            'style_id' => 'required|integer',
            'ambiance_id' => 'required|integer',
            'user_id' => 'required|integer'
        ]);
        

        Son::create($valide);

        return response()->json(['message' => "Le son '$request->nom' a bien été créé"], 201);

        }
        catch (Exception $e) {
            return response()->json(['erreur' => $e->getMessage()]);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $son = Son::findOrFail($id);
        return response()->json($son);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation des données en entrée
        $valide = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'string|max:255',
            'url' => 'required|string|max:255',
            'format' => 'required|string|max:255',
            'duree' => 'nullable|integer|min:0',
            'style_id' => 'required|integer',
            'ambiance_id' => 'required|integer',
            'user_id' => 'required|integer'
        ]);

        $son = Son::findOrFail($id);
        $son->update($valide);

        return response()->json(['message' => "Le son '$son->nom' a été mis à jour"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $son = Son::findOrFail($id);
        $son->delete();   

        return response()->json(['message' => "Le son '$son->nom' a été supprimé"]);
    }
}
