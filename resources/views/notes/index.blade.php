@php
    if (auth()->user()->role === 'admin') {
        $layout = 'layouts.admin';
    } elseif (auth()->user()->role === 'secretaire') {
        $layout = 'layouts.secretary';
    } else {
        $layout = 'layouts.default';
    }
@endphp

@extends($layout)

@section('space-work')

    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    @forelse($modulesWithCourses as $moduleNom => $coursesInModule)
                    
                        <div class="col-12 col-md-6">
                            <div class="card">
                                
                                {{-- 🛑 CARD HEADER : Affiche le nom du Module --}}
                                <div class="card-header">
                                    <h4>📚 Module : {{ $moduleNom }}</h4>
                                </div>

                                {{-- 🛑 CARD BODY : Contient les cours de ce module --}}
                                <div class="card-body">
                                    
                                    {{-- 2. Boucle pour chaque Cours dans ce Module --}}
                                    @foreach($coursesInModule as $course)
                                        
                                        {{-- Bouton pour accéder à la liste des élèves et leurs notes --}}
                                        <a href="{{ route('notes.show', $course->id) }}" class="btn btn-primary m-2">
                                            {{ $course->nom }} (Coef: {{ $course->coefficient }})
                                        </a>

                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-warning">
                            Vous n'avez aucun cours associé.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

@endsection
