@extends('layouts.layout')

@section('title', 'Competition - ' . $competition->name)

@section('content')
    <div class="container mt-5 py-5">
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
                            <th scope="col">Country</th>
                            <th scope="col">Team</th>
                            <th scope="col">Score</th>
                            @foreach(range('A', 'K') as $letter)
                                <th scope="col">{{ $letter }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($teams as $index => $team)
                            <tr>
                                <td class="{{ $index + 1 <= 4 ? 'text-warning' : 'text-white' }}">{{ $index + 1 }}</td>
                                <td class="text-white"><img src="https://assets.hainaut.xyz/flag/{{ strtolower($team->country_code) ?? 'fr' }}.svg"></td>
                                <td>
                                    <a href="{{ route('teams.show', $team->id) }}" class="text-decoration-none">
                                        {{ $team->name }}
                                    </a>
                                </td>
                                <td>{{ $team->score }}</td>
                                @foreach($team->submissions as $submission)
                                    <td style="background-color: {{ $submission->is_correct ? 'green' : 'red' }}">
                                        {{ $submission->date ?? '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Submit Program Button for Coaches -->
            @can('submitProgram', $competition)
                <div class="mb-4">
                    <form action="{{ route('competitions.challenges.submit', [$competition->id, $challenge->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="solution_file">Solution File</label>
                            <input type="file" name="solution_file" id="solution_file" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success">Submit Program</button>
                    </form>
                </div>
            @endcan
            <!-- Discussion Threads Section -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h3><i class="fa fa-comments"></i> Discussion Threads</h3>
                </div>
                <div class="card-body">
                    @if($competition->threads->isNotEmpty())
                        <ul class="list-group">
                            @foreach($competition->threads as $thread)
                                <li class="list-group-item">
                                    <a href="{{ route('thread', $thread->id) }}" class="text-decoration-none">
                                        <strong>{{ $thread->title }}</strong>
                                    </a>
                                    <p class="text-muted mb-1">{{ Str::limit($thread->description, 100) }}</p>
                                    <span class="text-muted">Date creation: {{ $thread->creation_date }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No discussion threads available yet.</p>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-danger">
                You do not have permission to view this competition.
                <!-- Discussion Threads Section -->
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h3><i class="fa fa-comments"></i> Discussion Threads</h3>
                    </div>
                    <div class="card-body">
                        @if($competition->threads->isNotEmpty())
                            <ul class="list-group">
                                @foreach($competition->threads as $thread)
                                    <li class="list-group-item">
                                        <a href="{{ route('thread', $thread->id) }}" class="text-decoration-none">
                                            <strong>{{ $thread->title }}</strong>
                                        </a>
                                        <p class="text-muted mb-1">{{ Str::limit($thread->description, 100) }}</p>
                                        <span class="text-muted">Date creation: {{ $thread->creation_date }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">No discussion threads available yet.</p>
                        @endif
                    </div>
                </div>
                @endcan
    </div>
@endsection
