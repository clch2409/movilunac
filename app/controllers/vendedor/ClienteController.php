<?php

require_once __DIR__ . "/../../core/Controller.php";

class ClienteController extends Controller{
  public function __construct()
  {
    $this->verificarRol(ROL_VENDEDOR_ID);
  }

  public function index(){
    $this->vista("vendedor/clientes/index");
  }

}