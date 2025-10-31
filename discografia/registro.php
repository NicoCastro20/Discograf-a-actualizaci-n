<?php
session_start();
$opc = array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8');

try {

    $conexion = new PDO('mysql:host=localhost;dbname=discografia', 'discografia', 'discografia', $opc);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
    exit();
}


$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if (!$usuario || !$password) {
        $errors[] = "Rellena todos los campos.";
    }
    if ($password !== $password2) {
        $errors[] = "Las contraseñas no coinciden.";
    }
    if (strlen($password) < 4) {
        $errors[] = "La contraseña debe tener al menos 4 caracteres.";
    }

    if (empty($errors)) {
        $stmt = $conexion->prepare("SELECT id FROM tabla_usuarios WHERE usuario = :u");
        $stmt->execute([':u' => $usuario]);
        if ($stmt->fetch()) {
            $errors[] = "El usuario ya existe.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("INSERT INTO tabla_usuarios (usuario, password) VALUES (:u, :p)");
            $stmt->execute([':u' => $usuario, ':p' => $hash]);
            header("Location: login.php?registro=ok");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Registro</title></head>
<body>
<h1>Registro de usuario</h1>
<?php if (!empty($errors)): ?>
<ul style="color:red;">
  <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
</ul>
<?php endif; ?>
<form method="post">
  <label>Usuario: <input name="usuario" required></label><br>
  <label>Contraseña: <input name="password" type="password" required></label><br>
  <label>Repite contraseña: <input name="password2" type="password" required></label><br>
  <button type="submit">Registrar</button>
</form>
<p><a href="login.php">Iniciar sesión</a></p>
</body>
</html>
