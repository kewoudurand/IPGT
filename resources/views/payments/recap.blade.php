@php
    $layout = match(auth()->user()->role) {
        'admin' => 'layouts.admin',
        'secretaire' => 'layouts.secretary',
        default => 'layouts.default',
    };
@endphp

@extends($layout)

@section('space-work')

    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card" id="printArea">
                            <div class="card-header">
                                <h4>📊 Recapitulatif des Paiements</h4>
                            </div> 

                            <div class="card-body">
                                
                                <div class="mb-3 text-right">
                                    <button class="btn btn-warning btn-sm m-2" onclick="printCard()">
                                        <i class="fas fa-print"></i> Imprimer
                                    </button>
                                    
                                </div>

                               @php
                                    use App\Models\SchoolYear;
                                @endphp

                                @php
                                    // Déterminer l'année scolaire "courante"
                                    $currentYear = SchoolYear::orderByDesc('id')->first(); // dernière année enregistrée
                                @endphp

                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nom & Prenom de l'elève</th>
                                                <th>Année Scolaire</th>
                                                <th>Total payé (FCFA)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $totalGeneral = 0; @endphp

                                            @foreach($students as $student)
                                                @php 
                                                    $total = $student->payments->sum('montant');
                                                    $totalGeneral += $total;
                                                @endphp

                                                <tr>
                                                    <td>{{ $student->nom }} {{ $student->prenom }}</td>
                                                    <td>{{ $currentYear->nom ?? 'Non renseignée' }}</td>
                                                    <td>{{ number_format($total, 0, ',', ' ') }} FCFA</td>
                                                </tr>
                                            @endforeach
                                        </tbody>

                                    </table>

                                    <div class="row text-black font-weight-bold">
                                        <div class="col-6">
                                            <h4>Total Général : 
                                            <strong class="text-success">{{ number_format($totalGlobal, 0, ',', ' ') }} FCFA</strong>
                                        </h4>
                                        </div>
                                        
                                        <div class="col-6 my-4">
                                            <a href="{{ route('admin.payments.pdf') }}" class="btn btn-danger btn-sm m-3">
                                                <i class="fas fa-file-pdf"></i> Télécharger PDF
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
