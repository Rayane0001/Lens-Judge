@extends('layouts.layout')

@section('title', 'Team: ' . $team->name)

@section('content')
    <div class="container">
        <h1 class="my-4">{{ $team->name }}</h1>
        <p><strong>Description:</strong> {{ $team->description }}</p>
        <img src="{{assets($team->visuel ?? "")}}">
        <a href="{{ route('teams.index') }}" class="btn btn-secondary">Back to Teams List</a>
    </div>
@endsection
