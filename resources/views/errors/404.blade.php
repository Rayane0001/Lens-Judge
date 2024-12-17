<!-- Error 404 page displaying a not found error message -->
@extends('layouts.layout')

@section('title', 'Erreur 404')

@section('content')
    <!-- Banner component with error title and subtitle -->
    <x-banner title="Erreur 404" subtitle="Une erreur est survenue..." />

    <div class="container mt-4">
        <div class="card">
            <!-- Card header with error message -->
            <div class="card-header bg-primary text-white">
                <h3>Skill issue...</h3>
            </div>
        </div>
    </div>
@endsection
