<!-- Show team details page for a competition -->
@extends('layouts.layout')

@section('title', 'Détails de l\'équipe')

@section('content')
    @if(Gate::allows('view-team', $team))
        <!-- Display team details if the user has permission -->
        <h1>Détails de l'équipe {{ $team->name }}</h1>
        <ul>
            <!-- Team name -->
            <li>Nom : {{ $team->name }}</li>
            <!-- Country code -->
            <li>Pays : {{ $team->country_code }}</li>
            <!-- Number of participants -->
            <li>Participants : {{ $team->participants->count() }}</li>
        </ul>
    @else
        <!-- Message displayed if the user does not have permission -->
        <p>Vous n'avez pas l'autorisation de voir les détails de cette équipe.</p>
    @endif
@endsection
