<?php
session_start();
require_once '../app/config/config.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Model.php';


if (isset($_GET['area'])) {
    $area = $_GET['area'];
} else {
    $area = '';
}

if (isset($_GET['c'])) {
    $c = $_GET['c'];
} else {
    $c = 'auth';
}

if (isset($_GET['a'])) {
    $a = $_GET['a'];
} else {
    $a = 'login';
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    $id = null;
}

if ($area != '' && $area != 'admin' && $area != 'vendedor' && $area != 'cliente') {
    die('Área no válida');
}

if (!ctype_alpha($c) || !ctype_alpha($a)) {
    die('Petición no válida');
}

$nombre = ucfirst($c) . 'Controller';

if ($area == '') {
    $archivo = '../app/controllers/' . $nombre . '.php';
} else {
    $archivo = '../app/controllers/' . $area . '/' . $nombre . '.php';
}

if (!file_exists($archivo)) {
    die('Página no encontrada');
}

require_once $archivo;
$controlador = new $nombre();

if (!method_exists($controlador, $a)) {
    die('Acción no encontrada');
}

if ($id == null) {
    $controlador->$a();
} else {
    $controlador->$a($id);
}

unset($_SESSION['mensaje']);
unset($_SESSION['mensaje_error']);