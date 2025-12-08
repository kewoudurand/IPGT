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

    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h4>Liste des élèves</h4>
                                     @if(session('success'))
                                        <div id="successMessage" class="alert alert-success mt-3">
                                            {{ session('success') }}
                                        </div>
                                    @endif
                                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal">
                                        <i class="fas fa-plus"></i> Ajouter un élève
                                    </button>
                                </div>
                                {{-- FILTRE PAR ROLE --}}
                                <form method="GET" action="{{ auth()->user()->role === 'admin' ? route('admin.students.index') : route('secretary.students.index') }}" class="mb-3 d-flex mx-4">

                                    <select name="role" class="form-control w-25 mr-2">
                                        <option value="">-- Tous les rôles --</option>
                                        @foreach($schoolYears as $year)
                                            <option value="{{ $year->id }}" {{ request('annee_id') == $year->id ? 'selected' : '' }}>
                                                {{ $year->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary">
                                        Filtrer
                                    </button>
                                </form>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Matricule</th>
                                                <th>Nom</th>
                                                <th>Prénom</th>
                                                <th>Date de naissance</th>
                                                <th>Email</th>
                                                <th>Téléphone</th>
                                                <th>Année scolaire</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($students as $student)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $student->matricule }}</td>
                                                    <td>{{ $student->nom }}</td>
                                                    <td>{{ $student->prenom }}</td>
                                                    <td>{{ $student->date_naissance }}</td>
                                                    <td>{{ $student->email ?? '-' }}</td>
                                                    <td>{{ $student->telephone ?? '-' }}</td>
                                                    
                                                    <td>
                                                        @if($student->annee)
                                                            <span class="badge badge-info">{{ $student->annee->nom }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>

                                                    <td class="d-flex">
                                                        <button class="btn btn-warning btn-sm px-3 m-1" data-toggle="modal" data-target="#editStudentModal{{ $student->id }}">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                        <form action="{{ auth()->user()->role === 'admin' ? route('admin.students.destroy', $student->id) : route('secretary.destroy', $student->id) }}" method="POST" class="m-1">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger btn-sm px-3" onclick="return confirm('Supprimer cet élève ?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                
                                                @empty
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted">Aucun élève trouvé.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    <div class="mt-3">
                                        {{ $students->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>

    <!-- Modal Ajouter Étudiant -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un étudiant</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="card-body">

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.students.store') : route('secretary.store') }}">
                        @csrf

                        <div class="row">
                            <div class="form-group col-6">
                                <label for="nom">Nom</label>
                                <input id="nom" type="text" 
                                    class="form-control @error('nom') is-invalid @enderror"
                                    name="nom" value="{{ old('nom') }}">
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group col-6">
                                <label for="prenom">Prénom</label>
                                <input id="prenom" type="text" 
                                    class="form-control @error('prenom') is-invalid @enderror"
                                    name="prenom" value="{{ old('prenom') }}">
                                @error('prenom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="date_naissance">Date de naissance</label>
                            <input id="date_naissance" type="date" 
                                class="form-control @error('date_naissance') is-invalid @enderror"
                                name="date_naissance" value="{{ old('date_naissance') }}">
                            @error('date_naissance')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="telephone">Téléphone</label>
                            <input id="telephone" type="text" 
                                class="form-control @error('telephone') is-invalid @enderror"
                                name="telephone" value="{{ old('telephone') }}">
                            @error('telephone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email (facultatif)</label>
                            <input id="email" type="email" 
                                class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="adresse">Adresse</label>
                            <input id="adresse" type="text" 
                                class="form-control @error('adresse') is-invalid @enderror"
                                name="adresse" value="{{ old('adresse') }}">
                            @error('adresse')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="annee_scolaire_id">Année scolaire</label>
                            <select id="annee_scolaire_id" name="annee_scolaire_id"
                                class="form-control @error('annee_scolaire_id') is-invalid @enderror">
                                <option value="">-- Sélectionner --</option>
                                @foreach ($schoolYears as $year)
                                    <option value="{{ $year->id }}">{{ $year->nom }}</option>
                                @endforeach
                            </select>
                            @error('annee_scolaire_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            Enregistrer
                        </button>

                    </form>
                </div>

            </div>
        </div>
    </div>

    @foreach($students as $student)
        <div class="modal fade" id="editStudentModal{{ $student->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Modifier un étudiant</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="card-body">

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.students.update', $student->id) : route('secretary.update', $student->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="form-group col-6">
                                    <label>Nom</label>
                                    <input type="text" name="nom" class="form-control"
                                        value="{{ $student->nom }}">
                                </div>

                                <div class="form-group col-6">
                                    <label>Prénom</label>
                                    <input type="text" name="prenom" class="form-control"
                                        value="{{ $student->prenom }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Date de naissance</label>
                                <input type="date" name="date_naissance" class="form-control"
                                    value="{{ $student->date_naissance }}">
                            </div>

                            <div class="form-group">
                                <label>Téléphone</label>
                                <input type="text" name="telephone" class="form-control"
                                    value="{{ $student->telephone }}">
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ $student->email }}">
                            </div>

                            <div class="form-group">
                                <label>Adresse</label>
                                <input type="text" name="adresse" class="form-control"
                                    value="{{ $student->adresse }}">
                            </div>

                            <div class="form-group">
                                <label>Année scolaire</label>
                                <select name="annee_scolaire_id" class="form-control">
                                    @foreach ($schoolYears as $year)
                                        <option value="{{ $year->id }}" 
                                            {{ $student->annee_scolaire_id == $year->id ? 'selected' : '' }}>
                                            {{ $year->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-warning btn-lg btn-block">
                                Mettre à jour
                            </button>

                        </form>

                    </div>

                </div>
            </div>
        </div>
    @endforeach


@endsection