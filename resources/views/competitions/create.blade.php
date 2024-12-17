@extends('layouts.layout')

@section('content')
    <!-- Display the title for creating a competition -->
    <h1>Créer une compétition</h1>

    <!-- Include the competition form partial with specific parameters -->
    @include('competitions.form', [
        'action' => route('competitions.store'), // Set the form action to the competition store route
        'isUpdate' => false, // Indicate that this is not an update form
        'buttonText' => 'Créer' // Set the button text to "Créer"
    ])
@endsection
