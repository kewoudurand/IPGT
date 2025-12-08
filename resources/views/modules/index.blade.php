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
                    <div class="col-12">

                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4>Liste des modules</h4>

                                {{-- Message de succès --}}
                                @if(session('success'))
                                    <div id="successMessage" class="alert alert-success mt-3" role="alert">
                                        {{ session('success') }}
                                    </div>
                                    <script>
                                        setTimeout(() => {
                                            const msg = document.getElementById('successMessage');
                                            if (msg) msg.remove();
                                        }, 3000);
                                    </script>
                                @endif

                                {{-- Bouton ajouter --}}
                                <button class="btn btn-success" data-toggle="modal" data-target="#addModuleModal">
                                    <i class="fas fa-plus"></i> Ajouter un module
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">

                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nom du module</th>
                                            <th>Année scolaire</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($modules as $module)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $module->nom }}</td>
                                                    {{-- Affichage de l'année scolaire --}}
                                                    <td>{{ $module->schoolYear->nom ?? 'Non définie' }}</td>
                                                    <td>
                                                        {{-- MODIFIER --}}
                                                        <button class="btn btn-warning btn-sm px-3" data-toggle="modal" data-target="#editModuleModal{{ $module->id }}">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                        {{-- SUPPRIMER --}}
                                                        <form action="{{ auth()->user()->role === 'admin' ? route('admin.modules.destroy', $module->id) : route('secretary.modules.destroy', $module->id) }}"method="POST"
                                                            onsubmit="return confirm('Supprimer ce module ?')" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger btn-sm px-3">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">
                                                        Aucun module trouvé.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    <div class="mt-3">
                                        {{ $modules->links() }}
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>
    </div>

    {{-- Modal de creation --}}
    <div class="modal fade" id="addModuleModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">

            <form action="{{ auth()->user()->role === 'admin' ? route('admin.modules.store') : route('secretary.modules.store') }}" method="POST" class="modal-content">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un nouveau module</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">

                    {{-- Nom du module --}}
                    <div class="form-group">
                        <label>Nom du module</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex : Programmation Orientée Objet" required>
                    </div>

                    {{-- Liaison à l'année scolaire --}}
                    <div class="form-group">
                        <label>Année scolaire</label>
                        <select name="school_year_id" class="form-control" required>
                            <option value="">Sélectionner une année</option>
                            {{-- La variable $years doit être passée au template index --}}
                            @foreach($years as $year)
                                <option value="{{ $year->id }}">{{ $year->nom }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                    <button class="btn btn-secondary" data-dismiss="modal" type="button">Annuler</button>
                </div>

            </form>

        </div>
    </div>

    {{-- Modal Modification --}}
    @foreach($modules as $module)
        <div class="modal fade" id="editModuleModal{{ $module->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">

                <form action="{{ auth()->user()->role === 'admin' ? route('admin.modules.update', $module->id) : route('secretary.modules.update', $module->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT') {{-- N'oubliez pas la méthode PUT/PATCH --}}

                    <div class="modal-header">
                        <h5 class="modal-title">Modifier le module : {{ $module->nom }}</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">

                        {{-- Nom du module --}}
                        <div class="form-group">
                            <label>Nom du module</label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom', $module->nom) }}" required>
                        </div>

                        {{-- Liaison à l'année scolaire --}}
                        <div class="form-group">
                            <label>Année scolaire</label>
                            <select name="school_year_id" class="form-control" required>
                                <option value="">Sélectionner une année</option>
                                {{-- La variable $years est passée dans la boucle foreach de la vue principale --}}
                                @foreach($years as $year)
                                    <option value="{{ $year->id }}" 
                                        {{ old('school_year_id', $module->school_year_id) == $year->id ? 'selected' : '' }}>
                                        {{ $year->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
                        <button class="btn btn-secondary" data-dismiss="modal" type="button">Annuler</button>
                    </div>

                </form>

            </div>
        </div>
    @endforeach

@endsection
