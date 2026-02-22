<?php
session_start();
include 'conexion.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] != 'vendedor') {
    header("Location: index.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $calle = $_POST['calle'];
    $numero = $_POST['numero'];
    $piso = $_POST['piso'];
    $puerta = $_POST['puerta'];
    $cp = $_POST['cp'];
    $metros = $_POST['metros'];
    $zona = $_POST['zona'];
    $precio = $_POST['precio'];
    $usuario_id = $_SESSION['usuario_id'];
    $sql = "INSERT INTO pisos (calle, numero, piso, puerta, cp, metros, zona, precio, imagen, usuario_id) VALUES ('$calle', $numero, $piso, '$puerta', $cp, $metros, '$zona', $precio, 'default.jpg', $usuario_id)";
    $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <a href="index.php">Volver al inicio</a>
    <h2>Añadir Nuevo Piso</h2>
    <form method="POST">
        <input type="text" name="calle" placeholder="Calle" required>
        <input type="number" name="numero" placeholder="Número" required>
        <input type="number" name="piso" placeholder="Piso" required>
        <input type="text" name="puerta" placeholder="Puerta" required>
        <input type="number" name="cp" placeholder="Código Postal" required>
        <input type="number" name="metros" placeholder="Metros cuadrados" required>
        <input type="text" name="zona" placeholder="Zona" required>
        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
        <button type="submit">Dar de alta piso</button>
    </form>
</body>
</html>