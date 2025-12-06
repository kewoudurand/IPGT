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

        <div class="section-header">
            <h1>Mes Cours</h1>
            <div class="section-header-breadcrumb">
                <span class="badge badge-primary p-2">
                    📅 Année scolaire : {{ $currentYear }}
                </span>
            </div>
        </div>

        <div class="section-body">
            <div class="row">

                @forelse($modulesWithCourses as $moduleNom => $coursesInModule)

                    <div class="col-12 col-md-6">
                        <div class="card">

                            {{-- 🟥 HEADER DU MODULE --}}
                            <div class="card-header">
                                <h4>📚 Module : {{ $moduleNom }}</h4>
                            </div>

                            {{-- 🟦 CORPS DE LA CARTE AVEC LES COURS --}}
                            <div class="card-body">

                                @foreach($coursesInModule as $course)

                                    {{-- Route automatique selon rôle --}}
                                     {{-- page pour entrer les notes --}}
                                     {{-- même route, au cas où --}}
                                    @php
                                        $user = auth()->user();
                                        $routeName = $user->role === 'prof'
                                            ? 'teacher.notes.show'   
                                            : 'teacher.notes.show';    
                                    @endphp

                                    <a href="{{ route($routeName, $course->id) }}" class="btn btn-primary m-2 w-100">
                                        {{ $course->nom }}  
                                        <span class="badge badge-light">Coef: {{ $course->coefficient }}</span>
                                    </a>

                                @endforeach

                            </div>

                        </div>
                    </div>

                @empty
                    <div class="col-12">
                        <div class="alert alert-warning">
                            ❗ Vous n'avez aucun cours associé.
                        </div>
                    </div>
                @endforelse

            </div>
        </div>

    </section>
</div>

@endsection

