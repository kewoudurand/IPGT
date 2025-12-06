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
                                {{-- Mise à jour du titre --}}
                                <h4>Liste des cours</h4> 

                                {{-- ... (Messages de succès) ... --}}

                                {{-- Mise à jour du bouton d'ajout (pour les cours) --}}
                                <button class="btn btn-success" data-toggle="modal" data-target="#addCourseModal">
                                    <i class="fas fa-plus"></i> Ajouter un cours
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">

                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nom du cours</th>
                                                <th>Coefficient</th>
                                                <th>Module Parent</th>
                                                <th>Professeurs(s)</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($courses as $course)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $course->nom }}</td>
                                                    <td>{{ $course->coefficient }}</td>
                                                    
                                                    {{-- Affichage du Module Parent (relation 'module' supposée) --}}
                                                    <td>{{ $course->module->nom ?? 'Module Inconnu' }}</td>

                                                    {{-- Affichage des Professeurs --}}
                                                    <td>
                                                        @forelse($course->profs as $prof)
                                                            <span class="badge badge-info">{{ $prof->frist_name }} {{ $prof->last_name }}</span>
                                                        @empty
                                                            Aucun
                                                        @endforelse
                                                    </td>

                                                    <td>
                                                        {{-- BOUTONS D'ACTIONS (Modifier et Supprimer) pour le COURS --}}
                                                        
                                                        {{-- MODIFIER --}}
                                                        <button class="btn btn-warning btn-sm px-3" data-toggle="modal" data-target="#editCourseModal{{ $course->id }}">
                                                            <i class="fas fa-edit"></i>
                                                        </button>

                                                        {{-- SUPPRIMER --}}
                                                        <form action="{{ route('admin.courses.destroy', $course->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Supprimer ce cours ?')" class="d-inline">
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
                                                    <td colspan="6" class="text-center text-muted">
                                                        Aucun cours trouvé.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    <div class="mt-3">
                                        {{ $courses->links() }}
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
    {{-- Assurez-vous d'avoir passé les variables $modules et $profs à cette vue --}}
    <div class="modal fade" id="addCourseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">

            {{-- L'action doit pointer vers la route d'enregistrement des cours --}}
            <form action="{{ route('admin.courses.store') }}" method="POST" class="modal-content">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un nouveau cours</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    {{-- Nom du Cours --}}
                    <div class="form-group">
                        <label>Nom du cours</label>
                        <input type="text" name="nom" class="form-control" placeholder="Ex : Algorithmique Avancée" required>
                    </div>
                    {{-- Coefficient --}}
                    <div class="form-group">
                        <label>Coefficient</label>
                        <input type="number" name="coefficient" class="form-control" min="1" required>
                    </div>
                    {{-- Liaison au Module Parent --}}
                    <div class="form-group">
                        <label>Module parent</label>
                        <select name="module_id" class="form-control" required>
                            <option value="">Sélectionner un module</option>
                            {{-- La variable $modules est nécessaire ici --}}
                            @foreach($modules as $module)
                                <option value="{{ $module->id }}">{{ $module->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- Assignation des Professeurs (Sélection Multiple) --}}
                    <div class="form-group">
                        <label>Assigner un ou des Professeurs (Max 2)</label>
                        
                        {{-- ✅ AJOUTER LA CLASSE POUR LE CIBLAGE JS --}}
                        <select name="profs[]" id="profs-select" class="form-control select2-profs" multiple="multiple"> 
                            {{-- L'option vide n'est plus nécessaire avec Select2 multiple --}}
                            
                            @foreach($profs as $prof)
                                <option value="{{ $prof->id }}">{{ $prof->first_name }} {{ $prof->last_name }}</option>
                            @endforeach
                        </select>
                        
                        {{-- 💡 REMARQUE : Select2 gère les cases à cocher et la sélection multiple sans bouton de validation supplémentaire --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Enregistrer le cours</button>
                    <button class="btn btn-secondary" data-dismiss="modal" type="button">Annuler</button>
                </div>
            </form>

        </div>
    </div>

    {{-- Modal Modification --}}
    @foreach($courses as $course) 
        {{-- L'ID du modal utilise l'ID du cours --}}
        <div class="modal fade" id="editCourseModal{{ $course->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">

                {{-- ✅ CORRECTION ROUTE : Pointer vers courses.update avec l'ID du cours --}}
                <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT') 

                    <div class="modal-header">
                        {{-- ✅ CORRECTION TITRE : Afficher le nom du cours --}}
                        <h5 class="modal-title">Modifier le cours : {{ $course->nom }}</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">

                        {{-- Nom du Cours --}}
                        <div class="form-group">
                            <label>Nom du cours</label>
                            {{-- Afficher la valeur actuelle du cours --}}
                            <input type="text" name="nom" class="form-control" value="{{ old('nom', $course->nom) }}" required>
                        </div>
                        
                        {{-- Coefficient --}}
                        <div class="form-group">
                            <label>Coefficient</label>
                            {{-- Afficher la valeur actuelle du coefficient --}}
                            <input type="number" name="coefficient" class="form-control" min="1" value="{{ old('coefficient', $course->coefficient) }}" required>
                        </div>

                        {{-- Liaison au Module Parent --}}
                        <div class="form-group">
                            <label>Module Parent</label>
                            <select name="module_id" class="form-control" required>
                                <option value="">Sélectionner un module</option>
                                {{-- On itère sur la liste des modules disponibles ($modules) --}}
                                @foreach($modules as $module)
                                    <option value="{{ $module->id }}" 
                                        {{-- Sélectionner le module actuel du cours --}}
                                        {{ old('module_id', $course->module_id) == $module->id ? 'selected' : '' }}>
                                        {{ $module->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Assignation des Professeurs (Utilisation de Select2) --}}
                        <div class="form-group">
                            <label>Assigner un ou des Professeurs (Max 2)</label>
                            {{-- ID unique requis pour Select2 dans chaque modale --}}
                            <select name="profs[]" id="profs-select-{{ $course->id }}" class="form-control select2-profs" multiple="multiple"> 
                                @foreach($profs as $prof)
                                    <option value="{{ $prof->id }}"
                                        {{-- ✅ SÉLECTION MULTIPLE : Vérifie si ce prof est déjà associé au cours --}}
                                        {{ $course->profs->contains($prof->id) ? 'selected' : '' }}>
                                        {{ $prof->first_name }} {{ $prof->last_name }}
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

