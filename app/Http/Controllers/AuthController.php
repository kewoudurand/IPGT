<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('users.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // On récupère l'utilisateur connecté pour vérifier son rôle
            $user = Auth::user();

            // --- Règle Spécifique : Prof sans cours ---
            if ($user->role === 'prof' && !$user->courses()->exists()) {
                Auth::logout();
                return back()->withInput(['email' => $request->email])
                            ->withErrors([
                                'email' => 'Votre compte est créé, mais vous n\'avez pas encore de cours attribués.'
                            ]);
            }


            // --- Redirection selon le Rôle ---
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.index');
                    
                case 'secretaire':
                    return redirect()->route('secretary.dashboard');
                    
                case 'prof':
                    return redirect()->route('teacher.index');
                    
                default:
                    // Cas de secours (si un rôle inconnu apparaît)
                    return redirect()->route('login')->with('error', 'Rôle non reconnu.');
            }
        }

        // Échec de connexion
        return back()->withInput($request->only('email', 'remember'))
                    ->withErrors([
                        'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
                    ]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
