<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\lignes;

class LigneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lignes = lignes::with('sections','vehicules')->get();
        return view('admin.lignes.index', compact('lignes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.lignes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'=>'required',
            'ville_depart'=>'required',
            'ville_arrivee'=>'required',
        ]);
        lignes::create($request->all());
        return redirect('/admin/lignes')->with('success','Ligne crée !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(lignes $lignes)
    {
        return view('admin.lignes.edit', compact('lignes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, lignes $lignes)
    {
        $lignes->update($request->all());
        return redirect('/admin/lignes')->with('success', 'Ligne modifiée !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(lignes $lignes)
    {
        $ligne->delete();
        return redirect('/admin/lignes')->with('success', 'Ligne supprimée !');
    }
}
