@extends('layouts.layout')

@section('content')
    <div class="container">
        @can('create-team', $competition)
            <h1>Créer une nouvelle équipe pour la compétition "{{ $competition->name }}"</h1>

            <form action="{{ route('teams.store', $competition->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nom de l'équipe</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="country_code" class="form-label">Code pays</label>
                    <input type="text" name="country_code" id="country_code" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Créer l'équipe</button>
            </form>

            <a href="{{ route('teams.index', $competition->id) }}" class="btn btn-secondary mt-3">Retour à la liste des équipes</a>
        @else
            <div class="alert alert-danger">
                Vous n'avez pas la permission de créer une équipe pour cette compétition.
            </div>
        @endcan
    </div>
@endsection
