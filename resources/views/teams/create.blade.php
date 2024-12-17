@extends('layouts.layout')

@section('title', 'Créer une équipe')

@section('content')
    @can('create-team', $competition)
        <h1>Créer une équipe pour {{ $competition->name }}</h1>
        <form action="{{ route('teams.store', $competition->id) }}" method="POST">
            @csrf
            <label for="name">Nom de l'équipe :</label>
            <input type="text" name="name" required>

            <label for="country_code">Code pays :</label>
            <input type="text" name="country_code" required>

            <button type="submit">Créer l'équipe</button>
        </form>
    @else
        <p>Vous n'avez pas l'autorisation de créer une équipe pour cette compétition.</p>
    @endcan
@endsection
