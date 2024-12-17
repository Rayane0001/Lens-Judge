@extends('layouts.layout')

@section('title', 'Liste des compétitions')

@section('content')
    @auth
        <h1>Liste des compétitions</h1>
        <ul>
            @foreach ($competitions as $competition)
                <li>
                    <a href="{{ route('competitions.show', $competition->id) }}">
                        {{ $competition->name }}
                    </a>
                    @can('manage-competition')
                        <form action="{{ route('competitions.destroy', $competition->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette compétition ?')">Supprimer</button>
                        </form>
                    @endcan
                </li>
            @endforeach
        </ul>
    @else
        <div class="alert alert-danger">
            Vous devez être authentifié pour voir la liste des compétitions.
        </div>
    @endauth
@endsection
