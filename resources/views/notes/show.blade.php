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
                                
                                {{-- TITRE DU MODULE --}}
                                <h4>
                                    Relevé de Notes du Module : 
                                    {{ $module->nom ?? 'N/A' }}
                                    (Année : {{ $module->schoolYear->nom ?? 'N/A' }})
                                </h4>

                                {{-- BOUTONS EXPORT --}}
                                <div class="card-header-action">
                                    <a href="{{ route('admin.notes.pdf', $module->id) }}" class="btn btn-danger btn-icon icon-left">
                                        <i class="fas fa-file-pdf"></i> Exporter PDF
                                    </a>

                                    <a href="{{ route('admin.notes.excel', $module->id) }}" class="btn btn-success btn-icon icon-left">
                                        <i class="fas fa-file-excel"></i> Exporter Excel
                                    </a>
                                </div>
                            </div>

                            <div class="card-body">

                                <div class="table-responsive col-12">

                                    <table class="table table-striped table-hover" style="width:100%;">
                                        
                                        <thead>
                                            <tr>
                                                <th rowspan="2">#</th>
                                                <th rowspan="2">Matricule</th>
                                                <th rowspan="2">Nom & Prénom</th>
                                                <th rowspan="2">Année</th>

                                                {{-- Colonnes des COURS --}}
                                                @foreach($courses as $c)
                                                    <th class="text-center" title="Coefficient : {{ $c->coefficient ?? 1 }}">
                                                        {{ $c->nom }}
                                                    </th>
                                                @endforeach

                                                <th rowspan="2" class="bg-light text-center">Moyenne</th>
                                                <th rowspan="2">Rang</th>
                                                <th rowspan="2">Actions</th>
                                            </tr>

                                            <tr>
                                                @foreach($courses as $c)
                                                    <th class="text-center">/ 20</th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($students as $index => $student)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $student->matricule }}</td>
                                                    <td>{{ $student->nom }} {{ $student->prenom }}</td>
                                                    <td>{{ $student->annee->nom ?? '—' }}</td>

                                                    @php
                                                        $total = 0;
                                                        $coeffTotal = 0;
                                                    @endphp

                                                    {{-- NOTES PAR COURS --}}
                                                    @foreach($courses as $c)
                                                        @php
                                                            $note = $student->notes
                                                                ->firstWhere('course_id', $c->id);

                                                            $value = $note->note ?? null;
                                                            $coeff = $c->coefficient ?? 1;

                                                            if (is_numeric($value)) {
                                                                $total += $value * $coeff;
                                                                $coeffTotal += $coeff;
                                                            }
                                                        @endphp

                                                        <td class="text-center {{ (is_numeric($value) && $value < 10) ? 'bg-danger text-white' : '' }}">
                                                            {{ is_numeric($value) ? $value : '—' }}
                                                        </td>
                                                    @endforeach

                                                    {{-- MOYENNE --}}
                                                    <td class="text-center font-weight-bold bg-light">
                                                        @if($coeffTotal > 0)
                                                            @php
                                                                $moy = round($total / $coeffTotal, 2);
                                                            @endphp
                                                            <span class="{{ $moy < 10 ? 'text-danger' : 'text-success' }}">
                                                                {{ $moy }}
                                                            </span>
                                                        @else
                                                            —
                                                        @endif
                                                    </td>

                                                    <td class="text-center font-weight-bold">
                                                        {{ $student->rang }}{{ ['er','ème','ème','ème'][$student->rang < 4 ? $student->rang-1 : 3] }}
                                                    </td>


                                                    {{-- ACTIONS --}}
                                                    <td>
                                                        @if(Auth::user()->isTeacher())
                                                            <a href="{{ route('notes.edit_module', ['student_id' => $student->id, 'module_id' => $module->id]) }}"
                                                            class="btn btn-sm btn-info">
                                                                Éditer Notes
                                                            </a>
                                                        @else
                                                            <span class="text-muted">—</span>
                                                        @endif
                                                    </td>
                                                </tr>

                                            @empty
                                                <tr>
                                                    <td colspan="{{ count($courses) + 5 }}" class="text-center">
                                                        Aucun élève trouvé.
                                                    </td>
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
