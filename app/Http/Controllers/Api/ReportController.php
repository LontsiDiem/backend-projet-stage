<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Afficher tous les rapports
        $rapports = Report::all();
        return response()->json($rapports);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Générer un rapport
         $validated = $request->validate([
            'type_rapport'=> 'required|string',
            'periode'=>'required|string',
            'format'=>'required|string',
        ]);

        $rapports = Report::create($validated);
        //Ajouter la logique pour generer un pdf ou excel
        return response()->json(['message' => 'Rapport généré', 'rapport' => $rapports]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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

    //Générer un rapport



}
