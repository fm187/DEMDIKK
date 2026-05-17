<?php

namespace App\Http\Controllers\Receveur;

use App\Http\Controllers\Controller;
use App\Models\caisses;

class JournalController extends Controller
{
    public function index()
    {
        $caisses = caisses::where('user_id', auth()->id())
                          ->whereDate('opened_at', today())
                          ->with(['tickets.sections', 'section'])
                          ->latest()
                          ->get();

        $totalJour    = $caisses->sum(fn($c) => $c->tickets->sum('prix'));
        $totalTickets = $caisses->sum(fn($c) => $c->tickets->count());

        return view('receveur.journal.index', compact(
            'caisses',
            'totalJour',
            'totalTickets'
        ));
    }
}