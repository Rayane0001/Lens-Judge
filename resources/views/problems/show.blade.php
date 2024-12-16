@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-14 col-md-offset-0">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h3><i class="fa fa-bar-chart" aria-hidden="true"></i> Problem Summary</h3>
                    </div>
                    <div class="panel-body">
                        <!-- Titre du problème avec nombre de soumissions -->
                        <div class="page-header">
                            <h1>{{ $prob->name }}
                                <small>
                                    <span class="label label-primary">{{ $total }} Submissions</span>
                                </small>
                            </h1>
                            <!-- Niveau de difficulté -->
                            DIFFICULTY:
                            @if($fuzz == 1)
                                <span class="label label-success">VERY EASY</span>
                            @elseif($fuzz == 2)
                                <span class="label label-primary">EASY</span>
                            @elseif($fuzz == 3)
                                <span class="label label-warning">MEDIUM</span>
                            @elseif($fuzz == 4)
                                <span class="label label-danger">HARD</span>
                            @else
                                <span class="label label-info">NOT LABELLED</span>
                            @endif
                        </div>

                        <!-- Résumé des contraintes -->
                        <h3>Summary</h3>
                        <h5>Time Limit: {{ $prob->timelimit ?? 'No Limit' }}</h5>
                        <h5>Memory Limit: {{ $prob->memlimit ?? 'No Limit' }}</h5>
                        <h5>Output Limit: {{ $prob->outputlimit ?? 'No Limit' }}</h5>
                        <h5>Special Run: {{ $prob->special_run ?? 'No' }}</h5>
                        <hr>

                        <!-- Graphique des soumissions -->
                        {!! $pie->render() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
