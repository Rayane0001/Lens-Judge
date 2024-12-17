<!-- About page displaying information about the site -->
@extends('layouts.layout')

@section('content')
    <div class="banner mt-0 bg-primary text-white text-center py-5 mb-4 rounded">
        <!-- Heading for the about section -->
        <h2 class="display-4">À propos</h2>

        <!-- Paragraph displaying the about text or a default message -->
        <p class="lead">{{ $aboutText ?? 'Bienvenue sur notre site de juges automatiques pour les compétitions de programmation. Notre mission est de simplifier et automatiser les évaluations de code.' }}</p>
    </div>
@endsection
