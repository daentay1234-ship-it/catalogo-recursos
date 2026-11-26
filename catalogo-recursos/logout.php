<?php
require 'includes/funciones.php';

validarPost();

$_SESSION = [];
session_regenerate_id(true);
mensaje('info', 'Sesión cerrada.');
redirigir('index.php');
