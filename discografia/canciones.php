<?php
$opc = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

try {
    $conexion = new PDO('mysql:host=localhost;dbname=discografia', 'discografia', 'discografia', $opc);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error de conexión: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit();
}

$mensaje = "";
$resultados = [];
$texto = "";
$buscarEn = "ambos";
$genero = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $texto = trim($_POST['texto'] ?? '');
    $buscarEn = $_POST['buscarEn'] ?? 'ambos';
    $genero = $_POST['genero'] ?? '';

    try {
        
        $sql = "
            SELECT c.titulo AS tituloCancion, c.duracion, c.genero,
                   a.titulo AS tituloAlbum, a.codigo AS codigoAlbum
            FROM cancion c
            JOIN album a ON c.album = a.codigo
            WHERE 
                (
                    (:buscarEn = 'titulo' AND c.titulo LIKE :texto)
                    OR (:buscarEn = 'album' AND a.titulo LIKE :texto)
                    OR (:buscarEn = 'ambos' AND (c.titulo LIKE :texto OR a.titulo LIKE :texto))
                )
                AND (:genero = '' OR c.genero = :genero)
            ORDER BY c.titulo;
        ";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            ':texto' => '%' . $texto . '%',
            ':buscarEn' => $buscarEn,
            ':genero' => $genero
        ]);

        $resultados = $consulta->fetchAll(PDO::FETCH_OBJ);

        if (count($resultados) == 0) {
            $mensaje = "<p style='color:orange;'>No se encontraron canciones con esos criterios.</p>";
        }
    } catch (PDOException $e) {
        $mensaje = "<p style='color:red;'>Error al realizar la búsqueda: " . htmlspecialchars($e->getMessage()) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Búsqueda de canciones</title>
</head>
<body>
    <h1>Búsqueda de canciones</h1>

    <form action="canciones.php" method="post">
        <p>
            <label for="texto">Texto a buscar:</label><br>
            <input type="text" name="texto" id="texto" value="<?= htmlspecialchars($texto) ?>">
        </p>

        <p>Buscar en:<br>
            <label><input type="radio" name="buscarEn" value="titulo" <?= $buscarEn=='titulo' ? 'checked' : '' ?>> Títulos de canción</label>
            <label><input type="radio" name="buscarEn" value="album" <?= $buscarEn=='album' ? 'checked' : '' ?>> Nombres de álbum</label>
            <label><input type="radio" name="buscarEn" value="ambos" <?= $buscarEn=='ambos' ? 'checked' : '' ?>> Ambos campos</label>
        </p>

        <p>
            <label for="genero">Género musical:</label><br>
            <select name="genero" id="genero">
                <option value="">-- Todos --</option>
                <option value="Pop" <?= $genero=='Pop' ? 'selected' : '' ?>>Pop</option>
                <option value="Rock" <?= $genero=='Rock' ? 'selected' : '' ?>>Rock</option>
                <option value="Jazz" <?= $genero=='Jazz' ? 'selected' : '' ?>>Jazz</option>
                <option value="Clásica" <?= $genero=='Clásica' ? 'selected' : '' ?>>Clásica</option>
                <option value="Hip-Hop" <?= $genero=='Hip-Hop' ? 'selected' : '' ?>>Hip-Hop</option>
                <option value="Otros" <?= $genero=='Otros' ? 'selected' : '' ?>>Otros</option>
            </select>
        </p>

        <p><input type="submit" value="Buscar"></p>
    </form>

    <?= $mensaje ?>

    <?php if (count($resultados) > 0): ?>
        <h2>Resultados de la búsqueda</h2>
        <ol>
            <?php foreach ($resultados as $c): ?>
                <li>
                    <strong><?= htmlspecialchars($c->tituloCancion) ?></strong>
                    (<?= htmlspecialchars($c->duracion) ?>, <?= htmlspecialchars($c->genero) ?>)
                    — Álbum:
                    <a href="album.php?codigo=<?= $c->codigoAlbum ?>">
                        <?= htmlspecialchars($c->tituloAlbum) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>

    <p><a href="index.php">Volver al listado principal</a></p>

    <?php $conexion = null; ?>
</body>
</html>
