<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewProfCredentials;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
Use Exception;


class UserController extends Controller
{
    public function __construct()
    {
        //$this->middleware('auth');
        //$this->middleware('role:admin');
    }

    public function index()
    {
        $users = User::paginate(20);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.register');
    }

    public function store(Request $request)
    {
        
            
        $data = $request->validate([
            'frist_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:admin,secretaire,prof',
        ]);

        try {
        // 2. Logique de mot de passe
        if (empty($data['password'])) {
            $plainPassword = Str::random(10);
            $data['password'] = $plainPassword;
        } else {
            $plainPassword = $data['password'];
        }

        // Hash du mot de passe pour la DB
        $data['password'] = Hash::make($data['password']);
        //dd($request->all());

        // 3. Création en base de données
        // C'est ici que l'erreur SQL se produisait
        $user = User::create($data);

        // 4. Envoi d'email (si prof)
        if ($user->role === 'prof') {
            // Attention: assurez-vous que votre classe NewProfCredentials existe
            Mail::to($user->email)->send(new NewProfCredentials($user, $plainPassword));
        }

        // Succès
        return redirect()->route('.login')->with('success', 'Utilisateur créé avec succès.');

        } catch (Exception $e) {
            // En cas d'erreur (Base de données, Mail, etc.)
            
            // On note l'erreur technique dans les logs (storage/logs/laravel.log)
            Log::error("Erreur lors de l'inscription : " . $e->getMessage());

            // On renvoie l'utilisateur sur le formulaire avec les anciennes données (withInput)
            // et un message d'erreur global
            return back()->withInput()->with('error', "Une erreur est survenue : " . $e->getMessage());
        }
    }

    public function modalStore(Request $request)
    {
        
            
        $data = $request->validate([
            'frist_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:admin,secretaire,prof',
        ]);

        try {
        // 2. Logique de mot de passe
        if (empty($data['password'])) {
            $plainPassword = Str::random(10);
            $data['password'] = $plainPassword;
        } else {
            $plainPassword = $data['password'];
        }

        // Hash du mot de passe pour la DB
        $data['password'] = Hash::make($data['password']);
        //dd($request->all());

        // 3. Création en base de données
        // C'est ici que l'erreur SQL se produisait
        $user = User::create($data);

        // 4. Envoi d'email (si prof)
        if ($user->role === 'prof') {
            // Attention: assurez-vous que votre classe NewProfCredentials existe
            Mail::to($user->email)->send(new NewProfCredentials($user, $plainPassword));
        }

        // Succès
        return back()->with('success', 'Utilisateur cree.');
        } catch (Exception $e) {
            // En cas d'erreur (Base de données, Mail, etc.)
            
            // On note l'erreur technique dans les logs (storage/logs/laravel.log)
            Log::error("Erreur lors de l'inscription : " . $e->getMessage());

            // On renvoie l'utilisateur sur le formulaire avec les anciennes données (withInput)
            // et un message d'erreur global
            return back()->withInput()->with('error', "Une erreur est survenue : " . $e->getMessage());
        }
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
       $data = $request->validate([
            'frist_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required','email', Rule::unique('users','email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin','secretaire','prof'])],
            'password' => 'nullable|string|min:6|confirmed'
        ]);

        if (!empty($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return back()->with('success', 'Utilisateur modifié.');
    }

    public function destroy(User $user)
    {
        if(auth()->id() === $user->id) {
            return back()->withErrors('Vous ne pouvez pas supprimer votre propre compte.');
        }
        $user->delete();
        return back()->with('success', 'Utilisateur supprime.');
    }
}
