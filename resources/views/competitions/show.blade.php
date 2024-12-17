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
                            <th scope="col">Solved Problems</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($teams as $index => $team)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $team->name }}</td>
                                <td>{{ $team->score }}</td>
                                <td>{{ $team->solved_count }}</td>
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
