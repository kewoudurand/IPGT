@extends('layouts/admin')


@section('space-work')

    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-body">

                <div class="row">
                    <div class="col-12">

                        <div class="card">
                           <div class="card-header d-flex justify-content-between align-items-center">
                                <h4>Liste des élèves</h4>
                                @if(session('success'))
                                    <div id="successMessage" style="color: #155724; background-color: #d4edda; border: none; padding: 10px; border-radius: 5px;">
                                        {{ session('success') }}
                                    </div>
                                    <script>
                                        setTimeout(function() {
                                            const msg = document.getElementById('successMessage');
                                            if(msg) msg.remove();
                                        }, 3000);
                                    </script>
                                @endif
                                <button type="submit" class="btn btn-success" data-toggle="modal" data-target="#exampleModal">
                                    <i class="fas fa-plus"></i> Ajouter un élève
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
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
                                                    <td>{{ $student->nom }}</td>
                                                    <td>{{ $student->prenom }}</td>
                                                    <td>{{ $student->date_naissance->format('d/m/Y') }}</td>
                                                    <td>{{ $student->email ?? '-' }}</td>
                                                    <td>{{ $student->telephone ?? '-' }}</td>
                                                    <td>{{ $student->annee->name ?? '-' }}</td>
                                                    <td class="d-flex">
                                                        {{-- Modifier --}}
                                                        <button class="btn btn-warning btn-sm px-3 m-1" data-toggle="modal" data-target="#editStudentModal{{ $student->id }}">
                                                            <i class="fas fa-edit"></i> Modifier
                                                        </button>

                                                        {{-- Supprimer --}}
                                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="m-1">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger btn-sm px-3" onclick="return confirm('Supprimer cet élève ?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>

                                                {{-- Modal Edit Student --}}
                                                @include('students.partials.edit_modal', ['student' => $student])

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


@endsection