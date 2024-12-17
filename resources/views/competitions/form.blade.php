<!-- Form for creating or updating a competition -->
<form method="POST" action="{{ $action }}">
    @csrf
    @if($isUpdate)
        <!-- Use PUT method for updating a competition -->
        @method('PUT')
    @endif

    <!-- Input field for competition name -->
    <label for="name">Nom :</label>
    <input type="text" name="name" id="name" value="{{ old('name', $competition->name ?? '') }}">

    <!-- Input field for competition date -->
    <label for="date_competition">Date :</label>
    <input type="date" name="date_competition" id="date_competition"
           value="{{ old('date_competition', $competition->date_competition ?? '') }}">

    <!-- Submit button with dynamic text -->
    <button type="submit">{{ $buttonText }}</button>
</form>
