<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

//Point d'entrée
Route::get('/', function () {
    return redirect()->route('login');
});

//Routes publiques
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Routes protégées
Route::middleware('auth')->group(function () {
    
    // Route de redirection intelligente
    Route::get('/redirect-by-role', function () {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            return redirect()->route('students.index');
        }
        
        if ($user->role === 'etudiant') {
            return redirect()->route('dashboard');
        }
        
        // Fallback
        return redirect()->route('profile');
    })->name('redirect.by.role');
    
    // ROUTES ÉTUDIANT
    Route::middleware('isStudent')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');
        
    });
    
    // ROUTES ADMIN
    Route::middleware('isAdmin')->group(function () {
        // Gestion des étudiants
        Route::resource('students', StudentController::class);
        

    });
    
});

