<?php

namespace App\Http\Controllers\Receveur;

use App\Http\Controllers\Controller;
use App\Models\caisses;
use App\Models\sections;
use App\Models\tickets;
use Illuminate\Http\Request;

class CaisseController extends Controller
{
    public function create()
    {
        $caisseOuverte = caisses::where('user_id', auth()->id())
                                ->where('statut', 'ouverte')
                                ->exists();

        if ($caisseOuverte) {
            return redirect('/receveur/ticket')
                   ->with('info', 'Vous avez déjà une caisse ouverte.');
        }

        $sections = sections::with('lignes')->get();
        return view('receveur.caisse.ouvrir', compact('sections'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'montant_ouverture' => 'required|numeric|min:0',
            'section_id'        => 'required|exists:sections,id',
        ]);

        caisses::create([
            'user_id'           => auth()->id(),
            'section_id'        => $request->section_id,
            'montant_ouverture' => $request->montant_ouverture,
            'statut'            => 'ouverte',
            'opened_at'         => now(),
        ]);

        return redirect('/receveur/ticket')
               ->with('success', 'Caisse ouverte !');
    }

    public function cloture()
    {
        $caisse = caisses::where('user_id', auth()->id())
                         ->where('statut', 'ouverte')
                         ->firstOrFail();

        $total = tickets::where('caisse_id', $caisse->id)->sum('prix');

        $caisse->update([
            'statut'          => 'cloturee',
            'montant_cloture' => $total,
            'net'             => $total - $caisse->montant_ouverture,
            'closed_at'       => now(),
        ]);

        return redirect('/receveur/journal')
               ->with('success', 'Caisse clôturée ! Net : ' . number_format($total - $caisse->montant_ouverture, 0, ',', ' ') . ' FCFA');
    }
}