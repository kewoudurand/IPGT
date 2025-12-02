<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course; // Assurez-vous d'avoir ce modèle
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\UsersExport;


class AdminController extends Controller
{
    public function __construct()
    {
        // Vérifie que l'utilisateur est bien admin, sinon renvoie une erreur 403
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'admin') {
                abort(403, 'Accès non autorisé.');
            }
            return $next($request);
        });
    }
    public function index(Request $request)
    {
        // 🔎 Récupération des filtres
        $search = $request->input('search');
        $role   = $request->input('role');

        // 🚀 Query des users
        $users = User::query()
            ->when($search, function ($query, $search) {
                $query->where('first_name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%");
            })
            ->when($role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('admin.index', compact('users'));
    }

        // 📌 Export en Excel
    public function exportExcel()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }

}