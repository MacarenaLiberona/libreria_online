<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
    $direccion = trim($_POST['direccion']);
    $telefono = trim($_POST['telefono']);

    $sql = "INSERT INTO USUARIOS (nombre, email, contraseña, direccion, telefono) VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $email, $password, $direccion, $telefono]);

    echo "Registro exitoso.";
}
?>

<form method="POST" action="">
    <input type="text" name="nombre" placeholder="Nombre" required />
    <input type="email" name="email" placeholder="Correo electrónico" required />
    <input type="password" name="contraseña" placeholder="Contraseña" required />
    <input type="text" name="direccion" placeholder="Dirección" />
    <input type="text" name="telefono" placeholder="Teléfono" />
    <button type="submit">Registrar</button>
</form>
