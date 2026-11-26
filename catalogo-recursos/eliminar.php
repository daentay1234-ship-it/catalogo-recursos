<?php
require 'includes/funciones.php';
require 'config/db.php';

exigirSesion();
validarPost();

$consulta = $pdo->prepare('DELETE FROM recursos WHERE id = ?');
$consulta->execute([(int) parametro($_POST, 'id')]);

if ($consulta->rowCount() > 0) {
    mensaje('success', 'Recurso eliminado.');
} else {
    mensaje('warning', 'El recurso ya no existe.');
}

redirigir('index.php');
