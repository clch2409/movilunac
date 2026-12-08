<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Sede.php';
require_once __DIR__ . '/../../models/Viaje.php';

class VentaController extends Controller {

  protected $sede;
  protected $viaje;

  public function __construct() {
    $this->verificarRol(ROL_VENDEDOR_ID);
    $this->sede = new Sede();
    $this->viaje = new Viaje();
  }

  public function buscar() {
    $viajes = $this->viaje->listarViajes("programado");
    $sedes = $this->sede->listarSedes();
    $this->vista('vendedor/venta/buscar', ['sedes' => $sedes, 'viajes' => $viajes]);
  }

  public function filtrar(){
    $origen = $_GET['origen'] ?? null;
    $destino = $_GET['destino'] ?? null;
    $fecha = $_GET['fecha'] ?? null;

    if ($origen === $destino) {
      $_SESSION['mensaje'] = "La sede de origen y destino no pueden ser la misma.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
      return;
    }
    
    $viajes = $this->viaje->buscarViaje($origen, $destino, $fecha);
    $sedes = $this->sede->listarSedes();

    if (!$origen || !$destino) {
      $_SESSION['mensaje'] = "Por favor, complete todos los campos de búsqueda.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
      return;
    }
    $this->vista('vendedor/venta/buscar', ['sedes' => $sedes, 'viajes' => $viajes]);
  }
}