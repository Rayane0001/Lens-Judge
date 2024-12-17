@extends('layouts.layout')

@section('title', 'Détails de l\'équipe')

@section('content')
    @if(Gate::allows('view-team', $team))
        <h1>Détails de l'équipe {{ $team->name }}</h1>
        <ul>
            <li>Nom : {{ $team->name }}</li>
            <li>Pays : {{ $team->country_code }}</li>
            <li>Participants : {{ $team->participants->count() }}</li>
        </ul>
    @else
        <p>Vous n'avez pas l'autorisation de voir les détails de cette équipe.</p>
    @endif
@endsection
