<?php
namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\SchoolYear;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,secretaire');
    }

    public function index()
    {
        $modules = Module::with('schoolYear')->paginate(20);
        $years = SchoolYear::orderBy('nom')->get();
        return view('modules.index', compact('modules','years'));
    }

    public function create()
    {
        $years = SchoolYear::all();
        return view('modules.create', compact('years'));
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'school_year_id' => 'required|exists:school_years,id'
        ]);

        Module::create($data);
        return redirect()->route('modules.index')->with('success','Module créé.');
    }

    public function edit(Module $module)
    {
        $years = SchoolYear::all();
        return view('modules.edit', compact('module','years'));
    }

    public function update(Request $request, Module $module)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'school_year_id' => 'required|exists:school_years,id'
        ]);

        $module->update($data);
        return redirect()->route('modules.index')->with('success','Module modifié.');
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return back()->with('success','Module supprimé.');
    }
}
