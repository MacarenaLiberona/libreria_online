<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $titulo = $_POST["titulo"];
  $autor = $_POST["autor"];
  $precio = $_POST["precio"];
  $cantidad = $_POST["cantidad"];

  $conn = new mysqli("localhost", "root", "", "libreria");

  if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
  }

  $sql = "INSERT INTO libros (titulo, autor, precio, cantidad)
          VALUES ('$titulo', '$autor', $precio, $cantidad)";

  if ($conn->query($sql) === TRUE) {
    echo "Libro registrado correctamente.";
  } else {
    echo "Error: " . $conn->error;
  }

  $conn->close();
} else {
  echo "Acceso no permitido.";
}
?>
