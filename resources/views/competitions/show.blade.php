@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3><i class="fa fa-trophy" aria-hidden="true"></i> {{ $competition->name }}</h3>
                    </div>
                    <div class="panel-body">
                        <p>{{ $competition->description }}</p>

                        <!-- Table for Leaderboard -->
                        <h3><i class="fa fa-trophy" aria-hidden="true"></i> Leaderboard</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Team</th>
                                    <th>Score</th>
                                    @foreach(range('A', 'K') as $letter)
                                        <th>{{ $letter }}</th>
                                    @endforeach
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($teams as $index => $team)
                                    <tr class="leaderboard-row"
                                        style="background-color: {{ $index == 0 ? 'gold' : ($team->is_solved ? 'lightgreen' : 'lightcoral') }}">
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>
                                            <img src="https://www.countryflags.io/{{ strtolower($team->country_code) }}/shiny/32.png" alt="{{ $team->country }}" />
                                            {{ $team->name }}
                                        </td>
                                        <td><strong>{{ $team->score }}</strong></td>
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
            </div>
        </div>
    </div>
@endsection
