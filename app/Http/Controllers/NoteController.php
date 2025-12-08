<?php
namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Course;
use App\Models\Module;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\ModuleGradesExport;
use Dompdf\Dompdf;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf as PdfDompdf;


class NoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:prof,admin,secretaire');
    }

    public function showModuleGrades(Course $course)
    {
        // 1. Charger le module et l'année scolaire
        $course->load('module.schoolYear');
        $module = $course->module;
        $schoolYear = $module->schoolYear;

        // 2. Récupérer tous les cours du module
        $courses = $module->courses;
        $courseIds = $courses->pluck('id')->toArray();

        $students = collect([]);

        if ($schoolYear) {
            // 3. Charger les étudiants + leurs notes
            $students = $schoolYear->students()
                ->with('annee')
                ->with(['notes' => function ($q) use ($courseIds) {
                    $q->whereIn('course_id', $courseIds);
                }])
                ->get();
        }

        // 🔥 4. CALCUL DES MOYENNES POUR CHAQUE ÉTUDIANT
        $students = $students->map(function ($student) use ($courses) {
            $total = 0;
            $coeffTotal = 0;

            foreach ($courses as $c) {
                $note = $student->notes->firstWhere('course_id', $c->id);
                $value = $note->note ?? null;
                $coeff = $c->coefficient ?? 1;

                if (is_numeric($value)) {
                    $total += $value * $coeff;
                    $coeffTotal += $coeff;
                }
            }

            $student->moyenne = $coeffTotal > 0 ? round($total / $coeffTotal, 2) : null;

            return $student;
        });

        // 🔥 5. CLASSEMENT PAR MOYENNE
        $students = $students
            ->sortByDesc('moyenne')
            ->values()        // réindexer 0,1,2,3...
            ->each(function ($student, $index) {
                $student->rang = $index + 1;
            });

        return view('notes.show', [
            'module' => $module,
            'courses' => $courses,
            'students' => $students,
        ]);
    }


    public function index()
    {
        // 1. Récupérer tous les cours enseignés par l'utilisateur (Prof) avec les relations nécessaires
        $user = Auth::user();

        if (in_array($user->role, ['admin', 'secretaire'])) {
            // ✅ ADMIN : Voit tous les cours
            $courses = Course::with('module', 'profs')->get();
        } else {
            // ✅ PROFESSEUR ou autre : Voit seulement ses cours associés
            $courses = $user->courses()->with('module')->get();
        }

        // 2. Regrouper les cours par le nom du module (ou par ID pour la robustesse, mais le nom est plus lisible)
        // Nous utilisons la collection Laravel `groupBy` sur la relation 'module' et la propriété 'nom'.
        $modulesWithCourses = $courses->groupBy(function ($course) {
            // Retourne le nom du module pour le regroupement
            return $course->module->nom ?? 'Module sans nom';
        });

        // 3. Passer les données regroupées à la vue
        return view('notes.index', compact('modulesWithCourses'));
    }

    public function store(Request $request)
    {
        // store or update a note for a student in a course (prof only)
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'module_id' => 'required|exists:modules,id',
            'note' => 'required|numeric|min:0|max:20'
        ]);

        // check prof owns the course
        if(!Auth::user()->courses->pluck('id')->contains($data['course_id'])) {
            abort(403, 'Vous n\'êtes pas professeur de ce cours.');
        }

        // create or update
        $note = Note::updateOrCreate(
            [
                'student_id' => $data['student_id'],
                'course_id' => $data['course_id'],
            ],
            [
                'prof_id' => auth()->id(),
                'module_id' => $data['module_id'],
                'note' => $data['note']
            ]
        );

        return back()->with('success','Note enregistrée.');
    }

    public function edit(Note $note)
    {
        // only the prof who created the note or assigned to the course can edit
        if($note->prof_id !== Auth::user()->id()) {
            abort(403);
        }
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        if($note->prof_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'note' => 'required|numeric|min:0|max:20'
        ]);

        $note->update(['note' => $data['note']]);
        return redirect()->route('notes.index')->with('success','Note modifiée.');
    }

    public function destroy(Note $note)
    {
        if($note->prof_id !== auth()->id()) {
            abort(403);
        }
        $note->delete();
        return back()->with('success','Note supprimée.');
    }

    public function show(Course $course)
    {
        // 1) Prof ou Admin
        $user = Auth::user();
        if ($user->role !== 'admin' && !$user->courses->contains($course->id)) {
            return redirect()->route('notes.index')
                ->with('error', 'Accès refusé.');
        }

        // 2) Module du cours
        $module = $course->module;

        // 3) Année scolaire du module
        $schoolYear = $module->schoolYear;
        if (!$schoolYear) {
            return redirect()->back()->with('error', 'Ce module n’a pas d’année scolaire.');
        }

        // 4) Tous les cours du module
        $courses = $module->courses()->orderBy('nom')->get();

        // IDs des cours du module
        $courseIds = $courses->pluck('id');

        // 5) Etudiants + Leurs notes liées UNIQUEMENT aux cours du module
        $students = Student::where('annee_scolaire_id', $schoolYear->id)
            ->with([
                'notes' => function ($q) use ($courseIds) {
                    $q->whereIn('course_id', $courseIds)
                    ->select('id', 'student_id', 'course_id', 'value'); // sécurité
                }
            ])
            ->orderBy('nom')
            ->get();

        return view('notes.show', compact(
            'course',
            'module',
            'courses',
            'students'
        ));
    }

    public function exportModuleExcel($module_id)
    {
        $module = Module::findOrFail($module_id);
        // Si Laravel ne trouve pas le module (mauvais ID), il renvoie automatiquement une 404, 
        // donc nous supposons que $module est valide ici.

        // 1. Charger les relations nécessaires (courses et schoolYear)
        
        // Les variables sont maintenant bien définies
        $courses = $module->courses;
        $courseIds = $courses->pluck('id')->toArray();
        $schoolYear = $module->schoolYear;

        $students = collect([]);

        if ($schoolYear) {
            // 2. Récupérer les étudiants et leurs notes pour ce module
            $students = $schoolYear->students()
                ->with('annee')
                ->with(['notes' => function ($query) use ($courseIds) {
                    $query->whereIn('course_id', $courseIds);
                }])
                ->get();
        }
        
        // On s'assure que schoolYear existe pour nommer le fichier
        $yearName = $module->schoolYear->nom ?? 'Inconnue';
        $fileName = 'Releve_Module_' . $module->nom . '_' . $yearName . '.xlsx';
        
        // 3. Appel de la classe d'export avec les variables définies
        return Excel::download(new ModuleGradesExport($module, $students, $courses), $fileName);
    }

    public function exportModulePdf(Module $module)
    {
        // 1. Charger les relations nécessaires du Module
        $module->load('schoolYear', 'courses');
        
        $courses = $module->courses;
        $courseIds = $courses->pluck('id')->toArray();
        $schoolYear = $module->schoolYear;

        // Vérification de sécurité: le module doit être associé à une année scolaire.
        if (!$schoolYear) {
             // Retourne une erreur si l'année scolaire est manquante
             // Pour un appel d'export direct, une redirection ou un message JSON est préférable.
             return redirect()->back()->with('error', 'Le module n\'est pas associé à une année scolaire valide, impossible d\'exporter.');
        }
        
        // 2. Récupérer les étudiants de l'année scolaire avec leurs notes pour ce module
        $students = $schoolYear->students()
            ->with('annee')
            ->with(['notes' => function ($query) use ($courseIds) {
                // Charger uniquement les notes qui correspondent aux cours de ce module
                $query->whereIn('course_id', $courseIds);
            }])
            ->get();
        

        // 3. Créer le fichier PDF en utilisant la vue blade ('notes.export_module_pdf')
        $pdf = PDF::loadView('notes.export_pdf', [
            'students' => $students,
            'module' => $module,
            'courses' => $courses,
            // Optionnel: 'schoolYear' peut être utile pour la vue
            'schoolYear' => $schoolYear, 
        ]);
        
        // Optionnel: Définir les options du papier (e.g., setPaper('a4', 'landscape') si beaucoup de colonnes)
        // $pdf->setPaper('a4', 'landscape');


        // 4. Définir le nom du fichier et télécharger le PDF
        $yearName = $schoolYear->nom ?? 'N_A';
        $fileName = 'Releve_Module_' . $module->nom . '_' . $yearName . '.pdf';
        
        return $pdf->download($fileName);
    }


    public function exportAnneeRecapPdf(SchoolYear $schoolYear)
    {
        // 1. Charger tous les modules de l'année et leurs cours
        // Utilisation de loadMissing pour s'assurer que les relations sont présentes
        $schoolYear->loadMissing(['modules.courses']);
        $modules = $schoolYear->modules;

        // Si aucun module n'est défini, on redirige avec une erreur
        if ($modules->isEmpty()) {
            return redirect()->back()->with('error', 'Aucun module trouvé pour cette année scolaire. Impossible de générer le relevé.');
        }

        // Récupérer les ID de tous les cours de l'année pour la requête de notes
        $allCourseIds = $modules->pluck('courses')->flatten()->pluck('id')->toArray();
        
        // 2. Récupérer tous les étudiants de l'année avec toutes leurs notes
        $students = $schoolYear->students()
            ->with('annee')
            ->with(['notes' => function ($query) use ($allCourseIds) {
                // Charger toutes les notes qui appartiennent à un cours de cette année
                $query->whereIn('course_id', $allCourseIds);
            }])
            ->get();
        
        // 3. Calculer les moyennes par étudiant et par module
        $recapStudents = $students->map(function (Student $student) use ($modules) {
            $studentData = [
                'id' => $student->id,
                'matricule' => $student->matricule,
                'nom' => $student->nom,
                'prenom' => $student->prenom,
                'moyennes_modules' => [],
                'moyenne_generale' => 0,
                'total_general_coeff' => 0,
                'total_general_score' => 0,
            ];

            foreach ($modules as $module) {
                $totalScorePondere = 0; // Somme des (note * coefficient) pour le module
                $totalCoeff = 0;        // Somme des coefficients pour le module
                
                foreach ($module->courses as $course) {
                    // Chercher la note du cours dans les notes déjà chargées de l'étudiant
                    $note = $student->notes->firstWhere('course_id', $course->id);
                    $value = $note?->value;
                    $coeff = $course->coefficient ?? 1;

                    if (is_numeric($value)) {
                        $totalScorePondere += $value * $coeff;
                        $totalCoeff += $coeff;
                    }
                }

                $moyenneModule = $totalCoeff > 0 ? round($totalScorePondere / $totalCoeff, 2) : null;
                
                $studentData['moyennes_modules'][$module->id] = [
                    'moyenne' => $moyenneModule,
                    'coefficient_total' => $totalCoeff 
                ];

                // Accumulation pour la moyenne générale annuelle (pondérée par les coefficients des cours)
                if ($totalCoeff > 0) {
                    $studentData['total_general_score'] += $totalScorePondere;
                    $studentData['total_general_coeff'] += $totalCoeff;
                }
            }

            // Calcul de la moyenne générale de l'année
            if ($studentData['total_general_coeff'] > 0) {
                 $studentData['moyenne_generale'] = round($studentData['total_general_score'] / $studentData['total_general_coeff'], 2);
            }

            return (object) $studentData; // Retourne l'étudiant avec ses moyennes calculées
        });

        // 4. Créer le fichier PDF
        $pdf = PDF::loadView('notes.export_annee_recap_pdf', [
            'recapStudents' => $recapStudents, // Les étudiants avec les moyennes déjà calculées
            'schoolYear' => $schoolYear,
            'modules' => $modules,
        ]);
        
        $pdf->setPaper('a4', 'landscape'); // Format paysage pour plus de colonnes

        // 5. Télécharger le PDF
        $fileName = 'Releve_Annuel_Recap_' . $schoolYear->nom . '.pdf';
        
        return $pdf->download($fileName);
    }
}
    
