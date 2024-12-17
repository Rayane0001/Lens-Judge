@extends('layouts.layout')

@section('title', $competition->name)

@section('content')
    <!-- Display the competition name -->
    <h1>{{ $competition->name }}</h1>

    <!-- Display the competition description -->
    <p><strong>Description :</strong> {{ $competition->description }}</p>

    <!-- Display the competition start date -->
    <p><strong>Date de début :</strong> {{ $competition->start_date }}</p>

    <!-- Display the competition end date -->
    <p><strong>Date de fin :</strong> {{ $competition->end_date }}</p>

    <!-- Link to return to the list of competitions -->
    <a href="{{ route('competitions.index') }}">Retour à la liste des compétitions</a>
@endsection
