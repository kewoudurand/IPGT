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
                                <h4>Liste du personnel</h4>
                                    @if(session('success'))
                                        <div id="successMessage" class=""  style="color: #155724; background-color: #d4edda; border: none; padding: 10px; border-radius: 5px;">
                                            {{ session('success') }}
                                        </div>
                                        <script>
                                            // Supprimer le message après 3 secondes (3000ms)
                                            setTimeout(function() {
                                                const msg = document.getElementById('successMessage');
                                                if(msg) msg.remove();
                                            }, 3000);
                                        </script>
                                    @endif
                                <button type="submit" class="btn btn-success" data-toggle="modal" data-target="#exampleModal"><i class="fas fa-plus"></i> Ajouter un personnel</button>
                            </div>
                            {{-- FILTRE PAR ROLE --}}
                            <form method="GET" action="{{ route('admin.index') }}" class="mb-3 d-flex mx-4">

                                <select name="role" class="form-control w-25 mr-2">
                                    <option value="">-- Tous les rôles --</option>
                                    <option value="prof" {{ request('role') == 'prof' ? 'selected' : '' }}>Professeurs</option>
                                    <option value="secretaire" {{ request('role') == 'secretaire' ? 'selected' : '' }}>Secrétaires</option>
                                </select>

                                <button class="btn btn-primary">
                                    Filtrer
                                </button>

                                    <a href="{{ route('admin.users.export') }}" class="btn btn-success mx-2">
                                        Export Excel
                                    </a>
                            </form>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nom</th>
                                                <th>Prenom</th>
                                                <th>Email</th>
                                                <th>Rôle</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($users  as $user)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $user->frist_name }}</td>
                                                    <td>{{ $user->last_name }}</td>
                                                    <td>{{ $user->email }}</td>
                                                    <td>
                                                        <span class="badge badge-primary">
                                                            {{ ucfirst($user->role) }}
                                                        </span>
                                                    </td>
                                                    <td class="d-flex">
                                                        {{-- Modifier --}}
                                                        <button class="btn btn-warning btn-sm px-3 m-1" data-toggle="modal" data-target="#editUserModal{{ $user->id }}">
                                                            <i class="fas fa-edit"></i> Modifier
                                                        </button>


                                                        {{-- Supprimer --}}
                                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-danger btn-sm px-3 m-1" onclick="return confirm('Supprimer cet utilisateur ?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>

                                                    </td>
                                                </tr>

                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        Aucun utilisateur trouvé.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <div class="mt-3">
                                        {{ $users->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>

    <!-- Modal with form -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="formModal">Ajouter un personnel</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="card-body">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.users.store') }}">
                    @csrf

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="frist_name">First Name</label>
                            <input id="frist_name" type="text" 
                                class="form-control @error('frist_name') is-invalid @enderror" 
                                name="frist_name" 
                                value="{{ old('frist_name') }}" autofocus>
                            
                            @error('frist_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group col-6">
                            <label for="last_name">Last Name</label>
                            <input id="last_name" type="text" 
                                class="form-control @error('last_name') is-invalid @enderror" 
                                name="last_name" 
                                value="{{ old('last_name') }}">
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            name="email" 
                            value="{{ old('email') }}">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="password" class="d-block">Password</label>
                            <input id="password" type="password" 
                                class="form-control pwstrength @error('password') is-invalid @enderror" 
                                data-indicator="pwindicator" name="password">
                            <div id="pwindicator" class="pwindicator">
                                <div class="bar"></div>
                                <div class="label"></div>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group col-6">
                            <label for="password2" class="d-block">Password Confirmation</label>
                            <input id="password2" type="password" class="form-control" name="password_confirmation">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
                            <option value="">-- Sélectionner un rôle --</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="secretaire" {{ old('role') == 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
                            <option value="prof" {{ old('role') == 'prof' ? 'selected' : '' }}>Professeur</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            Register
                        </button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- Modal Edit User -->
    @foreach($users as $user)
        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Modifier un utilisateur</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="card-body">

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="form-group col-6">
                                    <label for="frist_name">First Name</label>
                                    <input id="frist_name" type="text" 
                                        class="form-control"
                                        name="frist_name" 
                                        value="{{ old('frist_name', $user->frist_name) }}">
                                </div>

                                <div class="form-group col-6">
                                    <label for="last_name">Last Name</label>
                                    <input id="last_name" type="text" 
                                        class="form-control"
                                        name="last_name" 
                                        value="{{ old('last_name', $user->last_name) }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input id="email" type="email" 
                                    class="form-control"
                                    name="email"
                                    value="{{ old('email', $user->email) }}">
                            </div>

                            <div class="row">
                                <div class="form-group col-6">
                                    <label for="password">Nouveau mot de passe</label>
                                    <input id="password" type="password" 
                                        class="form-control"
                                        name="password">
                                    <small class="text-muted">Laissez vide pour ne pas changer.</small>
                                </div>

                                <div class="form-group col-6">
                                    <label for="password_confirmation">Confirmation</label>
                                    <input id="password_confirmation" type="password" 
                                        class="form-control"
                                        name="password_confirmation">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="role">Rôle</label>
                                <select id="role" name="role" class="form-control">
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="secretaire" {{ $user->role == 'secretaire' ? 'selected' : '' }}>Secrétaire</option>
                                    <option value="prof" {{ $user->role == 'prof' ? 'selected' : '' }}>Professeur</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-warning btn-lg btn-block">
                                    Modifier
                                </button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    @endforeach


    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll('.finish-btn');

            buttons.forEach(btn => {
                btn.addEventListener('click', function () {

                    btn.outerHTML = `
                        <span class="badge badge-success p-2">
                            Déjà traité
                        </span>
                    `;
                });
            });
        });
    </script>


@endsection

