<?php

class Controller {

  public function vista($ruta, $datos = []){
    extract($datos); // Convierte las llaves en variables
    require '../app/views/layouts/header.php';
    require '../app/views/' . $ruta . '.php';
    require '../app/views/layouts/header.php';
  }

  public function redirigir($destino){
    header('Location: ' . BASE_URL . 'index.php?' . $destino);
    exit;
  }

  public function verificarRol($rol){
    if (isset($_SESSION['rol']) || $_SESSION['rol'] != $rol){
      $this->redirigir('c=auth&a=login');
    }
  }

}