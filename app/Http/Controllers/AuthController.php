<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('login');
    }

    // Traitement de la connexion
   public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'etudiant') {
            return redirect()->route('dashboard');
        }

        if ($user->role === 'admin') {
            return redirect()->route('students.index');
        }

        // fallback si rôle inconnu
        Auth::logout();
        return redirect()->route('login')
            ->withErrors(['role' => 'Rôle non autorisé']);
    }

    return back()->withErrors([
        'email' => 'Email ou mot de passe incorrect.'
    ]);
}


    // Afficher le formulaire d’inscription
    public function showRegister()
    {
        return view('register');
    }

    // Traitement de l’inscription
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = Utilisateur::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // auto-hash via casts()
            'role' => 'etudiant'
        ]);

        Auth::login($user);

        return redirect()->route('login');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
