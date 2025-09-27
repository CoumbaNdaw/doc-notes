@extends('layouts.app')

@section('content')
<h1 class="mb-4">📒 Liste des notes</h1>

@if($notes->count())
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>content</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notes as $note)
                <tr>
                    <td>{{ $note->id }}</td>
                    <td>
                        <a href="{{ route('show', $note->id) }}" class="text-decoration-none">
                            {{ $note->title }}
                        </a>
                    </td>
                    <td>{{ Str::limit($note->content, 50) }}</td> <!-- 👈 limite à 50 caractères -->
                    <td>
                        <a href="{{ route('show', $note->id) }}" class="btn btn-success btn-sm">✏️ Voir</a>
                        <a href="{{ route('edit', $note->id) }}" class="btn btn-warning btn-sm">✏️ Modifier</a>

                        <form action="{{ route('destroy', $note->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette note ?')">
                                ❌ Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <div class="alert alert-info">Aucune note trouvée.</div>
@endif
@endsection
