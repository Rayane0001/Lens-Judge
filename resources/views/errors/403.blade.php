@extends('layouts.layout')

@section('title', 'Erreur 403')

@section('content')
    <x-banner title="Erreur 403" subtitle="Une erreur est survenue..." />

    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3>Vous n'avez pas la permission de voir cette page.</h3>
            </div>
            <div class="card-body">
                <img src="{{ Vite::asset('resources/img/mario-stare.png') }}">
            </div>
        </div>
    </div>
@endsection
