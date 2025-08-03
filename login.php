<?php
session_start();
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['contraseña'];

    $sql = "SELECT * FROM USUARIOS WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['contraseña'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        header("Location: index.php"); // Página principal
        exit;
    } else {
        echo "Credenciales incorrectas.";
    }
}
?>

<form method="POST" action="">
    <input type="email" name="email" placeholder="Correo electrónico" required />
    <input type="password" name="contraseña" placeholder="Contraseña" required />
    <button type="submit">Iniciar sesión</button>
</form>


