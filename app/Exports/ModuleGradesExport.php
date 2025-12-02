<?php

namespace App\Exports;

use App\Models\Module;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

/**
 * Exporte la grille de notes complète pour un module (tous ses cours)
 * vers un fichier Excel, en utilisant une vue Blade pour le formatage.
 */
class ModuleGradesExport implements FromView, ShouldAutoSize
{
    protected Module $module;
    protected Collection $students;
    protected Collection $courses;

    /**
     * Le constructeur reçoit les données déjà chargées depuis le NoteController.
     * * @param Module $module L'objet Module
     * @param Collection $students Collection des étudiants avec leurs notes chargées
     * @param Collection $courses Collection des cours de ce module
     */
    public function __construct(Module $module, Collection $students, Collection $courses)
    {
        $this->module = $module;
        $this->students = $students;
        $this->courses = $courses;
    }

    /**
     * Retourne la vue Blade qui sera rendue en HTML puis convertie en Excel.
     * * @return View
     */
    public function view(): View
    {
        // La vue 'notes.export_module_excel' attend $module, $students et $courses.
        return view('notes.export_excel', [
            'module' => $this->module,
            'students' => $this->students,
            'courses' => $this->courses,
        ]);
    }
}