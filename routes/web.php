<?php
// ============================================
// 📁 web.php
// ============================================

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

Route::get('/', function () {
    return Auth::check()
        ? Redirect::route('dashboard')
        : Redirect::route('login');
});

// 🔹 Ruta manual de registro
Route::get('/register', function () {
    return Inertia::render('Auth/Register');
})->name('register');

// 🔹 Rutas protegidas
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard principal con estadísticas
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Gestión completa de alumnos
    Route::get('/alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
    Route::post('/alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
    Route::put('/alumnos/{alumno}', [AlumnoController::class, 'update'])->name('alumnos.update');
    Route::delete('/alumnos/{alumno}', [AlumnoController::class, 'destroy'])->name('alumnos.destroy');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';