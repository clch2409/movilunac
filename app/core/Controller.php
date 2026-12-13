<?php

class Controller {

  protected function vista($path, $datos = []){
    extract($datos); // Convierte las llaves en variables
    require __DIR__ . '/../views/layouts/header.php';
    require __DIR__ . '/../views/' . $path . '.php';
    require __DIR__ . '/../views/layouts/footer.php';
  }

  protected function redirigir($destino){
    header('Location: ' . BASE_URL . '/index.php?' . $destino);
    exit;
  }

  // Acciones que modifican datos solo se aceptan por POST
  protected function soloPost($destino){
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $_SESSION['mensaje'] = "Método de solicitud no válido.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir($destino);
    }
  }

  protected function mensaje($texto, $tipo = 'exito'){
    $_SESSION['mensaje'] = $texto;
    $_SESSION['tipo_mensaje'] = $tipo;
  }

  protected function verificarRol($rol){
    if (!isset($_SESSION['idrol']) || $_SESSION['idrol'] != $rol){
      $_SESSION['mensaje'] = "Usted no tiene acceso a este apartado";
      $this->redirigir('c=auth&a=login');
    }
  }

}