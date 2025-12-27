<?php

namespace App\Http\Controllers\Etudiant;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $etudiant = $user->etudiant;

        return view('etudiants.dashboard', compact('user','etudiant'));
    }
}
