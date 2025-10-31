<?php
$opc = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

try {
    $conexion = new PDO('mysql:host=localhost;dbname=discografia', 'discografia', 'discografia', $opc);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}

if (!isset($_GET['codigo']) || !is_numeric($_GET['codigo'])) {
    echo "Código de álbum no válido.";
    exit();
}

$codigoAlbum = $_GET['codigo'];

try {
    
    $consulta = $conexion->prepare("SELECT titulo FROM album WHERE codigo = :codigo");
    $consulta->execute([':codigo' => $codigoAlbum]);
    $album = $consulta->fetch(PDO::FETCH_OBJ);

    if (!$album) {
        echo "Álbum no encontrado.";
        exit();
    }

    $conexion->beginTransaction();

    $eliminarCanciones = $conexion->prepare("DELETE FROM cancion WHERE album = :codigo");
    $eliminarCanciones->execute([':codigo' => $codigoAlbum]);

    $eliminarAlbum = $conexion->prepare("DELETE FROM album WHERE codigo = :codigo");
    $eliminarAlbum->execute([':codigo' => $codigoAlbum]);

    $conexion->commit();

    header("Location: index.php?mensaje=" . urlencode("Álbum '{$album->titulo}' y sus canciones fueron eliminados correctamente."));
    exit();

} catch (PDOException $e) {
    $conexion->rollBack();
    header("Location: album.php?codigo={$codigoAlbum}&error=" . urlencode("Error al eliminar el álbum: " . $e->getMessage()));
    exit();
}
?>
