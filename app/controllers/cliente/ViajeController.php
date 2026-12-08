<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Boleto.php';

class ViajeController extends Controller {
  private $boleto;

  public function __construct()
  {
    $this->verificarRol(ROL_CLIENTE_ID);
    $this->boleto = new Boleto();
  }

  public function index() {
    $viajes = $this->boleto->listarViajesCliente($_SESSION['idUsuario']);
    $viajeProximo = $this->boleto->buscarViajeCercano($_SESSION['idUsuario'], date('Y-m-d H:i:s'));
    $this->vista("cliente/viaje/index", ['viajes' => $viajes, 'viajeProximo' => $viajeProximo]);
  }
}