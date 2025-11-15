<!DOCTYPE html>
<html>
<head>
    <title>Employee details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Employee details</h1>

<p>ID: {{ $employee->id }}</p>
<p>Naam: {{ $employee->firstname }} {{ $employee->lastname }}</p>

<a href="{{ route('employees.index') }}">Terug naar overzicht</a>
</body>
</html>
