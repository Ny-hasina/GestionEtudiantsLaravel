<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur; // Modifiez ceci si nécessaire
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // Liste des étudiants
    public function index()
    {
        $students = Utilisateur::where('role', 'etudiant')->get();
        return view('students.index', compact('students'));
    }

    // Formulaire création
    public function create()
    {
        return view('students.create');
    }

    // Enregistrer un étudiant
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email', 
            'password' => 'required|min:8'
        ]);

        // Debug: voir ce qui est reçu
        \Log::info('Création étudiant', $request->all());

        try {
            $student = Utilisateur::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), 
                'role' => 'etudiant'
            ]);

            \Log::info('Étudiant créé avec ID: ' . $student->id);

            return redirect()->route('students.index')
                             ->with('success', 'Étudiant ajouté avec succès');

        } catch (\Exception $e) {
            \Log::error('Erreur création étudiant: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Erreur: ' . $e->getMessage()]);
        }
    }

    // Formulaire édition
    public function edit($id)
    {
        $student = Utilisateur::findOrFail($id);
        
        // sécurité : vérifier que c’est bien un étudiant
        if ($student->role !== 'etudiant') {
            abort(404);
        }

        return view('students.edit', compact('student'));
    }

    // Mise à jour
    public function update(Request $request, $id)
    {
        $student = Utilisateur::findOrFail($id);
        
        if ($student->role !== 'etudiant') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $student->id,
            'password' => 'nullable|min:8'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Mettre à jour le mot de passe seulement si fourni
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $student->update($data);

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant modifié avec succès');
    }

    // Suppression
    public function destroy($id)
    {
        $student = Utilisateur::findOrFail($id);
        
        if ($student->role !== 'etudiant') {
            abort(404);
        }

        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Étudiant supprimé avec succès');
    }
}