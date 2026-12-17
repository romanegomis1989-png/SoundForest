<?php

namespace App\Http\Controllers;
use App\Models\Ambiance;
use Illuminate\Http\Request;

class AmbianceController extends Controller
{
    public function index(Request $request)
    {
        $ambiances = Ambiance::query()
            ->orderBy('nom')
            ->get(['id', 'nom', 'description']);

        return view('ambiances', compact('ambiances'));
    }

    public function ajouter()
    {
        return view('ajouter-ambiance');
    }

    public function enregistrer(Request $request)
    {
        Ambiance::create($request->only('nom', 'description'));

        return redirect()->route('ambiances.index');
    }

    public function modifier(Ambiance $ambiance)
    {
        return view('modifier-ambiance', compact('ambiance'));
    }

    public function mettreAJour(Request $request, Ambiance $ambiance)
    {
        $ambiance->update($request->only('nom', 'description'));

        return redirect()->route('ambiances.index');
    }

    public function supprimer(Ambiance $ambiance)
    {
        return view('supprimer-ambiance', compact('ambiance'));
    }

    public function effacer(Ambiance $ambiance)
    {
        $ambiance->delete();

        return redirect()->route('ambiances.index');
    }
}