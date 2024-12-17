<!-- Index page for listing teams in a competition -->
@extends('layouts.layout')

@section('title', 'Équipes')

@section('content')
    <!-- Heading displaying the competition name -->
    <h1>Liste des équipes pour {{ $competition->name }}</h1>
    <ul>
        <!-- Loop through each team and display its name with a link to view details -->
        @foreach($teams as $team)
            <li>{{ $team->name }} - <a href="{{ route('teams.show', [$competition->id, $team->id]) }}">Voir les détails</a></li>
        @endforeach
    </ul>

    <!-- Link to create a new team if the user has permission -->
    @can('create-team', $competition)
        <a href="{{ route('teams.create', $competition->id) }}">Créer une équipe</a>
    @endcan
@endsection
