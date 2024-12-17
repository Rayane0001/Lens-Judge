@extends('layouts.layout')

@section('title', 'Accueil')

@section('content')
    <!-- Section Bannière -->
    <x-banner title="Bienvenue" subtitle="Liste des compétitions de programmation" />

    <!-- Section Liste des Compétitions -->
    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white rounded-4">
                <h3><i class="fa fa-trophy" aria-hidden="true"></i> Compétitions disponibles</h3>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse ($competitions as $competition)
                        <li class="list-group-item mb-3 rounded-3 shadow-sm">
                            <a href="{{ route('competitions.show', $competition->id) }}" class="font-weight-bold text-dark hover-text-primary d-block mb-2">
                                {{ $competition->name }}
                            </a>
                            <p class="mb-1 text-muted">{{ $competition->description }}</p>
                            <small class="text-secondary">
                                <i class="fa fa-calendar-alt" aria-hidden="true"></i> <span class="font-weight-bold">Inscription démarre :</span> {{ \Carbon\Carbon::parse($competition->registration_start_date)->format('d F Y, H:i') }}<br>
                                <i class="fa fa-calendar-alt" aria-hidden="true"></i> <span class="font-weight-bold">Inscription finit :</span> {{ \Carbon\Carbon::parse($competition->registration_end_date)->format('d F Y, H:i') }}<br>
                                <i class="fa fa-flag-checkered" aria-hidden="true"></i> <span class="font-weight-bold">Compétition :</span> {{ \Carbon\Carbon::parse($competition->competition_date)->format('d F Y, H:i') }}
                            </small>
                        </li>
                    @empty
                        <li class="list-group-item text-center">
                            <em>Aucune compétition disponible pour le moment.</em>
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
