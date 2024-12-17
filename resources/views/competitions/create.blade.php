@extends('layouts.layout')
@section('content')
    <h1>Créer une compétition</h1>
    @include('competitions.form', [
        'action' => route('competitions.store'),
        'isUpdate' => false,
        'buttonText' => 'Créer'
    ])
@endsection
