@extends('layouts.layout')

@section('content')
    @can('view-teams', $competition)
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
    @else
        <div class="alert alert-danger">
            Vous n'avez pas la permission de voir la liste des équipes pour cette compétition.
        </div>
    @endcan
@endsection
