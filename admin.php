<?php
session_start();
include 'conexion.php';
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo_usuario'] != 'administrador') {
    header("Location: index.php");
    exit();
}
if(isset($_GET['eliminar_usuario'])) {
    $id = $_GET['eliminar_usuario'];
    $conn->query("DELETE FROM usuario WHERE usuario_id=$id");
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <a href="index.php">Volver al inicio</a>
    <h2>Panel de Administración - Usuarios</h2>
    <table>
        <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Tipo</th><th>Acción</th></tr>
        <?php
        $result = $conn->query("SELECT * FROM usuario");
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['usuario_id'] . "</td>";
            echo "<td>" . $row['nombres'] . "</td>";
            echo "<td>" . $row['correo'] . "</td>";
            echo "<td>" . $row['tipo_usuario'] . "</td>";
            echo "<td><a href='admin.php?eliminar_usuario=" . $row['usuario_id'] . "' style='color:red;'>Eliminar</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>