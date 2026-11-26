<?php
require 'includes/funciones.php';
require 'config/db.php';

if (haySesion()) {
    redirigir('index.php');
}

$error = '';
$usuario = parametro($_COOKIE, 'usuario_recordado');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validarPost();

    $usuario = parametro($_POST, 'usuario');
    $clave = parametro($_POST, 'clave');

    if ($usuario === '' || $clave === '') {
        $error = 'Escribe tu usuario y contraseña.';
    } else {
        $consulta = $pdo->prepare('SELECT id, nombre, clave FROM usuarios WHERE usuario = ?');
        $consulta->execute([$usuario]);
        $cuenta = $consulta->fetch();

        if ($cuenta && password_verify($clave, $cuenta['clave'])) {
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $cuenta['id'];
            $_SESSION['nombre'] = $cuenta['nombre'];

            $duracion = isset($_POST['recordar']) ? time() + 60 * 60 * 24 * 30 : time() - 3600;
            setcookie('usuario_recordado', $usuario, [
                'expires' => $duracion,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            mensaje('success', 'Bienvenido, ' . $cuenta['nombre'] . '.');
            redirigir('index.php');
        }

        $error = 'Usuario o contraseña incorrectos.';
    }
}

$tituloPagina = 'Iniciar sesión';
require 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-sm-8 col-md-5 col-lg-4">
        <h1 class="h3 mb-3">Iniciar sesión</h1>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= limpiar($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <input type="hidden" name="token" value="<?= token() ?>">
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" class="form-control" name="usuario" id="usuario" value="<?= limpiar($usuario) ?>" required>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Contraseña</label>
                <input type="password" class="form-control" name="clave" id="clave" required>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="recordar" id="recordar" <?= isset($_COOKIE['usuario_recordado']) ? 'checked' : '' ?>>
                <label for="recordar" class="form-check-label">Recordar mi usuario</label>
            </div>
            <button type="submit" class="btn btn-principal w-100">Entrar</button>
        </form>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
