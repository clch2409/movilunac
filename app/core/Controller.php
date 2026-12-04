<?php

class Controller {

  protected function vista($ruta, $datos = []){
    extract($datos); // Convierte las llaves en variables
    require __DIR__ . '/../views/layouts/header.php';
    require __DIR__ . '/../views/' . $ruta . '.php';
    require __DIR__ . '/../views/layouts/footer.php';
  }

  protected function redirigir($destino){
    header('Location: ' . BASE_URL . '/index.php?' . $destino);
    exit;
  }

  protected function verificarRol($rol){
    if (!isset($_SESSION['idrol']) || $_SESSION['idrol'] != $rol){
      $_SESSION['mensaje'] = "Usted no tiene acceso a este apartado";
      $this->redirigir('c=auth&a=login');
    }
  }

}