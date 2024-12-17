<!-- Dashboard index page displaying user information -->
@extends('layouts.layout')

@section('title', 'Tableau de bord')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm w-100" style="max-width: 600px;">
            <!-- Card header with title -->
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0 text-center">Tableau de bord</h3>
            </div>

            <!-- Card body displaying user details -->
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <p><strong>Nom :</strong></p>
                    </div>
                    <div class="col-6 text-right">
                        <p>{{ $user->name }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <p><strong>Email :</strong></p>
                    </div>
                    <div class="col-6 text-right">
                        <p>{{ $user->email }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <p><strong>Date de création :</strong></p>
                    </div>
                    <div class="col-6 text-right">
                        <p>{{ $user->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Card footer with edit button -->
            <div class="card-footer text-center">
                <a href="{{ route('dashboard.edit') }}" class="btn btn-outline-primary">
                    <i class="fa fa-edit"></i> Modifier
                </a>
            </div>
        </div>
    </div>
@endsection
