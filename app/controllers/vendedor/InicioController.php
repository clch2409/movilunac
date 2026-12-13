<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Boleto.php';
require_once __DIR__ . '/../../models/Viaje.php';

class InicioController extends Controller {

  public function __construct() {
    $this->verificarRol(ROL_VENDEDOR_ID);
  }

  public function index() {
    $boleto = new Boleto();
    $viaje = new Viaje();
    $proximos = array_slice($viaje->listarViajes('programado'), 0, 6);
    $ultimas = array_slice($boleto->ventasDelVendedor($_SESSION['idUsuario']), 0, 5);
    $this->vista('vendedor/inicio/index', [
      'titulo' => 'Inicio',
      'resumen' => $boleto->resumenVendedor($_SESSION['idUsuario']),
      'proximos' => $proximos,
      'ultimas' => $ultimas,
    ]);
  }
}
