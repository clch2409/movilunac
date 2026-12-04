<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Bus.php';

class BusController extends Controller{


  public function __construct()
  {
    $this->verificarRol(ROL_ADMIN_ID);
  }
  public function index(){
    $busModel = new Bus();
    $buses = $busModel->listarBuses();
    $this->vista('admin/bus/index', ['buses' => $buses]);
  }

  public function crear(){
    $this->vista('admin/bus/crear');
  }

  public function detalle($id){
    $busModel = new Bus();
    $bus = $busModel->encontrarBusPorId($id);
    $this->vista('admin/bus/detalle', ['bus' => $bus]);
  }

  public function editar($id){
    $busModel = new Bus();
    $bus = $busModel->encontrarBusPorId($id);
    $this->vista('admin/bus/editar', ['bus' => $bus]);
  }

  public function guardar(){
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $placa = $_POST['placa'];
      $marca = $_POST['marca'];
      $modelo = $_POST['modelo'];
      $tipo = $_POST['tipo'];
      $capacidad = $_POST['capacidad'];

      if (empty($placa) || empty($marca) || empty($modelo) || empty($tipo) || empty($capacidad)) {
        $this->redirigir("area=admin&c=bus&a=crear");
        exit;
      }

      $busModel = new Bus();
      $idBus = $busModel->crearBus($placa, $marca, $modelo, $tipo, $capacidad);

      if ($idBus === 0) {
        $_SESSION['mensaje'] = "Error al crear el bus. Por favor, inténtelo de nuevo.";
        $_SESSION['tipo_mensaje'] = "error";
        $this->redirigir("area=admin&c=bus&a=crear");
        exit;
      }

      $this->redirigir("area=admin&c=bus&a=detalle&id=$idBus");
      exit;
    }
  }
}