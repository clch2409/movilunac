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

  public function detalle($id) {
    $idBoleto = filter_var($id, FILTER_VALIDATE_INT);
    $idUsuario = $_SESSION['idUsuario'] ?? null;

    if (!$idBoleto || !$idUsuario) {
        $_SESSION['mensaje'] = "No se pudo validar el boleto solicitado.";
        $_SESSION['tipo_mensaje'] = 'error';
        $this->redirigir('area=cliente&c=viaje&a=index');
    }

    $boleto = $this->boleto->detalleBoleto($idBoleto, $idUsuario);

    if (!$boleto) {
        $_SESSION['mensaje'] = "El boleto no existe o no pertenece a tu cuenta.";
        $_SESSION['tipo_mensaje'] = 'error';
        $this->redirigir('area=cliente&c=viaje&a=index');
    }

    $this->vista('cliente/viaje/detalle', [
        'titulo' => 'Detalle de Boleto ' . $boleto['codigo'],
        'boleto' => $boleto,
        'usarLeaflet' => true,
        'scriptsExtra' => ['mapa']
    ]);
}
}