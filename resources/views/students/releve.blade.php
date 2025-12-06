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

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        {{-- Nom de l'élève à gauche --}}
                        <div>
                            <h4>Relevé de {{ $student->nom }} {{ $student->prenom }}</h4>
                        </div>

                        {{-- Année scolaire à droite --}}
                        <div>
                            <strong>Année scolaire :</strong> {{ $anneeScolaire }}
                        </div>

                        {{-- Bouton PDF --}}
                        <div>
                            <a href="{{ route('admin.students.releve.pdf', $student->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-file-pdf"></i> Télécharger PDF
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @php
                            $modulesGrouped = $courses->groupBy('module.nom');
                        @endphp

                        @foreach($modulesGrouped as $moduleName => $moduleCourses)
                            <h5 class="mt-3">Module: {{ $moduleName }}</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Matière</th>
                                        <th>Note</th>
                                        <th>Coefficient</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($moduleCourses as $course)
                                        <tr>
                                            <td>{{ $course->nom }}</td>
                                            <td>{{ $course->notes->first()?->value ?? 'N/A' }}</td>
                                            <td>{{ $course->coefficient }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endforeach

                        <h4 class="mt-3 text-success">Moyenne finale: {{ $moyenneFinale }}</h4>
                    </div>
                </div>

            </div>
        </section>
    </div>
@endsection
