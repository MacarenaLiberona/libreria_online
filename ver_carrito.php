<?php
session_start();
include 'conexion.php';

echo "<h2>Carrito de compras</h2>";

if (!isset($_SESSION["carrito"]) || empty($_SESSION["carrito"])) {
    echo "El carrito está vacío. <a href='catalogo.php'>Volver al catálogo</a>";
    exit;
}

$total = 0;

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Título</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th></tr>";

foreach ($_SESSION["carrito"] as $id_libro => $cantidad) {
    // Obtener los datos del libro desde la BD
    $sql = "SELECT titulo, precio FROM libros WHERE id = $id_libro";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $libro = $resultado->fetch_assoc();
        $subtotal = $libro["precio"] * $cantidad;
        $total += $subtotal;

        echo "<tr>";
        echo "<td>" . $libro["titulo"] . "</td>";
        echo "<td>$" . $libro["precio"] . "</td>";
        echo "<td>" . $cantidad . "</td>";
        echo "<td>$" . number_format($subtotal, 0, ',', '.') . "</td>";
        echo "</tr>";
    }
}

echo "<tr><td colspan='3'><strong>Total</strong></td><td><strong>$" . number_format($total, 0, ',', '.') . "</strong></td></tr>";
echo "</table>";

echo "<br><a href='catalogo.php'>Volver al catálogo</a>";
?>

