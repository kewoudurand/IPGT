@php
    // Détermination du layout en fonction du rôle
    if (auth()->user()->role === 'admin') {
        $layout = 'layouts.admin';
    } elseif (auth()->user()->role === 'secretaire') {
        $layout = 'layouts.secretary';
    } else {
        // Ajout du rôle 'teacher' (ou 'profs') ici si le layout est le même que 'default'
        $layout = 'layouts.default'; 
    }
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
                                {{-- Le titre affiche maintenant le Module au lieu d'un seul Cours --}}
                                <h4>Relevé de Notes du Module: {{ $module->nom ?? 'N/A' }} (Année: {{ $module->schoolYear->nom ?? 'N/A' }})</h4>
                                
                                {{-- NOUVELLE SECTION POUR LES BOUTONS D'EXPORT --}}
                                <div class="card-header-action">
                                    {{-- Les exports devraient idéalement être pour le module entier --}}
                                    <a href="{{ route('notes.export.pdf', $module->id) }}" class="btn btn-danger btn-icon icon-left">
                                        <i class="fas fa-file-pdf"></i> Exporter PDF
                                    </a>
                                    <a href="{{ route('notes.export.excel', $module->id) }}" class="btn btn-success btn-icon icon-left">
                                        <i class="fas fa-file-excel"></i> Exporter Excel
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive col-12">
                                    <table class="table table-striped table-hover" id="tableExport" style="width:100%;">
                                        
                                        <thead>
                                            <tr>
                                                <th rowspan="2">#</th>
                                                <th rowspan="2">Matricule</th>
                                                <th rowspan="2">Nom & Prénom</th>
                                                <th rowspan="2">Année Scolaire</th>
                                                
                                                {{-- COLONNES DES COURS (MATIÈRES) --}}
                                                @foreach($courses as $c)
                                                    <th colspan="1" class="text-center" title="Coefficient: {{ $c->coefficient ?? 1 }}">
                                                        {{ $c->nom }}
                                                    </th>
                                                @endforeach

                                                {{-- Colonne pour la Moyenne du Module --}}
                                                <th rowspan="2" class="text-center bg-light">Moy. Module</th>
                                                <th rowspan="2">Actions</th>
                                            </tr>
                                            <tr>
                                                {{-- Deuxième ligne d'en-tête (pour l'alignement ou des infos supplémentaires) --}}
                                                @foreach($courses as $c)
                                                    <th class="text-center" style="font-size: 0.8em; color: #555;">/ 20</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                            @forelse($students as $index => $student)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $student->matricule }}</td>
                                                    <td>{{ $student->nom }} {{ $student->prenom }}</td>
                                                    {{-- Correction pour la relation "annee" et sécurité --}}
                                                    <td>{{ $student->annee?->nom ?? 'Non assignée' }}</td>
                                                    
                                                    @php
                                                        $totalScorePondere = 0;
                                                        $totalCoeff = 0;
                                                        $student_id = $student->id; 
                                                    @endphp

                                                    {{-- AFFICHAGE DYNAMIQUE DES NOTES POUR CHAQUE COURS DU MODULE --}}
                                                    @foreach($courses as $c)
                                                        @php
                                                            // Recherche la note pour le cours $c dans la collection $student->notes déjà chargée
                                                            $note = $student->notes->firstWhere('course_id', $c->id);
                                                            $value = $note?->value;
                                                            $coeff = $c->coefficient ?? 1;

                                                            if (is_numeric($value)) {
                                                                $totalScorePondere += $value * $coeff;
                                                                $totalCoeff += $coeff;
                                                            }
                                                            $noteDisplay = is_numeric($value) ? $value : '-';
                                                            // Mise en évidence des notes < 10
                                                            $bgClass = (is_numeric($value) && $value < 10) ? 'bg-danger text-white' : '';
                                                        @endphp
                                                        
                                                        <td class="text-center {{ $bgClass }}">
                                                            <span title="{{ $c->nom }}">{{ $noteDisplay }}</span>
                                                        </td>
                                                    @endforeach
                                                    
                                                    {{-- CALCUL ET AFFICHAGE DE LA MOYENNE DU MODULE --}}
                                                    <td class="text-center font-weight-bold bg-light">
                                                        @if($totalCoeff > 0)
                                                            @php $moyenne = round($totalScorePondere / $totalCoeff, 2); @endphp
                                                            <span class="{{ $moyenne < 10 ? 'text-danger' : 'text-success' }}">
                                                                {{ $moyenne }}
                                                            </span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>

                                                    {{-- Colonne Actions --}}
                                                    <td>
                                                        {{-- Vous devriez créer une modale ou une autre page pour gérer l'édition de TOUTES les notes --}}
                                                        @if(Auth::check() && Auth::user()->isTeacher()) 
                                                            {{-- Lien générique pour modifier/ajouter les notes du module pour cet élève --}}
                                                            <a href="{{ route('notes.edit_module', ['student_id' => $student_id, 'module_id' => $module->id]) }}" 
                                                            class="btn btn-sm btn-info"
                                                            title="Éditer toutes les notes du module pour cet élève">
                                                                Éditer Notes
                                                            </a>
                                                        @else
                                                            <p class="text-danger">Non modifiable</p>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ count($courses) + 5 }}" class="text-center">Aucun étudiant trouvé pour ce module.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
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

@push('scripts') 
    <script>
        $(document).ready(function() {
            // Initialisation de DataTables avec les boutons d'exportation
            $('#tableExport').DataTable({
                dom: 'Bfrtip', // Ceci active l'affichage des boutons
                buttons: [
                    'excel', // Active le bouton d'export Excel
                    'pdf',   // Active le bouton d'export PDF
                    'print'  // Bouton d'impression simple
                ]
            });
            // Votre code editableTableWidget() devrait peut-être être retiré ou ajusté ici
            // $('#mainTable').editableTableWidget(); 
        });
    </script>
@endpush
