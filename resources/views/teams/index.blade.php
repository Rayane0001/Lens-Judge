@extends('layouts.layout')

@section('content')
    <h1>Équipes pour la compétition : {{ $competition->name }}</h1>

    <a href="{{ route('teams.create', $competition->id) }}" class="btn btn-success">Ajouter une équipe</a>

    <ul>
        @foreach ($teams as $team)
            <li>
                {{ $team->name }} - {{ $team->country_code }}
                <a href="{{ route('teams.edit', [$competition->id, $team->id]) }}">Modifier</a>
                <form method="POST" action="{{ route('teams.destroy', [$competition->id, $team->id]) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Supprimer cette équipe ?')">Supprimer</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
