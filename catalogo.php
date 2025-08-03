<?php
include 'conexion.php';

$sql = "SELECT * FROM libros";
$resultado = $conn->query($sql);

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<div>";
        echo "<h3>" . $fila['titulo'] . "</h3>";
        echo "<p>Autor: " . $fila['autor'] . "</p>";
        echo "<p>Precio: $" . $fila['precio'] . "</p>";

        echo "<form action='agregar_carrito.php' method='post'>";
        echo "<input type='hidden' name='id_libro' value='" . $fila['id'] . "'>";
        echo "<input type='number' name='cantidad' value='1' min='1'>";
        echo "<input type='submit' value='Agregar al carrito'>";
        echo "</form>";

        echo "</div><hr>";
    }
} else {
    echo "No hay libros disponibles.";
}
?>

