@extends('layouts.layout')

@section('title', 'Competition - ' . $competition->name)

@section('content')
    <div class="container mt-4">
        @can('view-competition', $competition)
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
                            @foreach(range('A', 'K') as $letter)
                                <th scope="col">{{ $letter }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($teams as $index => $team)
                            @php
                                $rankColor = match(true) {
                                    $index + 1 <= 4 => 'text-warning',
                                    $index + 1 <= 8 => 'text-secondary',
                                    $index + 1 <= 12 => 'text-orange',
                                    default => 'text-white',
                                };
                            @endphp
                            <tr>
                                <td class="{{ $rankColor }}">{{ $index + 1 }}</td>
                                <td>
                                    <a href="{{ route('teams.show', [$competition->id, $team->id]) }}" class="text-decoration-none">
                                        {{ $team->name }}
                                    </a>
                                </td>
                                <td>{{ $team->score }}</td>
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
        @else
            <div class="alert alert-danger">
                You do not have permission to view this competition.
            </div>
        @endcan
    </div>
@endsection
