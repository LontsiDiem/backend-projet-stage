<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //afficher tous les stocks
        $stocks = Stock::all();//recupère tous les stocks depuis la bd
        return response()->json($stocks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //creer un nouveau stock
        $validated = $request->validate([//Validation des données  recues
          'quantite_disponible'=>'required|integer',
          'seuil_alerte'=>'required|integer',  
        ]);

        //creation du stock
        $stock = Stock::create($validated);
        return response()->json($stock, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Afficher un stock précis
        $stock = Stock::findOrFail($id);
        return response()->json($stock);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Mettre à jour un stock
        $stock = Stock::findOrFail($id);
        $validated = $request->validate([
            'quantite_disponible'=>'integer',
            'seuil_alerte'=>'integer',
        ]);

        $stock->update($validated);
        return response()->json($stock);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //supprimer un stock
        $stock = Stock::findOrFail($id);
        $stock->delete();
        return response()->json(['message' =>'Stock supprimé avec succès']);

    }
}
