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

Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        // Utilisateurs
        Route::post('/register', [UserController::class, 'ModalStore'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/users', [AdminController::class, 'index'])->name('index');

        // Export
        Route::get('/users/export', [AdminController::class, 'exportExcel'])->name('users.export');

        // Élèves
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::get('/releve', [StudentController::class, 'indexReleve'])->name('students.indexReleve');
        Route::get('/students/{student}/releve', [StudentController::class, 'showReleve'])->name('students.releve');
        Route::get('/admin/students/{student}/releve/pdf', [StudentController::class, 'relevePdf'])->name('students.releve.pdf');


        // Années scolaires
        Route::get('/school-years', [SchoolYearController::class, 'index'])->name('school_years.index');
        Route::post('/school-years', [SchoolYearController::class, 'store'])->name('school_years.store');
        Route::delete('/school-years/{school_year}', [SchoolYearController::class, 'destroy'])->name('school_years.destroy');

        // Modules / Cours
        Route::resource('modules', ModuleController::class);
        Route::resource('courses', CourseController::class);

        // Notes
        Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
        Route::get('/notes/{course}', [NoteController::class, 'showModuleGrades'])->name('notes.show');
        Route::get('/notes/export-pdf/{module}', [NoteController::class, 'exportModulePdf'])->name('notes.pdf');
        Route::get('/notes/export-excel/{module}', [NoteController::class, 'exportModuleExcel'])->name('notes.excel');
        Route::get('/notes/export/annee/recap/pdf/{schoolYear}', [NoteController::class, 'exportAnneeRecapPdf'])->name('notes.annee_recap');

        // Paiements
        Route::resource('payments', PaymentController::class)->except(['show']);
        Route::get('/payments/recap', [PaymentController::class, 'recap'])->name('payments.recap');
        Route::get('/payments/pdf', [PaymentController::class, 'exportPdf'])->name('payments.pdf');

        

});


Route::middleware(['role:secretaire'])->prefix('secretaire')->name('secretary.')->group(function () {

        Route::get('/dashboard', [SecretaireController::class, 'index'])->name('dashboard');
        Route::post('/register', [UserController::class, 'ModalStore'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Professeurs
        Route::get('/professeurs', [SecretaireController::class, 'listProfessors'])->name('professors');

        // Élèves
        Route::get('/students', [StudentController::class, 'index'])->name('index');
        Route::post('/students', [StudentController::class, 'store'])->name('store');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('destroy');

        // Années scolaires
        Route::get('/school-years', [SchoolYearController::class, 'index'])->name('school_years.index');

        // Modules / Cours
        Route::resource('modules', ModuleController::class);
        Route::resource('courses', CourseController::class);

        // Notes
        Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
        Route::get('/notes/{course}', [NoteController::class, 'showModuleGrades'])->name('notes.show');

        // Paiements
        Route::resource('payments', PaymentController::class);
});


Route::middleware(['role:prof'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/courses', [ProfController::class, 'index'])->name('index');
    Route::put('/courses/{course}/students/{student}/note', [ProfController::class, 'updateNote'])->name('notes.update');
    Route::get('teacher/notes/{course}', [ProfController::class, 'show'])->name('notes.show');
    Route::post('teacher/notes/update', [ProfController::class, 'update'])->name('notes.update');
});

