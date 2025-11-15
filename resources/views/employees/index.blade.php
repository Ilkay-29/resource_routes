<!DOCTYPE html>
<html>
<head>
    <title>Employees</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
<h1>Employees</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<a href="{{ route('employees.create') }}">Nieuwe employee</a>

<table border="1" style="width:100%; max-width:600px;">
    <tr>
        <th>ID</th>
        <th>Naam</th>
        <th>Acties</th>
    </tr>
    @foreach($employees as $employee)
        <tr>
            <td>{{ $employee->id }}</td>
            <td>{{ $employee->firstname }} {{ $employee->lastname }}</td>
            <td>
                <a href="{{ route('employees.show', $employee) }}">Bekijken</a>
                <a href="{{ route('employees.edit', $employee) }}">Bewerken</a>
                <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Verwijderen</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

</body>
</html>
