<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>
    <div>
        <div >
            <h1>Inscripcions</h1>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" >Logout</button>
            </form>
        </div>
            <form method="GET" action="{{ route('admin.index') }}">
        <input type="text" name="busqueda" value="{{ $busqueda }}" placeholder="Buscar por esdeveniment o Data esdeveniment">
        <button type="submit">Buscar</button>
    </form>
    <br>  
        <table >
            <thead>
                <tr>
                    <th>Esdeveniment</th>
                    <th>Data esdeveniment</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Fitxer</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inscriptions as $inscripcio)
                <tr>
                    <td>{{ $inscripcio->esdeveniments->nom }}</td>
                    <td>{{ $inscripcio->esdeveniments->created_at }}</td>
                    <td>{{ $inscripcio->nom }}</td>
                    <td>{{ $inscripcio->email }}</td>
                    <td>
                        @if ($inscripcio->fitxer)
                            <a href="{{ asset('storage/' . $inscripcio->fitxer) }}" download>Descarregar Fitxer</a>
                        @else
                            No hi ha fitxer
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">No hi ha inscripcions</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
    </div>

</body>
</html>