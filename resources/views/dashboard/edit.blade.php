<!-- Form to edit user information -->
<form action="{{ route('dashboard.update') }}" method="POST">
    @csrf

    <!-- Input field for the user's name -->
    <div class="form-group mb-4">
        <label for="name" class="font-weight-bold">Nom</label>
        <input type="text" class="form-control rounded @error('name') is-invalid @enderror"
               id="name" name="name" value="{{ old('name', $user->name) }}" required>
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Input field for the user's email -->
    <div class="form-group mb-4">
        <label for="email" class="font-weight-bold">Email</label>
        <input type="email" class="form-control rounded @error('email') is-invalid @enderror"
               id="email" name="email" value="{{ old('email', $user->email) }}" required>
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Input field for the user's password -->
    <div class="form-group mb-4">
        <label for="password" class="font-weight-bold">Mot de passe (laisser vide pour ne pas modifier)</label>
        <input type="password" class="form-control rounded @error('password') is-invalid @enderror"
               id="password" name="password">
        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Input field to confirm the user's password -->
    <div class="form-group mb-4">
        <label for="password_confirmation" class="font-weight-bold">Confirmer le mot de passe</label>
        <input type="password" class="form-control rounded"
               id="password_confirmation" name="password_confirmation">
    </div>

    <!-- Submit button to update the user's information -->
    <div class="text-center">
        <button type="submit" class="btn btn-primary rounded px-4 py-2">
            <i class="fa fa-save"></i> Mettre à jour
        </button>
    </div>
</form>
