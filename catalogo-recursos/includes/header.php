<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= limpiar($tituloPagina) ?> | Recursos UM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark barra">
    <div class="container">
        <a class="navbar-brand" href="index.php">Recursos educativos UM</a>
        <div class="d-flex align-items-center gap-3">
            <?php if (haySesion()): ?>
                <span class="text-white d-none d-sm-inline"><?= limpiar($_SESSION['nombre']) ?></span>
                <form action="logout.php" method="post">
                    <input type="hidden" name="token" value="<?= token() ?>">
                    <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php $aviso = tomarSesion('mensaje'); ?>
    <?php if ($aviso): ?>
        <div class="alert alert-<?= limpiar($aviso['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= limpiar($aviso['texto']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>
