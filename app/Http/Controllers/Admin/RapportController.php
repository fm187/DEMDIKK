<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\lignes;
use App\Models\tickets;
use Illuminate\Http\Request;

class RapportController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'jour');

        switch ($periode) {
            case 'semaine':
                $dateDebut = now()->startOfWeek();
                $dateFin   = now()->endOfWeek();
                break;
            case 'mois':
                $dateDebut = now()->startOfMonth();
                $dateFin   = now()->endOfMonth();
                break;
            default:
                $dateDebut = now()->startOfDay();
                $dateFin   = now()->endOfDay();
                break;
        }

        $lignes = lignes::with(['sections' => function ($q) use ($dateDebut, $dateFin) {
            $q->with(['tickets' => function ($q) use ($dateDebut, $dateFin) {
                $q->whereBetween('created_at', [$dateDebut, $dateFin]);
            }]);
        }])->get()->map(function ($ligne) {
            $totalTickets  = $ligne->sections->sum(fn($s) => $s->tickets->count());
            $totalRecettes = $ligne->sections->sum(fn($s) => $s->tickets->sum('prix'));

            $ligne->total_tickets  = $totalTickets;
            $ligne->total_recettes = $totalRecettes;

            // Détail par section
            $ligne->sections->each(function ($section) {
                $section->nb_tickets     = $section->tickets->count();
                $section->total_section  = $section->tickets->sum('prix');
            });

            return $ligne;
        });

        $totalGeneral = $lignes->sum('total_recettes');
        $totalTickets = $lignes->sum('total_tickets');

        return view('admin.rapports.index', compact(
            'lignes',
            'totalGeneral',
            'totalTickets',
            'periode'
        ));
    }
}