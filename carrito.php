<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Agregar al carrito
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $libro_id = intval($_POST['libro_id']);
    $cantidad = intval($_POST['cantidad']);

    // Obtener precio y cantidad en inventario
    $stmt = $pdo->prepare("SELECT precio, cantidad_inventario FROM LIBROS WHERE id = ?");
    $stmt->execute([$libro_id]);
    $libro = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($libro && $cantidad > 0 && $cantidad <= $libro['cantidad_inventario']) {
        $monto_total = $libro['precio'] * $cantidad;

        // Verificar si el libro ya está en el carrito para el usuario
        $stmt2 = $pdo->prepare("SELECT id, cantidad FROM CARRITO WHERE usuario_id = ? AND libro_id = ?");
        $stmt2->execute([$usuario_id, $libro_id]);
        $existe = $stmt2->fetch(PDO::FETCH_ASSOC);

        if ($existe) {
            // Actualizar cantidad y monto total
            $nueva_cantidad = $existe['cantidad'] + $cantidad;
            $nuevo_monto = $libro['precio'] * $nueva_cantidad;
            $stmt3 = $pdo->prepare("UPDATE CARRITO SET cantidad = ?, monto_total = ? WHERE id = ?");
            $stmt3->execute([$nueva_cantidad, $nuevo_monto, $existe['id']]);
        } else {
            // Insertar nuevo registro
            $stmt3 = $pdo->prepare("INSERT INTO CARRITO (usuario_id, libro_id, cantidad, monto_total) VALUES (?, ?, ?, ?)");
            $stmt3->execute([$usuario_id, $libro_id, $cantidad, $monto_total]);
        }

        echo "<p>Libro agregado al carrito.</p>";
    } else {
        echo "<p>Cantidad inválida o stock insuficiente.</p>";
    }
}

// Eliminar libro del carrito
if (isset($_GET['eliminar'])) {
    $id_carrito = intval($_GET['eliminar']);
    $usuario_id = $_SESSION['usuario_id'];

    $stmt = $pdo->prepare("DELETE FROM CARRITO WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id_carrito, $usuario_id]);

    echo "<p>Producto eliminado del carrito.</p>";
}

// Modificar cantidad en carrito
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modificar'])) {
    $id_carrito = intval($_POST['id_carrito']);
    $cantidad = intval($_POST['cantidad']);
    $usuario_id = $_SESSION['usuario_id'];

    // Obtener precio y verificar inventario
    $stmt = $pdo->prepare("SELECT L.precio, L.cantidad_inventario FROM CARRITO C JOIN LIBROS L ON C.libro_id = L.id WHERE C.id = ? AND C.usuario_id = ?");
    $stmt->execute([$id_carrito, $usuario_id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data && $cantidad > 0 && $cantidad <= $data['cantidad_inventario']) {
        $monto_total = $data['precio'] * $cantidad;
        $stmt2 = $pdo->prepare("UPDATE CARRITO SET cantidad = ?, monto_total = ? WHERE id = ? AND usuario_id = ?");
        $stmt2->execute([$cantidad, $monto_total, $id_carrito, $usuario_id]);
        echo "<p>Cantidad actualizada.</p>";
    } else {
        echo "<p>Cantidad inválida o stock insuficiente.</p>";
    }
}

// Obtener libros para agregar
$libros = $pdo->query("SELECT * FROM LIBROS WHERE cantidad_inventario > 0")->fetchAll(PDO::FETCH_ASSOC);

// Obtener carrito del usuario
$carrito = $pdo->prepare("SELECT C.id, L.titulo, C.cantidad, C.monto_total FROM CARRITO C JOIN LIBROS L ON C.libro_id = L.id WHERE C.usuario_id = ?");
$carrito->execute([$_SESSION['usuario_id']]);
$items_carrito = $carrito->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Agregar libros al carrito</h2>
<form method="POST" onsubmit="return validarCantidad();">
    <select name="libro_id" required>
        <option value="">Seleccione un libro</option>
        <?php foreach ($libros as $libro): ?>
            <option value="<?= $libro['id'] ?>"><?= htmlspecialchars($libro['titulo']) ?> - $<?= number_format($libro['precio'], 2) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" name="cantidad" id="cantidad" min="1" value="1" required>
    <button type="submit" name="agregar">Agregar al carrito</button>
</form>

<h2>Carrito de compras</h2>
<table border="1">
    <tr>
        <th>Libro</th>
        <th>Cantidad</th>
        <th>Monto Total</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($items_carrito as $item): ?>
    <tr>
        <td><?= htmlspecialchars($item['titulo']) ?></td>
        <td>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="id_carrito" value="<?= $item['id'] ?>">
                <input type="number" name="cantidad" min="1" value="<?= $item['cantidad'] ?>" required>
                <button type="submit" name="modificar">Modificar</button>
            </form>
        </td>
        <td>$<?= number_format($item['monto_total'], 2) ?></td>
        <td><a href="?eliminar=<?= $item['id'] ?>" onclick="return confirm('¿Eliminar este libro del carrito?');">Eliminar</a></td>
    </tr>
    <?php endforeach; ?>
</table>

<script>
function validarCantidad() {
    const cantidad = document.getElementById('cantidad').value;
    if (cantidad <= 0) {
        alert('Ingrese una cantidad válida.');
        return false;
    }
    return true;
}
</script>
