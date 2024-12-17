@extends('layouts.layout')

@section('title', 'Accueil')

@section('content')
    <!-- Section Bannière -->
    <x-banner title="Bienvenue" subtitle="Liste des compétitions de programmation" />

    <!-- Section Liste des Compétitions -->
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3><i class="fa fa-trophy" aria-hidden="true"></i> Compétitions disponibles</h3>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse ($competitions as $competition)
                        <li class="list-group-item">
                            <a href="{{ route('competitions.show', $competition->id) }}" class="font-weight-bold text-dark">
                                {{ $competition->name }}
                            </a>
                            <p class="mb-1 text-muted">{{ $competition->description }}</p>
                            <small class="text-secondary">
                                 <i class="fa fa-clock"></i> Se déroule le : {{ \Carbon\Carbon::parse($competition->registration_start_date)->format('d F Y, H:i') }}
                                <i class="fa fa-clock"></i> Se déroule le : {{ \Carbon\Carbon::parse($competition->registration_end_date)->format('d F Y, H:i') }}
                                <i class="fa fa-clock"></i> Se déroule le : {{ \Carbon\Carbon::parse($competition->competition_date)->format('d F Y, H:i') }}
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
