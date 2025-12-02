<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfController extends Controller
{
        public function __construct()
    {
        // Vérifie que l'utilisateur est bien prof, sinon renvoie une erreur 403
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'prof') {
                abort(403, 'Accès non autorisé.');
            }
            return $next($request);
        });
    }
    public function index()
    {
        // On récupère le prof connecté
        $user = Auth::user();

        // On charge ses cours (avec la relation définie dans le modèle User)
        // Eager loading ('with') est conseillé si vous voulez charger les étudiants de chaque cours aussi
        $myCourses = $user->courses; 

        // On retourne la vue située dans resources/views/prof/index.blade.php
        return view('prof.index', compact('user', 'myCourses'));
    }
}