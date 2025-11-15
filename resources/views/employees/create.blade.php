<!DOCTYPE html>
<html>
<head>
    <title>Nieuwe employee</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Nieuwe employee</h1>

<form action="{{ route('employees.store') }}" method="POST">
    @csrf
    <div>
        <label>Voornaam</label>
        <input type="text" name="firstname" value="{{ old('firstname') }}">
        @error('firstname') <p>{{ $message }}</p> @enderror
    </div>
    <div>
        <label>Achternaam</label>
        <input type="text" name="lastname" value="{{ old('lastname') }}">
        @error('lastname') <p>{{ $message }}</p> @enderror
    </div>
    <button type="submit">Opslaan</button>
</form>

<a href="{{ route('employees.index') }}">Terug</a>
</body>
</html>
