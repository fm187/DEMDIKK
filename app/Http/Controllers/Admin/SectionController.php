<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\sections;
use App\Models\lignes;
class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sections = sections::with('lignes')->get();
        return view('admin.sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lignes = lignes::all();
        return view('admin.sections.create', compact('lignes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'ligne_id'    => 'required|exists:lignes,id',
            'nom'         => 'required',
            'prix'        => 'required|numeric|min:0',
            'description' => 'nullable',
        ]);

        sections::create($request->all());
        return redirect('/admin/sections')->with('success', 'Section créée !');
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
        $lignes = lignes::all();
        return view('admin.sections.edit', compact('sections', 'lignes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, sections $sections)
    {
        $sections->update($request->all());
        return redirect('/admin/sections')->with('success', 'Section modifiée !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(sections $sections)
    {
        $sections->delete();
        return redirect('/admin/sections')->with('success', 'Section supprimée !');
    }
}
