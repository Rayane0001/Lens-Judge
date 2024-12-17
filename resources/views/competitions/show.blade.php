@extends('layouts.layout')

@section('title', 'Competition - ' . $competition->name)

@section('content')
    <div class="container mt-4">
        <!-- Competition Title and Description -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h3>{{ $competition->name }} <i class="fa fa-trophy"></i></h3>
            </div>
            <div class="card-body">
                <p>{{ $competition->description }}</p>
            </div>
        </div>

        <!-- Leaderboard -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <h3><i class="fa fa-trophy"></i> Leaderboard</h3>
            </div>
            <div class="card-body">
                <table class="table table-striped text-center">
                    <thead class="thead-dark">
                    <tr>
                        <th scope="col">Rank</th>
                        <th scope="col">Team</th>
                        <th scope="col">Score</th>
                        @foreach(range('A', 'K') as $letter) <!-- Ajout des colonnes A, B, C, ... -->
                        <th scope="col">{{ $letter }}</th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($teams as $index => $team)
                        @php
                            // Définir la couleur en fonction du rang
                            $rankColor = match(true) {
                                $index + 1 <= 4 => 'text-warning', // Jaune
                                $index + 1 <= 8 => 'text-secondary', // Gris
                                $index + 1 <= 12 => 'text-orange', // Bronze
                                default => 'text-white', // Blanc
                            };
                        @endphp
                        <tr>
                            <!-- Rank avec couleur -->
                            <td class="{{ $rankColor }}">{{ $index + 1 }}</td>
                            <td>
                                <a href="{{ route('teams.show', [$competition->id, $team->id]) }}" class="text-decoration-none">
                                    {{ $team->name }}
                                </a>
                            </td>
                            <td>{{ $team->score }}</td>
                            <!-- Affichage des résultats pour chaque problème -->
                            @foreach($team->problems as $problem)
                                <td style="background-color: {{ $problem->solved ? 'green' : 'red' }}">
                                    {{ $problem->score }} ({{ $problem->tries }} tries)
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
