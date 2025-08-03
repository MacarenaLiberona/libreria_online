<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Recuperar datos del formulario
  $nombre = $_POST["nombre"];
  $email = $_POST["email"];
  $password = password_hash($_POST["password"], PASSWORD_DEFAULT); // Encriptar
  $direccion = $_POST["direccion"];
  $telefono = $_POST["telefono"];

  // Conexión a la base de datos
  $conn = new mysqli("localhost", "root", "", "libreria");

  if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
  }

  // Insertar datos
  $sql = "INSERT INTO usuarios (nombre, email, contraseña, direccion, telefono)
          VALUES ('$nombre', '$email', '$password', '$direccion', '$telefono')";

  if ($conn->query($sql) === TRUE) {
    echo "Usuario registrado correctamente.";
  } else {
    echo "Error: " . $conn->error;
  }

  $conn->close();
} else {
  echo "Acceso no permitido.";
}
?>
