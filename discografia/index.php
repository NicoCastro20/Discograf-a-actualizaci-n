<?php
$opc = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

try {

    $conexion = new PDO('mysql:host=localhost;dbname=discografia', 'discografia', 'discografia', $opc);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}


try {
    $consulta = $conexion->query("
        SELECT codigo, titulo, discografica, formato, fechaLanzamiento, fechaCompra, precio 
        FROM album
    ");
    $albumes = $consulta->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error al realizar la consulta: " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Discografía</title>
    <p><a href="login.php">Inicio sesion</a></p>
    <a href = "logout.php">Cerrar Sesión</a></p>
</head>
<body>
    <h1>Lista de álbumes</h1>

    <p><a href="albumnuevo.php">Añadir nuevo álbum</a></p>
    <p><a href="canciones.php">Buscar canciones</a></p>



    <?php
    if ($albumes && count($albumes) > 0) {
        echo "<ul>";
        foreach ($albumes as $album) {
            echo "<li>
                    <a href='album.php?codigo=$album->codigo'>
                        <strong>$album->titulo</strong>
                    </a><br>
                    Discográfica: $album->discografica<br>
                    Formato: $album->formato<br>
                    Lanzamiento: $album->fechaLanzamiento<br>
                    Compra: $album->fechaCompra<br>
                    Precio: $album->precio €
                  </li><br>";
        }
        echo "</ul>";
    } else {
        echo "<p>No hay álbumes en la base de datos.</p>";
    }

    
    
    $conexion = null;
    ?>
</body>
</html>
