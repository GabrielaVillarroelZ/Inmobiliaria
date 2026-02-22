<?php
session_start();
include 'conexion.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inmobiliaria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="nav">
        <a href="index.php">Inicio</a>
        <?php if(!isset($_SESSION['usuario_id'])): ?>
            <a href="login.php">Iniciar Sesión</a>
            <a href="registro.php">Registrarse</a>
        <?php else: ?>
            <?php if($_SESSION['tipo_usuario'] == 'administrador') echo '<a href="admin.php">Panel Admin</a>'; ?>
            <?php if($_SESSION['tipo_usuario'] == 'vendedor') echo '<a href="vendedor.php">Mis Pisos</a>'; ?>
            <?php if($_SESSION['tipo_usuario'] == 'comprador') echo '<a href="comprador.php">Comprar</a>'; ?>
            <a href="logout.php">Cerrar Sesión</a>
        <?php endif; ?>
    </div>
    <h1>Pisos Disponibles</h1>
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
            echo "</div>";
        }
    } else {
        echo "<p style='text-align: center;'>No hay pisos disponibles en este momento.</p>";
    }
    ?>
</body>
</html>