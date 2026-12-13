<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Boleto.php';

class InicioController extends Controller {

  public function __construct() {
    $this->verificarRol(ROL_CLIENTE_ID);
  }

  public function index() {
    $boleto = new Boleto();
    $viajes = $boleto->listarViajesCliente($_SESSION['idUsuario']);
    $proximo = $boleto->buscarViajeCercano($_SESSION['idUsuario'], date('Y-m-d H:i:s'));
    $this->vista('cliente/inicio/index', [
      'titulo' => 'Inicio',
      'proximo' => $proximo,
      'totalViajes' => count($viajes),
      'ultimos' => array_slice($viajes, 0, 3),
    ]);
  }
}
