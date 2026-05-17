<?php

namespace App\Http\Controllers\Receveur;

use App\Http\Controllers\Controller;
use App\Models\caisses;
use App\Models\sections;
use App\Models\tickets;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $caisse = caisses::where('user_id', auth()->id())
                         ->where('statut', 'ouverte')
                         ->with('section.lignes')
                         ->first();

        if (!$caisse) {
            return redirect('/receveur/caisse/ouvrir')
                   ->with('info', "Ouvrez votre caisse d'abord.");
        }

        // ← uniquement la section de la caisse ouverte
        $section = $caisse->section;

        $ticketsJour = tickets::where('caisse_id', $caisse->id)
                              ->with('sections')
                              ->latest()
                              ->get();

        $totalVendu = $ticketsJour->sum('prix');
        $net        = $totalVendu - $caisse->montant_ouverture;
        $nbTickets  = $ticketsJour->count();

        return view('receveur.ticket.vendre', compact(
            'section',      // ← une seule section
            'caisse',
            'ticketsJour',
            'totalVendu',
            'net',
            'nbTickets'
        ));
    }

    public function store(Request $request)
    {
        $caisse = caisses::where('user_id', auth()->id())
                         ->where('statut', 'ouverte')
                         ->firstOrFail();

        // Sécurité — vérifier que la section appartient bien à la caisse
        if ($caisse->section_id !== (int) $request->section_id) {
            return back()->with('error', 'Section non autorisée.');
        }

        $section = sections::findOrFail($caisse->section_id);

        tickets::create([
            'caisse_id'  => $caisse->id,
            'section_id' => $section->id,
            'prix'       => $section->prix,
        ]);

        return back()->with('success', 'Ticket émis — ' . number_format($section->prix, 0, ',', ' ') . ' FCFA');
    }
}