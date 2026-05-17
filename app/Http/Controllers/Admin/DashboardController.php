<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\caisses;
use App\Models\tickets;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Période sélectionnée (jour par défaut)
        $periode = $request->get('periode', 'jour');

        // Définir les dates selon la période
        switch ($periode) {
            case 'semaine':
                $dateDebut = now()->startOfWeek();
                $dateFin   = now()->endOfWeek();
                break;
            case 'mois':
                $dateDebut = now()->startOfMonth();
                $dateFin   = now()->endOfMonth();
                break;
            default: // jour
                $dateDebut = now()->startOfDay();
                $dateFin   = now()->endOfDay();
                break;
        }

        // Stats par receveur
        $receveurs = User::where('role', 'receveur')
            ->with(['caisses' => function ($q) use ($dateDebut, $dateFin) {
                $q->whereBetween('opened_at', [$dateDebut, $dateFin])
                  ->with('tickets');
            }])
            ->get()
            ->map(function ($receveur) {
                $totalVendu = $receveur->caisses->sum(function ($caisse) {
                    return $caisse->tickets->sum('prix');
                });
                $totalOuverture = $receveur->caisses->sum('montant_ouverture');
                $receveur->total_vendu    = $totalVendu;
                $receveur->total_ouverture = $totalOuverture;
                $receveur->net            = $totalVendu - $totalOuverture;
                $receveur->nb_tickets     = $receveur->caisses->sum(function ($caisse) {
                    return $caisse->tickets->count();
                });
                $receveur->nb_caisses = $receveur->caisses->count();
                return $receveur;
            });

        // Totaux généraux
        $totalGeneral  = $receveurs->sum('total_vendu');
        $netGeneral    = $receveurs->sum('net');
        $totalTickets  = $receveurs->sum('nb_tickets');

        return view('admin.dashboard', compact(
            'receveurs',
            'totalGeneral',
            'netGeneral',
            'totalTickets',
            'periode'
        ));
    }
}