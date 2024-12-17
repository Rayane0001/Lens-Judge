@extends('layouts.layout')

@section('title', 'Leaderboard')

@section('content')
    <div class="container mt-4">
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
                        <th scope="col">Submissions</th>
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

                            // Générer des soumissions fictives pour la démonstration
                            $submissions = [
                                ['status' => 'correct_first'],  // Correct et premier
                                ['status' => 'wrong'],          // Faux
                                ['status' => 'correct'],        // Correct mais pas premier
                                ['status' => 'wrong'],          // Faux
                            ];
                        @endphp
                        <tr>
                            <!-- Rank avec couleur -->
                            <td class="{{ $rankColor }}">{{ $index + 1 }}</td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->score }}</td>
                            <td>
                                <!-- Simulation des soumissions -->
                                @foreach($submissions as $submission)
                                    @php
                                        // Définir la couleur des soumissions
                                        $submissionColor = match($submission['status']) {
                                            'correct_first' => 'bg-success text-white',  // Vert foncé
                                            'correct' => 'bg-success-light text-dark',  // Vert clair
                                            'wrong' => 'bg-danger text-white',          // Rouge
                                            default => 'bg-light text-dark',
                                        };
                                    @endphp
                                    <span class="badge {{ $submissionColor }} mx-1">
                                            @if($submission['status'] === 'correct_first')
                                            ✓1
                                        @elseif($submission['status'] === 'correct')
                                            ✓
                                        @elseif($submission['status'] === 'wrong')
                                            ✗
                                        @endif
                                        </span>
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
