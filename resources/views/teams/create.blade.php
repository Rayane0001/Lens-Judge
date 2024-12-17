<!-- Create team page for a competition -->
@extends('layouts.layout')

@section('title', 'Créer une équipe')

@section('content')
    @can('create-team', $competition)
        <!-- Form to create a new team -->
        <h1>Créer une équipe pour {{ $competition->name }}</h1>
        <form action="{{ route('teams.store', $competition->id) }}" method="POST">
            @csrf
            <!-- Team name input field -->
            <label for="name">Nom de l'équipe :</label>
            <input type="text" name="name" required>

            <!-- Country code input field -->
            <label for="country_code">Code pays :</label>
            <input type="text" name="country_code" required>

            <!-- Submit button -->
            <button type="submit">Créer l'équipe</button>
        </form>
    @else
        <!-- Message displayed if the user does not have permission -->
        <p>Vous n'avez pas l'autorisation de créer une équipe pour cette compétition.</p>
    @endcan
@endsection
