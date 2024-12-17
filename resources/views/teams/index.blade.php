@extends('layouts.layout')

@section('title', 'Équipes')

@section('content')
    <h1>Liste des équipes pour {{ $competition->name }}</h1>
    <ul>
        @foreach($teams as $team)
            <li>{{ $team->name }} - <a href="{{ route('teams.show', [$competition->id, $team->id]) }}">Voir les détails</a></li>
        @endforeach
    </ul>

    @can('create-team', $competition)
        <a href="{{ route('teams.create', $competition->id) }}">Créer une équipe</a>
    @endcan
@endsection
