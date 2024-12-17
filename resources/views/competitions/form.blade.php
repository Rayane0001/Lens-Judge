<form method="POST" action="{{ $action }}">
    @csrf
    @if($isUpdate)
        @method('PUT')
    @endif

    <label for="name">Nom :</label>
    <input type="text" name="name" id="name" value="{{ old('name', $competition->name ?? '') }}">

    <label for="date_competition">Date :</label>
    <input type="date" name="date_competition" id="date_competition"
           value="{{ old('date_competition', $competition->date_competition ?? '') }}">

    <button type="submit">{{ $buttonText }}</button>
</form>
