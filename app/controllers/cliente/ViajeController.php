<?php

require __DIR__ . '/../../Controller.php';

class ViajeController extends Controller {

  public function __construct()
  {
    $this->verificarRol(ROL_CLIENTE_ID);
  }

  public function index() {
    $this->vista("cliente/viaje/index");
  }
}