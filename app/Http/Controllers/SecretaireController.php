<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class SecretaireController extends Controller
{
            public function __construct()
    {
        // Vérifie que l'utilisateur est bien secretaire, sinon renvoie une erreur 403
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'secretaire') {
                abort(403, 'Accès non autorisé.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        // On récupère TOUS les étudiants de la table 'students'
        // Nous chargeons la relation 'annee' (Année Scolaire) si elle est souvent utilisée.
        $students = Student::with('annee')->orderBy('nom')->get();

        // On retourne la vue située dans resources/views/secretaire/index.blade.php
        // en passant la collection d'étudiants.
        return view('secretary.index', compact('students'));
    }
}