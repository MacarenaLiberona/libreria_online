<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_libro = $_POST["id_libro"];
    $cantidad = $_POST["cantidad"];

    if (!isset($_SESSION["carrito"])) {
        $_SESSION["carrito"] = array();
    }

    // Si el libro ya está en el carrito, actualiza la cantidad
    if (isset($_SESSION["carrito"][$id_libro])) {
        $_SESSION["carrito"][$id_libro] += $cantidad;
    } else {
        $_SESSION["carrito"][$id_libro] = $cantidad;
    }

    echo "Libro agregado al carrito. <a href='catalogo.php'>Volver al catálogo</a>";
} else {
    echo "Acceso no válido.";
}
?>
