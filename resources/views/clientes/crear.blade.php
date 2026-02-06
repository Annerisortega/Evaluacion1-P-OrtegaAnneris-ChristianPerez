<!DOCTYPE html>
<html>
<head>
    <title>Registrar Cliente</title>
</head>
<body>

<h1>Registrar Cliente del Gimnasio</h1>

<form method="POST" action="/clientes/guardar">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" required><br><br>
    <input type="text" name="apellido" placeholder="Apellido" required><br><br>
    <input type="text" name="telefono" placeholder="Tlf"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>

    <button type="submit">Guardar</button>
</form>

</body>
</html>

