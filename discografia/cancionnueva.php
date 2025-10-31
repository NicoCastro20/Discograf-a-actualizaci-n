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

$codigoAlbum = $_GET['codigo'];


try {
    $consultaAlbum = $conexion->prepare("
        SELECT codigo, titulo 
        FROM album 
        WHERE codigo = :codigo
    ");
    $consultaAlbum->execute([':codigo' => $codigoAlbum]);
    $album = $consultaAlbum->fetch(PDO::FETCH_OBJ);

    if (!$album) {
        echo "Álbum no encontrado.";
        exit();
    }
} catch (PDOException $e) {
    echo "Error al obtener el álbum: " . $e->getMessage();
    exit();
}

$mensaje = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo'] ?? '');
    $duracion = trim($_POST['duracion'] ?? '');

    if ($titulo == "" || $duracion == "") {
        $mensaje = "<p style='color:red;'>Por favor, complete todos los campos.</p>";
    } else {
        try {
            $insertar = $conexion->prepare("
                INSERT INTO cancion (titulo, duracion, album)
                VALUES (:titulo, :duracion, :album)
            ");
            $insertar->execute([
                ':titulo' => $titulo,
                ':duracion' => $duracion,
                ':album' => $codigoAlbum
            ]);

            $mensaje = "<p style='color:green;'>Canción guardada correctamente.</p>";
        } catch (PDOException $e) {
            $mensaje = "<p style='color:red;'>Error al guardar la canción: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nueva canción - <?= htmlspecialchars($album->titulo) ?></title>
</head>
<body>
    <h1>Añadir nueva canción al álbum: <em><?= htmlspecialchars($album->titulo) ?></em></h1>

    <?= $mensaje ?>

    <form action="cancionnueva.php?codigo=<?= $codigoAlbum ?>" method="post">
        <p>
            <label for="titulo">Título de la canción:</label><br>
            <input type="text" name="titulo" id="titulo" required>
        </p>
        <p>
            <label for="duracion">Duración (ejemplo: 03:00):</label><br>
            <input type="text" name="duracion" id="duracion" required>
        </p>
        <p>
            <input type="submit" value="Guardar canción">
        </p>
    </form>

    <p><a href="album.php?codigo=<?= $codigoAlbum ?>">Volver al álbum</a></p>

    <?php $conexion = null; ?>
</body>
</html>
