@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading"><h3><i class="fa fa-trophy" aria-hidden="true"></i> Leaderboard</h3></div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Team</th>
                                    <th>Score</th>
                                    <th>Problems</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($teams as $index => $team)
                                    <tr class="leaderboard-row"
                                        style="background-color: {{ $index == 0 ? 'darkgreen' : ($team->is_solved ? 'lightgreen' : 'red') }}">
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>
                                            <img src="https://www.countryflags.io/{{ strtolower($team->country_code) }}/shiny/32.png" alt="{{ $team->country }}" />
                                            {{ $team->name }}
                                        </td>
                                        <td>
                                            <strong>{{ $team->solved_count }}</strong> / {{ $team->score }}
                                        </td>
                                        <td>
                                            @foreach($team->problems as $problem)
                                                <div>
                                                    <strong>Problem {{ $problem->number }}</strong>
                                                    ({{ $problem->tries }} tries, {{ $problem->time }} min)
                                                </div>
                                            @endforeach
                                        </td>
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
