<?php
session_start();
include 'conexion.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $clave = $_POST['clave'];
    $sql = "SELECT * FROM usuario WHERE correo='$correo'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($clave, $row['clave']) || $clave == $row['clave']) {
            $_SESSION['usuario_id'] = $row['usuario_id'];
            $_SESSION['tipo_usuario'] = $row['tipo_usuario'];
            header("Location: index.php");
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="clave" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>
    <a href="index.php">Volver</a>
</body>
</html>