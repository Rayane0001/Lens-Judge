@extends('layouts.layout')

@section('title', 'Modifier l\'équipe')

@section('content')
    @can('edit-team', $team)
        <h1>Modifier l'équipe {{ $team->name }}</h1>
        <form action="{{ route('teams.update', [$competition->id, $team->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <label for="name">Nom de l'équipe :</label>
            <input type="text" name="name" value="{{ $team->name }}" required>

            <label for="country_code">Code pays :</label>
            <input type="text" name="country_code" value="{{ $team->country_code }}" required>

            <button type="submit">Mettre à jour l'équipe</button>
        </form>
    @else
        <p>Vous n'avez pas l'autorisation de modifier cette équipe.</p>
    @endcan
@endsection
