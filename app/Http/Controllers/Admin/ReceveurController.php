<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;   // ← ajouter cette ligne
use Illuminate\Support\Str;

class ReceveurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $receveurs = User::where('role', 'receveur')->with('caisses')->get();
        return view('admin.receveurs.index', compact('receveurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.receveurs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users',
        ]);

        // Mot de passe généré automatiquement
        $motDePasse = Str::random(8);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($motDePasse),
            'role'     => 'receveur',
        ]);

        // On affiche le mot de passe une seule fois
        return redirect('/admin/receveurs/create')
               ->with('success', 'Compte créé ! Mot de passe : ' . $request->email .'Mot de passe : '. $motDePasse);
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
    public function edit(string $id)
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
        $receveur = User::findOrFail($id);
        $receveur->delete();
        return redirect('/admin/receveurs')->with('success', 'Receveur supprimé !');
    }
}
