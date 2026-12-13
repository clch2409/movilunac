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
    $sedeModel = new Sede();
    $sedes = $sedeModel->listarSedes();
    $this->vista('admin/bus/crear', ['sedes' => $sedes]);
  }

  public function detalle($id){
    $busModel = new Bus();
    $bus = $busModel->encontrarBusPorId($id);
    $asientos = $busModel->obtenerAsientosPorBus($id);
    $this->vista('admin/bus/detalle', ['bus' => $bus, 'asientos' => $asientos]);
  }

  public function editar($id){
    $busModel = new Bus();
    $bus = $busModel->encontrarBusPorId($id);
    $sedeModel = new Sede();
    $sedes = $sedeModel->listarSedes();
    $this->vista('admin/bus/editar', ['bus' => $bus, 'sedes' => $sedes]);
  }

  public function guardar(){
    $this->soloPost("area=admin&c=bus&a=index");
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
      $idSede = $_POST['idSede'];

      $busModel = new Bus();
      $idBus = $busModel->crearBus($placa, $marca, $modelo, $tipo, $capacidad, $idSede);

      if ($idBus === 0) {
        $_SESSION['mensaje'] = "Error al crear el bus. Por favor, inténtelo de nuevo.";
        $_SESSION['tipo_mensaje'] = "error";
        $this->redirigir("area=admin&c=bus&a=crear");
        exit;
      }
      else if ($idBus === -1) {
        $_SESSION['mensaje'] = "Error: La placa del bus ya existe. Por favor, utilice una placa diferente.";
        $_SESSION['tipo_mensaje'] = "error";
        $this->redirigir("area=admin&c=bus&a=crear");
        exit;
      }
      else if ($idBus === -2) {
        $_SESSION['mensaje'] = "Error: La capacidad del bus debe estar entre 10 y 60 asientos.";
        $_SESSION['tipo_mensaje'] = "error";
        $this->redirigir("area=admin&c=bus&a=crear");
        exit;
      }

      $this->redirigir("area=admin&c=bus&a=detalle&id=$idBus");
      exit;
    }
  }

  public function actualizar($id){
    $this->soloPost("area=admin&c=bus&a=index");
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $placa = $_POST['placa'];
      $marca = $_POST['marca'];
      $modelo = $_POST['modelo'];
      $tipo = $_POST['tipo'];
      $capacidad = $_POST['capacidad'];
      $idSede = $_POST['idSede'];
      $estado = $_POST['estado'];

      if (empty($placa) || empty($marca) || empty($modelo) || empty($tipo) || empty($capacidad) || empty($idSede) || empty($estado)) {
        $this->redirigir("area=admin&c=bus&a=editar&id=$id");
        exit;
      }

      $busModel = new Bus();
      $resultado = $busModel->actualizar($id, $placa, $marca, $modelo, $tipo, $idSede, $estado);

      if ($resultado == 0) {
        $_SESSION['mensaje'] = "Error al actualizar el bus. Por favor, inténtelo de nuevo.";
        $_SESSION['tipo_mensaje'] = "error";
        $this->redirigir("area=admin&c=bus&a=editar&id=$id");
        exit;
      }

      $this->redirigir("area=admin&c=bus&a=detalle&id=$id");
      exit;
    }
  }

  public function eliminar($id){
    $this->soloPost("area=admin&c=bus&a=index");
    $busModel = new Bus();
    $resultado = $busModel->eliminar($id);

    if ($resultado > 0){
      $_SESSION['tipo_mensaje'] = "exito";
      $_SESSION['mensaje'] = "Bus eliminado exitosamente";
      $this->redirigir("area=admin&c=bus&a=index");
    } 
    else{
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "Error al eliminar el bus";
      $this->redirigir("area=admin&c=bus&a=index");
    }
  }
}