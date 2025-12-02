<?php

namespace App\Exports;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class NotesExport implements FromView, ShouldAutoSize
{
    protected $course;

    // Le constructeur reçoit l'objet $course pour filtrer les notes
    public function __construct(Course $course)
    {
        $this->course = $course;
    }

    public function view(): View
    {
        $this->course->load('module.schoolYear');
        $schoolYear = $this->course->module->schoolYear ?? null;

        $students = collect([]); // Collection vide par défaut

        if ($schoolYear) {
            // Récupère les étudiants de l'Année Scolaire, avec leurs notes pour ce cours
            $students = $schoolYear->students()
                ->with('annee')
                ->with(['notes' => function ($query) {
                    $query->where('course_id', $this->course->id);
                }])
                ->get();
        }

        // Utilise une vue optimisée pour l'export Excel (sans mise en page complexe)
        return view('notes.export_excel', [
            'students' => $students,
            'course' => $this->course,
        ]);
    }
}