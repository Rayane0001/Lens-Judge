@extends('layouts.layout')

@section('title', 'Détails de l\'équipe - ' . $team->name)

@section('content')
    <div class="container mt-4">
        @can('view-team', $team)
            <!-- Titre -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h3>{{ $team->name }}</h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><strong>Nombre de participants :</strong> {{ $team->participants->count() }}</li>
                        <li><strong>Nombre de problèmes résolus :</strong> {{ $team->solved_problems_count }}</li>
                        <li><strong>Nombre de points :</strong> {{ $team->points }}</li>
                    </ul>
                </div>
            </div>

            <!-- Liste des participants -->
            <div class="card mb-4">
                <div class="card-header bg-secondary text-white">
                    <h4>Liste des Participants</h4>
                </div>
                <div class="card-body">
                    @if($team->participants->isEmpty())
                        <p>Aucun participant dans cette équipe.</p>
                    @else
                        <ul class="list-group">
                            @foreach($team->participants as $participant)
                                <li class="list-group-item">{{ $participant->name }}</li>
                            @endforeach
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <!-- Liste des problèmes (optionnel) -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h4>Problèmes Résolus</h4>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach($team->problems as $problem)
                            <li class="list-group-item">
                                {{ $problem->name }} - Score : {{ $problem->score }} -
                                @if($problem->solved)
                                    <span class="text-success">Résolu</span>
                                @else
                                    <span class="text-danger">Non résolu</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Actions pour les coaches et administrateurs -->
            @can('manage-team', $team)
                <div class="mt-4">
                    <a href="{{ route('teams.edit', [$competition->id, $team->id]) }}" class="btn btn-warning">Modifier l'équipe</a>
                    <form method="POST" action="{{ route('teams.destroy', [$competition->id, $team->id]) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Supprimer cette équipe ?')">Supprimer l'équipe</button>
                    </form>
                </div>
            @endcan
        @else
            <div class="alert alert-danger">
                Vous n'avez pas la permission de voir les détails de cette équipe.
            </div>
        @endcan
    </div>
@endsection
