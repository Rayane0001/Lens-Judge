@extends('layouts.layout')

@section('title', 'Competitions')

@section('content')
    @can('manage-competitions')
        <button>Ajouter une compétition</button>
    @endcan

    @foreach($competitions as $competition)
        <x-competition :competition="$competition"></x-competition>
        @can('view-competition', $competition)
            <a href="{{ route('competitions.show', $competition->id) }}">Voir les détails</a>
        @endcan
    @endforeach
@endsection
