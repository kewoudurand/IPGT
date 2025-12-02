<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use App\Models\User;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        // Tous (admin,secretaire,prof) peuvent voir index ; mais création/modif suppression réservées à admin,secretaire
        $this->middleware('role:admin,secretaire')->only(['create','store','edit','update','destroy']);
        $this->middleware('role:prof,admin,secretaire')->only(['index','show','myCourses']);
    }


    public function index()
    {
        // Chargement des Cours avec les relations nécessaires (Eager Loading)
        $courses = Course::with(['module', 'profs'])->paginate(20);

        // Pour la Modale d'AJOUT :
        $modules = Module::all(); 
        $profs = User::where('role', 'prof')->orderBy('frist_name')->get(); // Assurez-vous d'utiliser le bon rôle/filtre
        $years = SchoolYear::all();

        // Passage des données à la vue
        return view('courses.index', compact('courses', 'modules', 'profs', 'years'));
    }

    // list of courses for logged in prof
    public function myCourses()
    {
        $courses = Auth::user()->courses()->with('module')->get();
        return view('courses.my_courses', compact('courses'));
    }


    public function create()
    {
        $modules = Module::all();
        // profs list to assign (admin/secretaire only)
        $profs = User::where('role','prof')->get();
        return view('courses.create', compact('modules','profs'));
    }

    public function store(Request $request)
    {
        // 1. Validation : Assurez-vous que 'profs' est bien validé comme un tableau
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'coefficient' => 'required|integer|min:1',
            'module_id' => 'required|exists:modules,id',
            'profs' => 'nullable|max:2',      // 'profs' doit être dans la requête
            'profs.*' => 'exists:users,id'
        ]);

        // 2. Création du Course : La clé est générée (course->id existe maintenant)
        $course = Course::create([
            'nom' => $data['nom'],
            'coefficient' => $data['coefficient'],
            'module_id' => $data['module_id']
        ]);

        // 3. Synchronisation : Attach les IDs des profs à la table pivot.
        if (!empty($data['profs'])) {
            //dd($data['profs']);
            // La méthode sync utilise la relation `profs()` définie dans le modèle Course.
            $course->profs()->sync($data['profs']); // $data['profs'] doit être un tableau d'IDs
        }

        return redirect()->route('courses.index')->with('success','Cours créé.');
    }

    public function edit(Course $course)
    {
        // profs allowed only if they own the course
        if(Auth::user()->role === 'prof' && !Auth::user()->courses->contains($course->id)){
            abort(403);
        }

        $modules = Module::all();
        $profs = User::where('role','prof')->get();
        return view('courses.edit', compact('course','modules','profs'));
    }

    public function update(Request $request, Course $course)
    {
        $this->authorizeStoreOrUpdate($course);

        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'coefficient' => 'required|integer|min:1',
            'module_id' => 'required|exists:modules,id',
            'profs' => 'nullable|array|max:2',
            'profs.*' => 'exists:users,id'
        ]);

        $course->update([
            'nom' => $data['nom'],
            'coefficient' => $data['coefficient'],
            'module_id' => $data['module_id']
        ]);

        $course->profs()->sync($data['profs'] ?? []);
        return redirect()->route('courses.index')->with('success','Cours modifié.');
    }

    public function destroy(Course $course)
    {
        if(Auth::user()->role === 'prof' && !Auth::user()->courses->contains($course->id)){
            abort(403);
        }
        $course->delete();
        return back()->with('success','Cours supprimé.');
    }

    protected function authorizeStoreOrUpdate(Course $course = null)
    {
        // only admin/secretaire can create course with any prof
        if(in_array(Auth::user()->role, ['admin','secretaire'])) {
            return true;
        }

        // prof: can only create/update courses assigned to them — to simplify, deny create for profs
        if(Auth::user()->role === 'prof') {
            abort(403, 'Les profs ne peuvent pas créer/modifier globalement des cours.');
        }
    }
}
