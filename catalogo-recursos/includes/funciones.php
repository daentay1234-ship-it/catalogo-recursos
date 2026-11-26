<?php
session_start();

const TIPOS = [
    'tutorial' => 'Tutorial',
    'paper' => 'Paper',
    'video' => 'Video',
    'herramienta' => 'Herramienta'
];

const NIVELES = [
    'basico' => 'Básico',
    'intermedio' => 'Intermedio',
    'avanzado' => 'Avanzado'
];

function limpiar($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function parametro($origen, $nombre)
{
    if (isset($origen[$nombre]) && is_string($origen[$nombre])) {
        return trim($origen[$nombre]);
    }
    return '';
}

function redirigir($destino)
{
    header("Location: $destino");
    exit;
}

function haySesion()
{
    return isset($_SESSION['usuario_id']);
}

function exigirSesion()
{
    if (!haySesion()) {
        mensaje('warning', 'Inicia sesión para continuar.');
        redirigir('login.php');
    }
}

function mensaje($tipo, $texto)
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

function tomarSesion($clave)
{
    $valor = $_SESSION[$clave] ?? null;
    unset($_SESSION[$clave]);
    return $valor;
}

function token()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token'];
}

function validarPost()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(token(), parametro($_POST, 'token'))) {
        mensaje('danger', 'La solicitud no es válida. Inténtalo de nuevo.');
        redirigir('index.php');
    }
}

function colorNivel($nivel)
{
    switch ($nivel) {
        case 'basico':
            return 'success';
        case 'intermedio':
            return 'warning';
        case 'avanzado':
            return 'danger';
        default:
            return 'secondary';
    }
}

function estrellas($valoracion)
{
    $salida = '';
    for ($i = 1; $i <= 5; $i++) {
        $salida .= $i <= $valoracion ? '★' : '☆';
    }
    return $salida;
}

function validarRecurso($datos, $idsTemas)
{
    $errores = [];

    if (mb_strlen($datos['titulo']) < 3 || mb_strlen($datos['titulo']) > 150) {
        $errores[] = 'El título debe tener entre 3 y 150 caracteres.';
    }
    if (!array_key_exists($datos['tipo'], TIPOS)) {
        $errores[] = 'Selecciona un tipo válido.';
    }
    if (!in_array((int) $datos['tema_id'], $idsTemas, true)) {
        $errores[] = 'Selecciona un tema válido.';
    }
    if (!array_key_exists($datos['nivel'], NIVELES)) {
        $errores[] = 'Selecciona un nivel válido.';
    }

    $esquema = strtolower((string) parse_url($datos['enlace'], PHP_URL_SCHEME));
    if (
        !filter_var($datos['enlace'], FILTER_VALIDATE_URL)
        || !in_array($esquema, ['http', 'https'], true)
        || strlen($datos['enlace']) > 255
    ) {
        $errores[] = 'Escribe un enlace válido que empiece con http o https.';
    }

    $opciones = ['options' => ['min_range' => 1, 'max_range' => 5]];
    if (filter_var($datos['valoracion'], FILTER_VALIDATE_INT, $opciones) === false) {
        $errores[] = 'La valoración debe ser un número del 1 al 5.';
    }

    return $errores;
}
