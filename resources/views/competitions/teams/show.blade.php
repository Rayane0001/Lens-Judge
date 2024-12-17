@extends('layouts.layout')

@section('title', 'Team: ' . $team->name)

@section('content')
    <div class="container mt-5 py-5">
        <h1 class="my-4">{{ $team->name }}</h1>
        <p><strong>Description:</strong> {{ $team->description }}</p>
        <div class="d-flex flex-column justify-content-center align-items-center">
            <img style="max-height:30%;max-width: 30%; margin-top: 4%;" src="{{ asset($team->visuel ?? '') }}">
            <a href="{{ route('teams.index', ['id' => $team->id_competition]) }}" class="btn btn-secondary h-50 mt-5">Back to Teams List</a>
        </div>

@endsection
