<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolYear;
use App\Models\Module;
use App\Models\Course;
use App\Models\Note;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,secretaire')->except(['index','show']);
    }

    public function index(Request $request)
    {
        // On commence la requête
        $query = Student::with('annee');

        if ($request->has('annee_id') && $request->annee_id != '') {
        
            // ✅ CORRECTION ICI : On utilise le vrai nom de la colonne
            $query->where('annee_scolaire_id', $request->annee_id); 
        }
        // On exécute la pagination sur la requête filtrée (ou non)
        $students = $query->paginate(25);
        
        // On garde l'année sélectionnée en mémoire pour la pagination (append)
        $students->appends($request->all());

        $schoolYears = SchoolYear::orderBy('nom')->get();

        return view('students.index', compact('students', 'schoolYears'));
    }

    public function create()
    {
        $years = SchoolYear::all();
        return view('students.create', compact('years'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string',
            'email' => 'nullable|email',
            'annee_scolaire_id' => 'required|exists:school_years,id'
        ]);

        // generate matricule: SYEAR + random
        $year = SchoolYear::find($data['annee_scolaire_id'])->nom ?? now()->year;
        $mat = strtoupper(Str::random(3)).'-'.Str::substr($year, -4).'-'.mt_rand(100,999);
        $data['matricule'] = $mat;

        $student = Student::create($data);
        return redirect()->route('students.index')->with('success','Etudiant créé.');
    }

    public function show(Student $student)
    {
        $student->load('annee');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $years = SchoolYear::all();
        return view('students.edit', compact('student','years'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string',
            'email' => 'nullable|email',
            'annee_scolaire_id' => 'required|exists:school_years,id'
        ]);

        $student->update($data);
        return redirect()->route('students.index')->with('success','Etudiant modifié.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success','Etudiant supprimé.');
    }

    /**
     * Afficher le bulletin d'un étudiant pour un module (toutes les matières du module).
     */
    public function bulletin(Student $student, Module $module)
    {
        $courses = $module->courses()->with(['profs'])->get();
        $notes = Note::where('student_id', $student->id)
                     ->where('module_id', $module->id)
                     ->get()
                     ->keyBy('course_id');
        // calcul moyenne module
        $sumCoef = $courses->sum('coefficient');
        $weighted = 0;
        foreach ($courses as $c) {
            $n = $notes->has($c->id) ? $notes[$c->id]->note : null;
            if(!is_null($n)) $weighted += ($n * $c->coefficient);
        }
        $moyenne = $sumCoef > 0 ? round($weighted / $sumCoef, 2) : null;

        return view('students.bulletin', compact('student','module','courses','notes','moyenne'));
    }

    /**
     * Générer PDF du bulletin pour un module.
     */
    public function bulletinPdf(Student $student, Module $module)
    {
        $view = $this->bulletinDataForPdf($student, $module);
        $pdf = Pdf::loadView('pdf.bulletin', $view);
        return $pdf->download("bulletin_{$student->matricule}_module_{$module->id}.pdf");
    }


    // helper to build view data for PDF (can be reused by bulletinPdf)
    protected function bulletinDataForPdf(Student $student, Module $module)
    {
        $courses = $module->courses()->with(['profs'])->get();
        $notes = Note::where('student_id', $student->id)
                     ->where('module_id', $module->id)
                     ->get()
                     ->keyBy('course_id');

        $sumCoef = $courses->sum('coefficient');
        $weighted = 0;
        foreach ($courses as $c) {
            $n = $notes->has($c->id) ? $notes[$c->id]->note : null;
            if(!is_null($n)) $weighted += ($n * $c->coefficient);
        }
        $moyenne = $sumCoef > 0 ? round($weighted / $sumCoef, 2) : null;

        return compact('student','module','courses','notes','moyenne');
    }

    public function indexReleve(Request $request)
    {
        // On commence la requête
        $query = Student::with('annee');

        if ($request->has('annee_id') && $request->annee_id != '') {
        
            // ✅ CORRECTION ICI : On utilise le vrai nom de la colonne
            $query->where('annee_scolaire_id', $request->annee_id); 
        }
        // On exécute la pagination sur la requête filtrée (ou non)
        $students = $query->paginate(25);
        
        // On garde l'année sélectionnée en mémoire pour la pagination (append)
        $students->appends($request->all());

        $schoolYears = SchoolYear::orderBy('nom')->get();

        return view('students.indexReleve', compact('students', 'schoolYears'));
    }


    public function showReleve(Student $student)
    {
        // Charger la relation 'annee' pour récupérer l'année scolaire
        $student->load('annee');

        // On récupère les cours avec le module et les notes pour cet étudiant
        $courses = Course::with(['module', 'notes' => function($q) use ($student) {
            $q->where('student_id', $student->id);
        }])->get();

        // Calculer la moyenne finale si nécessaire
        $totalCoef = 0;
        $totalPoints = 0;

        foreach($courses as $course){
            $note = $course->notes->first()?->value ?? 0;
            $coef = $course->coefficient;
            $totalCoef += $coef;
            $totalPoints += $note * $coef;
        }

        $moyenneFinale = $totalCoef > 0 ? round($totalPoints / $totalCoef, 2) : 0;

        // On récupère le nom de l'année scolaire de l'étudiant
        $anneeScolaire = $student->annee?->nom ?? 'Non défini';

        return view('students.releve', compact('student', 'courses', 'moyenneFinale', 'anneeScolaire'));
    }

    public function relevePdf(Student $student)
    {
        // Récupérer les cours et notes comme pour la vue normale
        $courses = Course::with(['module', 'notes' => function($q) use ($student) {
            $q->where('student_id', $student->id);
        }])->get();

        // Calcul moyenne finale
        $totalCoef = 0;
        $totalPoints = 0;
        foreach($courses as $course){
            $note = $course->notes->first()?->value ?? 0;
            $coef = $course->coefficient;
            $totalCoef += $coef;
            $totalPoints += $note * $coef;
        }
        $moyenneFinale = $totalCoef > 0 ? round($totalPoints / $totalCoef, 2) : 0;

        // Récupérer l'année scolaire de l'étudiant
        $anneeScolaire = $student->annee?->nom ?? 'N/A';

        // Générer le PDF
        $pdf = Pdf::loadView('students.releve_pdf', compact('student', 'courses', 'moyenneFinale', 'anneeScolaire'));

        return $pdf->download("Releve_{$student->nom}_{$student->prenom}.pdf");
    }



}
