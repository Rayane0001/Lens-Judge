<!-- Edit team page for a competition -->
@extends('layouts.layout')

@section('title', 'Modifier l\'équipe')

@section('content')
    @can('edit-team', $team)
        <!-- Form to edit an existing team -->
        <h1>Modifier l'équipe {{ $team->name }}</h1>
        <form action="{{ route('teams.update', [$competition->id, $team->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <!-- Team name input field with current value -->
            <label for="name">Nom de l'équipe :</label>
            <input type="text" name="name" value="{{ $team->name }}" required>

            <!-- Country code input field with current value -->
            <label for="country_code">Code pays :</label>
            <input type="text" name="country_code" value="{{ $team->country_code }}" required>

            <!-- Submit button to update the team -->
            <button type="submit">Mettre à jour l'équipe</button>
        </form>
    @else
        <!-- Message displayed if the user does not have permission -->
        <p>Vous n'avez pas l'autorisation de modifier cette équipe.</p>
    @endcan
@endsection
