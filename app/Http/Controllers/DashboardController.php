<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    /** Redirige vers le bon tableau de bord selon le rôle. */
    public function index(): RedirectResponse
    {
        return redirect()->route(auth()->user()->dashboardRoute());
    }
}
