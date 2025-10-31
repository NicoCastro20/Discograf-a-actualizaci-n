<?php
$opc = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

try {
    $conexion = new PDO('mysql:host=localhost;dbname=discografia', 'discografia', 'discografia', $opc);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}


if (!isset($_GET['codigo']) || !is_numeric($_GET['codigo'])) {
    echo "Código de álbum no válido.";
    exit();
}

$codigo = $_GET['codigo'];


try {
    $consultaAlbum = $conexion->prepare("
        SELECT codigo, titulo, discografica, formato, fechaLanzamiento, fechaCompra, precio
        FROM album
        WHERE codigo = :codigo
    ");
    $consultaAlbum->execute([':codigo' => $codigo]);
    $album = $consultaAlbum->fetch(PDO::FETCH_OBJ);

    if (!$album) {
        echo "Álbum no encontrado.";
        exit();
    }
} catch (PDOException $e) {
    echo "Error al obtener el álbum: " . $e->getMessage();
    exit();
}


try {
    $consultaCanciones = $conexion->prepare("
        SELECT  *
        FROM cancion
        WHERE album = :codigo
        ORDER BY titulo;
    ");
    $consultaCanciones->execute([':codigo' => $codigo]);
    $canciones = $consultaCanciones->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {
    echo "Error al obtener las canciones: " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($album->titulo) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($album->titulo) ?></h1>
    <p><strong>Discográfica:</strong> <?= htmlspecialchars($album->discografica) ?></p>
    <p><strong>Formato:</strong> <?= htmlspecialchars($album->formato) ?></p>
    <p><strong>Fecha de lanzamiento:</strong> <?= htmlspecialchars($album->fechaLanzamiento) ?></p>
    <p><strong>Fecha de compra:</strong> <?= htmlspecialchars($album->fechaCompra) ?></p>
    <p><strong>Precio:</strong> <?= htmlspecialchars($album->precio) ?> €</p>

    <h2>Canciones</h2>
    <?php if ($canciones && count($canciones) > 0): ?>
        <ol>
            <?php foreach ($canciones as $cancion): ?>
                <li>
                    <?= htmlspecialchars($cancion->titulo) ?> (<?= htmlspecialchars($cancion->duracion) ?>)
                    

                </li>
            <?php endforeach; ?>
            
        </ol>
    <?php else: ?>
        <p>No hay canciones registradas para este álbum.</p>
    <?php endif; ?>

    <p><a href="index.php"> Volver al listado </a></p>
    <p>
    <a href="cancionnueva.php?codigo=<?= $codigo ?>">Añadir nueva canción</a> |
    <a href="borraralbum.php?codigo=<?= $codigo ?>" 
       onclick="return confirm('¿Seguro que deseas eliminar este álbum y todas sus canciones?');">
       Borrar álbum
    </a>
</p>


    <?php $conexion = null; ?>
</body>
</html>
