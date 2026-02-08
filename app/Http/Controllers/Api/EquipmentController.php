<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipment;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Afficher tous les equipemnts
        $equipments = Equipment::with(['supplier','stock'])->get();//Récupère tous les equipements avec leurs relations
        return response()->json($equipments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Créer un nouvel equipement
        $validated = $request->validate([
            'designation'=>'required|string',
            'code_interne'=>'required|string|unique:equipments',
            'categorie'=>'required|string',
            'categorie'=>'required|string',
            'marque'=>'required|string',
            'modele'=>'required|string',
            'localisation'=>'required|string',
            'date_acquisition'=>'required|date',
            'etat'=>'required|string',
            'prix_achat'=>'required|numeric',
            'suppliers_id'=>'required|exists:suppliers,id',
            'stock_id'=>'required|exists:stocks,id',//liste des équipements concernés
        ]);

        //creation de l'equipement
        $equipment = Equipment::create($validated);
        return response()->json($equipment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Afficher un equipement précis
        $equipment = Equipment::with(['supplier','stock'])->findOrFail($id);
        return response()->json($equipment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Mettre à jour un equipement
        $equipment = Equipment::findOrFail($id);
        $validated = $request->validate([
            'designation'=>'string',
            'etat'=>'string',
            'localisation'=>'string',
        ]);

        $equipment->update($validated);
        return response()->json($equipment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Supprimer un équipement
        $equipment = Equipment::findOrFail($id);
        $equipment->delete();
        return response()->json(['message' => 'Equipement supprimé avec succès']);

    }
}
