<!DOCTYPE html>
<html>
<head>
    <title>Employee bewerken</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Employee bewerken</h1>

<form action="{{ route('employees.update', $employee) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Voornaam</label>
        <input type="text" name="firstname" value="{{ old('firstname', $employee->firstname) }}">
        @error('firstname') <p>{{ $message }}</p> @enderror
    </div>
    <div>
        <label>Achternaam</label>
        <input type="text" name="lastname" value="{{ old('lastname', $employee->lastname) }}">
        @error('lastname') <p>{{ $message }}</p> @enderror
    </div>
    <button type="submit">Opslaan</button>
</form>

<a href="{{ route('employees.index') }}">Terug</a>
</body>
</html>
