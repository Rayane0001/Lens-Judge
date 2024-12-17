@extends('layouts.layout')

@section('content')
    <!-- Display the title for editing a competition -->
    <h1>Modifier une compétition</h1>

    <!-- Include the competition form partial with specific parameters for updating -->
    @include('competitions.form', [
        'action' => route('competitions.update', $competition), // Set the form action to the competition update route
        'isUpdate' => true, // Indicate that this is an update form
        'buttonText' => 'Mettre à jour' // Set the button text to "Mettre à jour"
    ])
@endsection
