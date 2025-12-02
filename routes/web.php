<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfController;
use App\Http\Controllers\SchoolYearController;
use App\Http\Controllers\SecretaireController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [UserController::class, 'create'])->name('register');
Route::post('/register', [UserController::class, 'store'])->name('register.post');

// Login
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['role:admin'])->group(function () {
    // Route sur le Personnel
    Route::post('/register', [UserController::class, 'ModalStore'])->name('register.user');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/export', [AdminController::class, 'exportExcel'])->name('admin.users.export');
    // Route sur les eleves
    // Afficher la liste des élèves
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    // Ajouter un élève
    Route::post('/students', [StudentController::class, 'store'])->name('store');
    // Modifier un élève
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('update');
    // Supprimer un élève
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('destroy');

    //Route sur l'annee

    Route::get('/school-years', [SchoolYearController::class, 'index'])->name('school_years.index');
    Route::post('/school-years', [SchoolYearController::class, 'store'])->name('school_years.store');
    Route::delete('/school-years/{school_year}', [SchoolYearController::class, 'destroy'])->name('school_years.destroy');

    //Route sur les module
    Route::resource('modules', ModuleController::class);
    //Route sur les Cours
    Route::resource('courses', CourseController::class);
    // Route pour l'index (affichage des cours regroupés)
    Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
    // Route pour afficher la liste des élèves d'un cours spécifique
    Route::get('/notes/{course}', [NoteController::class, 'showModuleGrades'])->name('notes.show');
    Route::get('notes/export-pdf/{module}', [NoteController::class, 'exportModulePdf'])->name('notes.export.pdf');
    // Route pour l'exportation Excel
    Route::get('notes/export-excel/{module}', [NoteController::class, 'exportModuleExcel'])->name('notes.export.excel');
    //3. NOUVELLE ROUTE : Export récapitulatif annuel (PDF)
    // Utilise l'objet SchoolYear pour exporter le relevé agrégé par module
    Route::get('notes/export/annee/recap/pdf/{schoolYear}', [NoteController::class, 'exportAnneeRecapPdf'])->name('notes.export_annee.recap.pdf');
    Route::resource('payments', PaymentController::class);

});

Route::middleware(['role:secretaire'])->group(function () {
    // routes secrétaire
    Route::get('secretaire/dashboard', [SecretaireController::class, 'index'])->name('secretary.index');
});

Route::middleware(['role:prof'])->group(function () {
    // routes prof
});

Route::middleware(['auth'])->group(function () {

    // Espace Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.index');

    // Espace Secrétaire
    Route::get('/secretaire/dashboard', [SecretaireController::class, 'index'])->name('secretaire.index');

    // Espace Prof
    Route::get('/prof/dashboard', [ProfController::class, 'index'])->name('prof.index');

});