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
                                <h4>Liste des années scolaires</h4>

                                {{-- Message de succès --}}
                                @if(session('success'))
                                    <div id="successMessage"
                                        style="color: #155724; background-color: #d4edda; border: none;
                                        padding: 10px; border-radius: 5px;">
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
                                <button class="btn btn-success" data-toggle="modal" data-target="#addYearModal">
                                    <i class="fas fa-plus"></i> Ajouter une année
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">

                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Libellé</th>
                                            <th>Date de création</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($years as $year)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $year->nom }}</td>
                                                    <td>{{ $year->created_at->format('d/m/Y') }}</td>
                                                    <td>
                                                        {{-- DELETE --}}
                                                        <form action="{{ route('school_years.destroy', $year->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Supprimer cette année ?')" class="d-inline">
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
                                                        Aucune année scolaire trouvée.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                    <div class="mt-3">
                                        {{ $years->links() }}
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>
    </div>

    {{-- MODAL AJOUT --}}
    <div class="modal fade" id="addYearModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">

            <form action="{{ route('school_years.store') }}" method="POST" class="modal-content">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une année scolaire</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        &times;
                    </button>
                </div>

                <div class="modal-body">

                    <div class="form-group">
                        <label>Libellé de l'année scolaire</label>
                        <input type="text" name="nom" class="form-control"
                            placeholder="Ex : 2023-2024" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                    <button class="btn btn-secondary" data-dismiss="modal" type="button">Annuler</button>
                </div>

            </form>

        </div>
    </div>

@endsection
