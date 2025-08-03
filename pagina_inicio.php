<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login_formulario.html");
    exit();
}
?>
