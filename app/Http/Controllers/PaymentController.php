<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use App\Models\SchoolYear;
use PDF;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin,secretaire');
    }

    public function index()
    {
        // 1. Récupération de TOUS les étudiants (plus de has('payments'))
        // On garde les calculs (withSum, etc.) qui renverront null/0 si pas de paiement
        $students = Student::with(['payments' => function($q) {
                $q->orderBy('paid_at', 'desc');
            }])
            ->withSum('payments as total_verse', 'montant')
            ->withCount('payments as nombre_paiements')
            ->withMax('payments as dernier_paiement', 'paid_at')
            ->orderBy('nom') // Tri alphabétique pour s'y retrouver
            ->paginate(20);

        return view('payments.index', compact('students'));
    }

    public function create()
    {
        $students = Student::all();
        return view('payments.create', compact('students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'type' => 'required|in:inscription,tranche1,tranche2,tranche3',
            'montant' => 'required|numeric|min:0',
            'recu_number' => 'nullable|string',
            'paid_at' => 'required|date'
        ]);

        // Business rule : inscription doit être unique par étudiant
        if($data['type'] === 'inscription') {
            $exists = Payment::where('student_id',$data['student_id'])->where('type','inscription')->exists();
            if($exists) {
                return back()->withErrors('L\'étudiant a déjà un reçu d\'inscription.');
            }
        }

        // Ensure tranche sequence: can't pay tranche2 before tranche1 etc.
        $sequence = ['tranche1'=>1,'tranche2'=>2,'tranche3'=>3];
        if(in_array($data['type'], ['tranche1','tranche2','tranche3'])) {
            $tr = $sequence[$data['type']];
            // check previous tranche paid
            if($tr > 1) {
                $prev = array_search($tr - 1, $sequence);
                $paidPrev = Payment::where('student_id',$data['student_id'])->where('type',$prev)->exists();
                if(!$paidPrev) {
                    return back()->withErrors("Impossible d'enregistrer {$data['type']} : la tranche précédente n'est pas encore payée.");
                }
            }
        }

        Payment::create($data);
        return redirect()->route('payments.index')->with('success','Paiement enregistré.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success','Paiement supprimé.');
    }

    public function recap()
    {
        $currentYear = SchoolYear::where('is_active', true)->first();

        // Récupérer tous les élèves avec leurs paiements
        $students = Student::with('payments')->get();

        // Calcul du total global de tous les paiements
        $totalGlobal = Payment::sum('montant');

        return view('payments.recap', compact('currentYear','students', 'totalGlobal'));
    }

    public function exportPdf()
    {
        $students = Student::with('payments')->get();

        $totalGeneral = 0;

        foreach ($students as $student) {
            $totalGeneral += $student->payments->sum('montant');
        }

        // Charger la vue PDF
        $pdf = PDF::loadView('payments.pdf', compact('students', 'totalGeneral'));

        return $pdf->download('recap_paiement.pdf');
    }

}
