@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-14 col-md-offset-0">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3><i class="fa fa-bar-chart" aria-hidden="true"></i> Team Stats</h3>
                    </div>
                    <div class="panel-body">
                        <!-- Informations générales sur l'équipe -->
                        <div class="page-header">
                            <h1>
                                <i class="fa fa-users" aria-hidden="true"></i> {{ $team->name }}
                            </h1>
                            <div class="well">
                                <small>
                                    Submissions: <span class="label label-primary"> {{ $totalSubmissions }} </span> <br>
                                    Accuracy: <span class="label label-success"> {{ $accuracy }} %</span>
                                </small>
                            </div>
                        </div>

                        <!-- Résumé des soumissions -->
                        <h3><i class="fa fa-sticky-note" aria-hidden="true"></i> Summary</h3>
                        <div class="well">
                            <h5>Accepted Solutions: {{ $acceptedSubmissions }}</h5>
                            <h5>Wrong Submissions: {{ $wrongSubmissions }}</h5>
                            <h5>Compile Errors: {{ $compileErrors }}</h5>
                            <h5>Time Limit Exceeded: {{ $timeLimitExceeded }}</h5>
                            <h5>Run Errors: {{ $runErrors }}</h5>
                        </div>
                        <hr>

                        <!-- Liste des problèmes résolus -->
                        <h3><i class="fa fa-check-square-o" aria-hidden="true"></i> Solved Problems</h3>
                        @if($solvedProblems->isNotEmpty())
                            @foreach($solvedProblems as $problem)
                                <p>{{ $problem->name }}</p>
                            @endforeach
                        @else
                            <p>No problems solved yet.</p>
                        @endif
                        <hr>

                        <!-- Graphique des statistiques -->
                        <h3><i class="fa fa-line-chart" aria-hidden="true"></i> Submission Graph</h3>
                        <div>
                            {!! Chartist::renderCanvas('teamSubmissionChart') !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Scripts pour rendre les graphiques -->
    {!! Chartist::renderScripts('teamSubmissionChart') !!}
@endsection
