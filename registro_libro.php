<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo']);
    $autor = trim($_POST['autor']);
    $precio = floatval($_POST['precio']);
    $cantidad = intval($_POST['cantidad']);

    $sql = "INSERT INTO LIBROS (titulo, autor, precio, cantidad_inventario) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $autor, $precio, $cantidad]);

    echo "Libro registrado correctamente.";
}
?>

<form method="POST" action="">
    <input type="text" name="titulo" placeholder="Título del libro" required />
    <input type="text" name="autor" placeholder="Autor" required />
    <input type="number" name="precio" placeholder="Precio" step="0.01" min="0" required />
    <input type="number" name="cantidad" placeholder="Cantidad en inventario" min="0" required />
    <button type="submit">Registrar Libro</button>
</form>
