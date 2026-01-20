<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest</title>
</head>
<body>
    <button onclick="location.href='{{ route('login') }}'">Iniciar Sessió</button>
    <div>
        <h1>Esdeveniments</h1>
        <table>
            <thead>
                <tr>
                    <th>Títol</th>
                    <th> Data</th>
                    <th>Descripció</th>
                    <th>Inscripció</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($esdeveniments as $esdeveniment)
                <tr>
                    <td>{{ $esdeveniment->nom }}</td>
                    <td>{{ $esdeveniment->created_at }}</td>
                    <td>{{ $esdeveniment->descripcio }}</td>
                    <td> <a href="{{ route('guest.create', $esdeveniment->id) }}">Inscriure-te</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>