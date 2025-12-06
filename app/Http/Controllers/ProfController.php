<?php

namespace App\Http\Controllers;

use App\Models\student;
use App\Models\Course;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfController extends Controller
{
        public function __construct()
    {
        // Vérifie que l'utilisateur est bien prof, sinon renvoie une erreur 403
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'prof') {
                abort(403, 'Accès non autorisé.');
            }
            return $next($request);
        });
    }
    public function index()
    {
        $user = Auth::user(); // Le professeur connecté

        // 📌 1. Déterminer l’année scolaire automatiquement
        $currentYear = now()->format('Y') . ' - ' . now()->addYear()->format('Y');

        // 📌 2. Récupérer tous les cours du prof avec leur module
        $courses = $user->courses()->with('module')->get();

        // 📌 3. Regrouper les cours par nom du module
        $modulesWithCourses = $courses->groupBy(function ($course) {
            return $course->module->nom;
        });

        // 📌 4. Récupérer tous les étudiants (puisque tous les élèves suivent tous les cours)
        $students = \App\Models\Student::orderBy('nom')->get();

        return view('teacher.index', [
            'modulesWithCourses' => $modulesWithCourses,
            'currentYear' => $currentYear,
            'students' => $students,
        ]);
    }

    public function show(Course $course)
    {
        $prof = auth()->user();

        // Module auquel appartient le cours
        $module = $course->module;

        // Année scolaire liée au module
        $currentYear = $module->schoolYear->annee ?? 'Année inconnue';

        // Tous les élèves font tous les cours
        $students = \App\Models\Student::orderBy('nom')->get();

        return view('teacher.show', compact(
            'course',
            'module',
            'students',
            'currentYear',
            'prof'
        ));
    }

    public function updateNote(Request $request, Course $course, Student $student)
    {
        $request->validate([
            'note' => 'required|numeric|min:0|max:20',
        ]);

        $user = Auth::user(); // prof connecté

        // Créer ou mettre à jour la note
        Note::updateOrCreate(
            [
                'student_id' => $student->id,
                'course_id'  => $course->id,
            ],
            [
                'note'     => $request->note,
                'prof_id'   => $user->id,
                'module_id' => $course->module_id,
            ]
        );

        return back()->with('success', "Note de {$student->nom} {$student->prenom} mise à jour avec succès.");
    }
}