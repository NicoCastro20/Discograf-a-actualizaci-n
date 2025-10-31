<?php
$opc = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

try {
    $conexion = new PDO('mysql:host=localhost;dbname=discografia', 'discografia', 'discografia', $opc);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = trim($_POST['titulo'] ?? '');
    $discografica = trim($_POST['discografica'] ?? '');
    $formato = trim($_POST['formato'] ?? '');
    $fechaLanzamiento = trim($_POST['fechaLanzamiento'] ?? '');
    $fechaCompra = trim($_POST['fechaCompra'] ?? '');
    $precio = trim($_POST['precio'] ?? '');

    if ($titulo == "" || $discografica == "" || $formato == "" || $fechaLanzamiento == "" || $fechaCompra == "" || $precio == "") {
        $mensaje = "<p style='color:red;'>Por favor, complete todos los campos.</p>";
    } else {
        try {
            $insertar = $conexion->prepare("
                INSERT INTO album (titulo, discografica, formato, fechaLanzamiento, fechaCompra, precio)
                VALUES (:titulo, :discografica, :formato, :fechaLanzamiento, :fechaCompra, :precio)
            ");
            $insertar->execute([
                ':titulo' => $titulo,
                ':discografica' => $discografica,
                ':formato' => $formato,
                ':fechaLanzamiento' => $fechaLanzamiento,
                ':fechaCompra' => $fechaCompra,
                ':precio' => $precio
            ]);

            header("Location: index.php?mensaje=" . urlencode("Álbum '$titulo' creado correctamente."));
            exit();

        } catch (PDOException $e) {
            $mensaje = "<p style='color:red;'>Error al guardar el álbum: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nuevo álbum</title>
</head>
<body>
    <h1>Agregar nuevo álbum</h1>

    <?= $mensaje ?>

    <form action="albumnuevo.php" method="post">
        <p>
            <label for="titulo">Título:</label><br>
            <input type="text" name="titulo" id="titulo" required>
        </p>
        <p>
            <label for="discografica">Discográfica:</label><br>
            <input type="text" name="discografica" id="discografica" required>
        </p>
        <p>
            <label for="formato">Formato:</label><br>
            <input type="text" name="formato" id="formato"  required>
        </p>
        <p>
            <label for="fechaLanzamiento">Fecha de lanzamiento:</label><br>
            <input type="date" name="fechaLanzamiento" id="fechaLanzamiento" required>
        </p>
        <p>
            <label for="fechaCompra">Fecha de compra:</label><br>
            <input type="date" name="fechaCompra" id="fechaCompra" required>
        </p>
        <p>
            <label for="precio">Precio (€):</label><br>
            <input type="number" name="precio" id="precio" step="0.01" min="0" required>
        </p>

        <p>
            <input type="submit" value="Guardar álbum">
        </p>
    </form>

    <p><a href="index.php">Volver al listado</a></p>

    <?php $conexion = null; ?>
</body>
</html>
