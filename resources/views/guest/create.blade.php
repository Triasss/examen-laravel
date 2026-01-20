<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Inscripció a {{ $esdeveniment->nom }} </h1>
    <h2>ID: {{ $esdeveniment->id }}</h2>
    <form action="{{ route('guest.store') }}" method="POST" enctype="multipart/form-data" >
        @csrf
        <input type="hidden" name="id_esdeveniment" value="{{ $esdeveniment->id }}">
        <div>
            <label for="nom" >Nom:</label>
            <input type="text" name="nom" id="nom" required>
        </div>
        <div>
            <label for="email" >Email:</label>
            <input type="email" name="email" id="email" required >
            @error('email') <span >{{ $message }}</span> @enderror
        </div>
        <div>
            <label for="fitxer">Fitxer:</label>
            <input type="file" name="fitxer" id="fitxer" >
        </div>
        <div >
            <button type="submit" >Aceptar</button>
    </form>
            <a href="{{ route('guest.index') }}" >volver</a>
        </div>

</body>
</html>