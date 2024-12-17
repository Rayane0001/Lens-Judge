@extends('layouts.layout')

@section('title', 'Erreur 404')

@section('content')
    <x-banner title="Erreur 404" subtitle="Une erreur est survenue..." />

    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Skill issue...</h3>
            </div>
            <div class="card-body">
                <img src="{{ Vite::asset('resources/img/banana.jpg') }}">
            </div>
        </div>
    </div>
@endsection
