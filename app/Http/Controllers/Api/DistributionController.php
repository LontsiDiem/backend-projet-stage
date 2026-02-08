<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Movement;

class DistributionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Afficher tous les mouvements
        $movements = Movement::with(['user','equipments'])->get();
        return response()->json($movements);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //créer un mouvement(entrée/sortie/retour)
        $validated = $request->validate([
            'type'=>'required|string',//entréé,sprtie,retour
            'date_heure'=>'required|date',
            'destination'=>'required|string',
            'users_id'=>'required|exists:users,id',
            'equipments'=>'required|array',//liste des équipements concernés
        ]);

        //creation du mouvement
        $movement = Movement::create($validated);

        //association des equipements au mouvement
        $movement->equipments()->attach($validated['equipments']);
        return response()->json($movement, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Afficher un mouvement précis
        $movement = Movement::with(['user','equipments'])->findOrFail($id);
        return response()->json($movement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
