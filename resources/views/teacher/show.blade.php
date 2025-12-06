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

                <div class="row">
                    <div class="col-12">

                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                        <h2 class="mb-3">
                                            Notes du cours : {{ $course->nom }}  
                                            <small class="text-muted">({{ $module->nom }})</small>
                                        </h2>
                                        <a href="{{ route('teacher.index')}}" class="btn btn-warning mb-3">
                                            ← Retour
                                        </a>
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
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Élève</th>
                                                <th>Note</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach($students as $student)
                                                @php
                                                    $note = $student->noteForCourse($course->id);
                                                @endphp

                                                <tr>
                                                    <td>{{ $student->nom }}</td>

                                                    <td>{{ $note?->note ?? '—' }}</td>

                                                    <td>
                                                        <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#editNoteModal{{ $student->id }}_{{ $course->id }}">
                                                            Modifier
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>

    {{-- Boucle pour générer les modals à part --}}
    @foreach($students as $student)
        @php
            $note = $student->noteForCourse($course->id)?->note ?? 0;
        @endphp
        <div class="modal fade" id="editNoteModal{{ $student->id }}_{{ $course->id }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <form action="{{ route('teacher.notes.update', ['course' => $course->id, 'student' => $student->id]) }}" method="POST" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Modifier la note de {{ $student->nom }} {{ $student->prenom }}</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="number" name="note" class="form-control" value="{{ $note }}" min="0" max="20" required>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Enregistrer</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <script>
        function openModal(student_id, name, note) {
            document.getElementById('modal_student_id').value = student_id;
            document.getElementById('modal_student_name').value = name;
            document.getElementById('modal_note').value = note ?? '';

            let modal = new bootstrap.Modal(document.getElementById('noteModal'));
            modal.show();
        }
    </script>

@endsection
