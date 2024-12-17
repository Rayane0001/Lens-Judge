@extends('layouts.layout')

@section('content')
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-8 col-lg-5"> <!-- Réduction de la largeur -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4 text-primary">Contactez-nous</h2>
                    <form method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <!-- Champ Nom -->
                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Nom</label>
                            <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="Votre nom" required>
                        </div>
                        <!-- Champ Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="Votre email" required>
                        </div>
                        <!-- Champ Message -->
                        <div class="mb-3">
                            <label for="message" class="form-label fw-bold">Message</label>
                            <textarea class="form-control rounded-3" id="message" name="message" rows="4" placeholder="Votre message..." required></textarea>
                        </div>
                        <!-- Bouton Envoyer -->
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3">Envoyer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
