<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\lignes;
use App\Models\vehicules;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicules=vehicules::with('lignes')->get();
        return view('admin.vehicules.index', compact('vehicules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lignes = lignes::all();
        return view('admin.vehicules.create', compact('lignes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'immatriculation'=> 'required|unique:vehicules',
            'capacite'=> 'required|integer',
            'etat'=> 'required',
            'ligne_id'=>'nullable|exists:lignes,id',
        ]);
        vehicules::create($request->all());
        return redirect('/admin/vehicules')->with('success','Véhicule ajouté!');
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
    public function edit(vehicules $vehicules)
    {
        $lignes = lignes::all();
        return view('admin.vehicules.edit',compact('vehicules','lignes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, vehicules $vehicules)
    {
        $request->validate([
            'immatriculation'=> 'required|unique:vehicules,immatriculation,'.$vehicules->id,
              'capacite'           =>'required|integer',
                         'etat'   =>'required',
        ]);
        $vehicules->update($request->all());
        return redirect('/admin/vehicules')->with('success','Véhicule modifié !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vehicules->delete();
        return redirect('/admin/vehicules')->with('success', 'Véhicule supprimé !');
    }
}
