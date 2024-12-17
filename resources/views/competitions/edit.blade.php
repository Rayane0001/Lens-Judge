@extends('layouts.layout')
@section('content')
    <h1>Modifier une compétition</h1>
    @include('competitions.form', [
        'action' => route('competitions.update', $competition),
        'isUpdate' => true,
        'buttonText' => 'Mettre à jour'
    ])
@endsection
