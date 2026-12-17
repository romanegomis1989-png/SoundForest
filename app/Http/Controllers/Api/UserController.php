<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\UserResource;
use Exception;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::All();
        //return response()->json($users);

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        try {
        // Validation des données en entrée
        $valide = $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'pseudo' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255'
        ]);
        

        User::create($valide);

        return response()->json(['message' => "L'utilisateur '$request->name' a bien été créé"], 201);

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
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation des données en entrée
        $valide = $request->validate([
            'name' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'pseudo' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255'
        ]);

        $user = User::findOrFail($id);
        $user->update($valide);

        return response()->json(['message' => "L'utilisateur '$user->name' a été mis à jour"]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();   

        return response()->json(['message' => "L'utilisateur '$user->name' a été supprimé"]);
    }
}
