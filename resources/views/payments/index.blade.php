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
                        <div class="card">
                            <div class="card-header">
                                <h4>📊 Suivi Financier des Élèves</h4>
                            </div>

                            <div class="card-body">
                                
                                {{-- Message de succès --}}
                                @if(session('success'))
                                    {{-- ✅ AJOUT DE L'ID 'successMessage' ICI --}}
                                    <div id="successMessage" class="alert alert-success alert-dismissible show fade">
                                        <div class="alert-body">
                                            <button class="close" data-dismiss="alert"><span>&times;</span></button>
                                            {{ session('success') }}
                                        </div>
                                    </div>
                                    
                                    <script>
                                        setTimeout(function() {
                                            const msg = document.getElementById('successMessage');
                                            if (msg) {
                                                // Ajout d'une petite transition pour que ce soit joli
                                                msg.style.transition = "opacity 0.5s ease";
                                                msg.style.opacity = 0;
                                                
                                                // Supprimer l'élément du DOM après la transition
                                                setTimeout(function() {
                                                    msg.remove();
                                                }, 500); 
                                            }
                                        }, 3000);
                                    </script>
                                @endif
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="paymentsTable" style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th>Matricule</th>
                                                <th>Élève</th>
                                                <th>État des Paiements</th>
                                                <th>Total Versé</th>
                                                <th>Dernier paiement</th>
                                                <th style="min-width: 150px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($students as $student)
                                                <tr>
                                                    <td><span class="badge badge-light">{{ $student->matricule }}</span></td>
                                                    <td>{{ $student->nom }} {{ $student->prenom }}</td>

                                                    {{-- COLONNE ÉTAT DES PAIEMENTS --}}
                                                    <td>
                                                        @if($student->nombre_paiements > 0)
                                                            {{-- Si a déjà payé --}}
                                                            @foreach($student->payments as $p)
                                                                <span class="badge badge-success mb-1" style="font-size: 11px;">
                                                                    {{ ucfirst($p->type) }}
                                                                </span>
                                                            @endforeach
                                                        @else
                                                            {{-- Si rien payé --}}
                                                            <span class="badge badge-danger">Rien payé</span>
                                                        @endif
                                                    </td>

                                                    {{-- COLONNE TOTAL --}}
                                                    <td class="font-weight-bold">
                                                        @if($student->total_verse > 0)
                                                            <span class="text-success">{{ number_format($student->total_verse, 0, ',', ' ') }} FCFA</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>

                                                    <td>
                                                        {{ $student->dernier_paiement ? \Carbon\Carbon::parse($student->dernier_paiement)->format('d/m/Y') : '-' }}
                                                    </td>

                                                    {{-- COLONNE ACTIONS (BOUTON AJOUTER) --}}
                                                    <td>

                                                        @if(auth()->user()->role === 'admin')
                                                            {{-- Si c'est un ADMIN → pas de bouton, seulement une phrase informative --}}
                                                            <span class="text-warning font-weight-bold">
                                                                Pour modifier les paiements, contactez la secrétaire.
                                                            </span>

                                                        @elseif(auth()->user()->role === 'secretaire')
                                                            {{-- Si c'est une SECRÉTAIRE → afficher le bouton de paiement --}}
                                                            <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addPaymentModal{{ $student->id }}">
                                                                <i class="fas fa-plus-circle"></i> Payer
                                                            </button>

                                                        @endif

                                                    </td>

                                                </tr>

                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">
                                                        Aucun élève trouvé.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3">
                                    {{ $students->links() }}
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>




    @php
        // Détermine la route en fonction du rôle
        $paymentRoute = auth()->user()->role === 'admin'
            ? 'admin.payments.store'
            : 'secretary.payments.store';
    @endphp
    {{-- MODAL D'AJOUT DE PAIEMENT POUR CET ÉLÈVE --}}
    @foreach ($students as $student)
        <div class="modal fade" id="addPaymentModal{{ $student->id }}" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <form action="{{ route($paymentRoute) }}" method="POST" class="modal-content">
                    @csrf
                    {{-- On passe l'ID de l'étudiant en caché --}}
                    <input type="hidden" name="student_id" value="{{ $student->id }}">

                    <div class="modal-header">
                        <h5 class="modal-title">Nouveau Paiement : {{ $student->nom }} {{ $student->prenom }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        
                        <div class="form-group">
                            <label>Type de paiement <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">Choisir...</option>
                                <option value="inscription">Inscription</option>
                                <option value="tranche1">Tranche 1</option>
                                <option value="tranche2">Tranche 2</option>
                                <option value="tranche3">Tranche 3</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Montant (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" name="montant" class="form-control" min="0" required>
                        </div>

                        <div class="form-group">
                            <label>Date de paiement <span class="text-danger">*</span></label>
                            {{-- Date du jour par défaut --}}
                            <input type="date" name="paid_at" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Numéro de Reçu (Optionnel)</label>
                            <input type="text" name="recu_number" class="form-control" placeholder="Ex: REC-00123">
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer le paiement</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach  
    {{-- FIN MODAL --}}

@endsection