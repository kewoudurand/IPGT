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
                                    {{-- 2. Boucle pour chaque Cours dans ce Module --}}
                                    @foreach($coursesInModule as $course)

                                        {{-- Déterminer automatiquement la bonne route en fonction du rôle --}}
                                        @php
                                            $user = auth()->user();
                                            $routeName = $user->role === 'admin'
                                                ? 'admin.notes.show'
                                                : 'secretary.notes.show';
                                        @endphp

                                        {{-- Bouton pour accéder aux notes --}}
                                        <a href="{{ route($routeName, $course->id) }}" class="btn btn-primary m-2">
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
