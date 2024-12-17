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
                </li>
            @endforeach
        </ul>
    @else
        <div class="alert alert-danger">
            Vous devez être authentifié pour voir la liste des compétitions.
        </div>
    @endauth
@endsection
