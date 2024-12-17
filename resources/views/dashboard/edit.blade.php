@extends('layouts.layout')

@section('title', 'Modifier mes informations')

@section('content')
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="card shadow-sm w-100"
             style="max-width: 800px; height: auto; border-radius: 10px; margin-top: 100px;">
            <!-- En-tête du formulaire -->
            <div class="card-header bg-primary text-white text-center py-3"
                 style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                <h3 class="mb-0">Modifier mes informations</h3>
            </div>

            <!-- Corps du formulaire -->
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('dashboard.update') }}" method="POST">
                    @csrf

                    <!-- Champ Nom -->
                    <div class="form-group mb-4">
                        <label for="name" class="font-weight-bold">Nom</label>
                        <input type="text" class="form-control rounded @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Champ Email -->
                    <div class="form-group mb-4">
                        <label for="email" class="font-weight-bold">Email</label>
                        <input type="email" class="form-control rounded @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Champ Mot de passe -->
                    <div class="form-group mb-4">
                        <label for="password" class="font-weight-bold">Mot de passe (laisser vide pour ne pas modifier)</label>
                        <input type="password" class="form-control rounded @error('password') is-invalid @enderror"
                               id="password" name="password">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Champ Confirmation du mot de passe -->
                    <div class="form-group mb-4">
                        <label for="password_confirmation" class="font-weight-bold">Confirmer le mot de passe</label>
                        <input type="password" class="form-control rounded"
                               id="password_confirmation" name="password_confirmation">
                    </div>

                    <!-- Bouton Mettre à jour -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary rounded px-4 py-2">
                            <i class="fa fa-save"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
