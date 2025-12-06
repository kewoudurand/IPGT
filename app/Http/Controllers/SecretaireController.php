<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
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
        $students = Student::with('annee')->orderBy('nom')->paginate(10);

        // Récupérer toutes les années scolaires
        $schoolYears = SchoolYear::orderBy('nom')->paginate(10);

        return view('secretary.index', compact('students', 'schoolYears'));
    }

    public function listProfessors()
    {
        // On récupère tous les utilisateurs ayant le rôle "prof"
        $users = User::where('role', 'prof')
                            ->orderBy('last_name')
                            ->paginate(10);

        return view('secretary.professors', compact('users'));
    }

}