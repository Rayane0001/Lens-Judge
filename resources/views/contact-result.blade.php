<!-- Contact result page displaying a success message after form submission -->
@extends('layouts.layout')

@section('content')
    <div class="container mr-5 p-5">
        <div class="alert alert-success" role="alert">
            <!-- Heading for the success message -->
            <h2>Message envoyé</h2>
            <!-- Paragraph displaying the user's name -->
            <p>Merci pour votre message, <strong>{{ $data['name'] }}</strong>.</p>
            <!-- Paragraph displaying the user's email -->
            <p>Nous vous répondrons à l'adresse : <strong>{{ $data['email'] }}</strong></p>
            <!-- Paragraph displaying the user's message -->
            <p>Votre message : <em>{{ $data['message'] }}</em></p>
        </div>
    </div>
@endsection
