<?php
session_start();
include 'conexion.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] != 'comprador') {
    header("Location: index.php");
    exit();
}
$mensaje = "";
if (isset($_POST['comprar_piso'])) {
    $codigo = $_POST['codigo_piso'];
    $precio = $_POST['precio_final'];
    $usuario = $_SESSION['usuario_id'];
    $sql = "INSERT INTO comprados (usuario_comprador, Codigo_piso, Precio_final) VALUES ($usuario, $codigo, $precio)";
    if ($conn->query($sql) === TRUE) {
        $mensaje = "<p style='color: #28a745; text-align: center; font-weight: bold;'>¡Enhorabuena! Compra realizada con éxito.</p>";
    } else {
        $mensaje = "<p style='color: red; text-align: center;'>Error al procesar la compra.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="nav">
        <a href="index.php">Inicio</a>
        <a href="logout.php">Cerrar Sesión</a>
    </div>
    <h2>Comprar Pisos</h2>
    <?php echo $mensaje; ?>
    <?php
    $sql = "SELECT * FROM pisos WHERE Codigo_piso NOT IN (SELECT Codigo_piso FROM comprados)";
    $result = $conn->query($sql);
    if($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<div class='card'>";
            echo "<h3>" . $row['calle'] . " " . $row['numero'] . "</h3>";
            echo "<p>Precio: " . $row['precio'] . "€ | Metros: " . $row['metros'] . "m2 | Zona: " . $row['zona'] . "</p>";
            echo "<details style='margin: 10px 0; cursor: pointer; color: var(--primary-color); font-weight: 600;'>";
            echo "<summary>Ver más especificaciones</summary>";
            echo "<div style='padding: 10px; background: #f9f9f9; border-radius: 5px; margin-top: 5px; font-weight: normal; color: #555;'>";
            echo "<p><strong>Piso:</strong> " . $row['piso'] . " <strong>Puerta:</strong> " . $row['puerta'] . "</p>";
            echo "<p><strong>Código Postal:</strong> " . $row['cp'] . "</p>";
            echo "</div>";
            echo "</details>";
            echo "<form method='POST'>";
            echo "<input type='hidden' name='codigo_piso' value='" . $row['Codigo_piso'] . "'>";
            echo "<input type='hidden' name='precio_final' value='" . $row['precio'] . "'>";
            echo "<button type='submit' name='comprar_piso'>Comprar Piso</button>";
            echo "</form></div>";
        }
    } else {
        echo "<p style='text-align: center;'>No hay pisos disponibles en este momento.</p>";
    }
    ?>
</body>
</html>