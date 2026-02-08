<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Maintenance;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Afficher toutes les maintenances
        $maintenances = Maintenance::with('equipment')->get();
        return response()->json($maintenances);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //créer une maintenance
        $validated = $request->validate([
            'type'=>'required|string',
            'date'=>'required|date',
            'description'=>'required|string',
            'statut'=>'required|string',
            'equipment_id'=>'required|exists:equipments,id',
        ]);

        $maintenance = Maintenance::create($validated);
        return response()->json($maintenance, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Afficher une maintenance précise
        $maintenance = Maintenance::with('equipment')->findOrFail($id);
        return response()->json($maintenance);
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
