<!-- Home page displaying a list of available programming competitions -->
@extends('layouts.layout')

@section('title', 'Accueil')

@section('content')
    <x-banner title="Bienvenue" subtitle="Liste des compétitions de programmation" />

    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white rounded-4">
                <h3><i class="fa fa-trophy" aria-hidden="true"></i> Compétitions disponibles</h3>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse ($competitions as $competition)
                        <li class="list-group-item mb-3 rounded-3 shadow-sm">
                            <!-- Links to view, edit, and delete a competition -->
                            <a href="{{ route('competitions.show', $competition->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('competitions.edit', $competition->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('competitions.destroy', $competition->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>

                            <!-- Competition description and date -->
                            <p class="mb-1 text-muted">{{ $competition->description }}</p>
                            <small class="text-secondary">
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

    @can('manage-competition')
        <div class="container mt-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h3><i class="fa fa-cogs" aria-hidden="true"></i> Gestion des Compétitions</h3>
                </div>
                <div class="card-body">
                    <!-- Button to create a new competition -->
                    <a href="{{ route('competitions.create') }}" class="btn btn-success mb-2">
                        <i class="fa fa-plus"></i> Créer une nouvelle compétition
                    </a>
                    <ul class="list-group">
                        @foreach ($competitions as $competition)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $competition->name }}</span>
                                <div>
                                    <!-- Links to edit and delete a competition -->
                                    <a href="{{ route('competitions.edit', $competition->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Modifier
                                    </a>
                                    <form action="{{ route('competitions.destroy', $competition->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette compétition ?')">
                                            <i class="fa fa-trash"></i> Supprimer
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endcan
@endsection
