<?php
require 'includes/funciones.php';
require 'config/db.php';

exigirSesion();
validarPost();

$id = (int) parametro($_POST, 'id');
$campos = ['titulo', 'tipo', 'tema_id', 'nivel', 'enlace', 'valoracion'];
$datos = [];

foreach ($campos as $campo) {
    $datos[$campo] = parametro($_POST, $campo);
}

$idsTemas = array_map('intval', $pdo->query('SELECT id FROM temas')->fetchAll(PDO::FETCH_COLUMN));
$errores = validarRecurso($datos, $idsTemas);

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    $_SESSION['anterior'] = ['id' => $id ?: ''] + $datos;
    redirigir('index.php');
}

$valores = array_values($datos);

if ($id > 0) {
    $valores[] = $id;
    $consulta = $pdo->prepare('UPDATE recursos SET titulo = ?, tipo = ?, tema_id = ?, nivel = ?, enlace = ?, valoracion = ? WHERE id = ?');
    $consulta->execute($valores);
    mensaje('success', 'Recurso actualizado.');
} else {
    $consulta = $pdo->prepare('INSERT INTO recursos (titulo, tipo, tema_id, nivel, enlace, valoracion) VALUES (?, ?, ?, ?, ?, ?)');
    $consulta->execute($valores);
    mensaje('success', 'Recurso agregado.');
}

redirigir('index.php');
