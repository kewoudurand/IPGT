<?php
namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\Request;

class SchoolYearController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,secretaire');
    }

    public function index()
    {
        $years = SchoolYear::orderBy('nom')->paginate(10);
        return view('school_years.index', compact('years'));
    }

    public function create()
    {
        return view('school_years.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|unique:school_years,nom',
            'is_active' => 'nullable|boolean'
        ]);

        if(isset($data['is_active']) && $data['is_active']) {
            SchoolYear::query()->update(['is_active' => false]);
        }

        SchoolYear::create([
            'nom' => $data['nom'],
            'is_active' => $data['is_active'] ?? false
        ]);

        return redirect()->route('school_years.index')->with('success','Année scolaire créée.');
    }

    public function edit(SchoolYear $schoolYear)
    {
        return view('school_years.edit', compact('schoolYear'));
    }

    public function update(Request $request, SchoolYear $schoolYear)
    {
        $data = $request->validate([
            'nom' => "required|string|unique:school_years,nom,{$schoolYear->id}",
            'is_active' => 'nullable|boolean'
        ]);

        if(isset($data['is_active']) && $data['is_active']) {
            SchoolYear::query()->update(['is_active' => false]);
        }

        $schoolYear->update([
            'nom' => $data['nom'],
            'is_active' => $data['is_active'] ?? false
        ]);

        return redirect()->route('school_years.index')->with('success','Année scolaire modifiée.');
    }

    public function destroy(SchoolYear $schoolYear)
    {
        $schoolYear->delete();
        return back()->with('success','Année scolaire supprimée.');
    }
}
