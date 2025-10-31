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

    if (!$usuario || !$password) {
        $errors[] = "Introduce usuario y contraseña.";
    } else {
        $stmt = $conexion->prepare("SELECT id, usuario, password FROM tabla_usuarios WHERE usuario = :u LIMIT 1");
        $stmt->execute([':u' => $usuario]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['usuario'] = $user['usuario'];
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Usuario o contraseña incorrectos.";
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h1>Iniciar sesión</h1>
<?php if (isset($_GET['registro'])): ?>
<p style="color:green;">Registro correcto. Ahora puedes iniciar sesión.</p>
<?php endif; ?>
<?php if (!empty($errors)): ?>
<ul style="color:red;">
  <?php foreach ($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?>
</ul>
<?php endif; ?>
<form method="post">
  <label>Usuario: <input name="usuario" required></label><br>
  <label>Contraseña: <input name="password" type="password" required></label><br>
  <button type="submit">Entrar</button>
</form>
<p><a href="registro.php">Crear cuenta</a></p>
</body>
</html>
