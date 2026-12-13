<?php

require_once __DIR__.'/../../core/Controller.php';
require_once __DIR__.'/../../models/Sede.php';
require_once __DIR__.'/../../actions/LimpiarDatos.php';

class SedeController extends Controller{

public function __construct()
{
  $this->verificarRol(ROL_ADMIN_ID);
}

  public function index(){
    $model = new Sede();
    $this->vista("admin/sede/index", ["sedes" => $model->listarSedes()]);
  }

  public function crear(){
    $this->vista("admin/sede/crear");
  }

  public function guardar(){
    $this->soloPost("area=admin&c=sede&a=index");
    $nombre = limpiarDatos($_POST['nombre']);
    $ciudad = limpiarDatos($_POST['ciudad']);
    $direccion = limpiarDatos($_POST['direccion']);
    $telefono = limpiarDatos($_POST['telefono']);
    $latitud = limpiarDatos($_POST['latitud']);
    $longitud = limpiarDatos($_POST['longitud']);
    $estado = limpiarDatos($_POST['estado']);

    if (empty($nombre) || empty($ciudad) || empty($latitud) || empty($longitud)){
      $_SESSION['mensaje_error'] = "Los campos con * son obligatorios";
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "Los campos con * son obligatorios";
      $this->redirigir("area=admin&c=sede&a=crear");
    }

    if (!is_numeric($latitud) || !is_numeric($longitud) || $latitud < -90 || $latitud > 90 || $longitud < -180 || $longitud > 180){
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "La latitud y longitud deben ser valores numéricos válidos, entre -90 y 90 para latitud, y entre -180 y 180 para longitud";
      $this->redirigir("area=admin&c=sede&a=crear");
    }

    $model = new Sede();
    $resultado = $model->crearSede($nombre, $ciudad, $direccion, $telefono, $latitud, $longitud, $estado);

    if ($resultado){
      $_SESSION['tipo_mensaje'] = "exito";
      $_SESSION['mensaje'] = "Sede creada exitosamente";
      $this->redirigir("area=admin&c=sede&a=index");
    } 
    else{
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "Error al crear la sede";
      $this->redirigir("area=admin&c=sede&a=crear");
    }
    
  }

  public function editar($id){
    $model = new Sede();
    $sedeEncontrada = $model->encontrarSedePorId($id);

    if (empty($sedeEncontrada)){
      $_SESSION['mensaje'] = "No se encontró la sede";
      $this->redirigir("area=admin&c=sede&a=index");
    }
    else{
      $this->vista("admin/sede/editar", ["sedeEncontrada" => $sedeEncontrada]);
    }
  }

  public function actualizar($id){
    $this->soloPost("area=admin&c=sede&a=index");
    $nombre = limpiarDatos($_POST['nombre']);
    $ciudad = limpiarDatos($_POST['ciudad']);
    $direccion = limpiarDatos($_POST['direccion']);
    $telefono = limpiarDatos($_POST['telefono']);
    $latitud = limpiarDatos($_POST['latitud']);
    $longitud = limpiarDatos($_POST['longitud']);
    $estado = limpiarDatos($_POST['estado']);

    if (empty($nombre) || empty($ciudad) || empty($latitud) || empty($longitud)){
      $_SESSION['mensaje_error'] = "Los campos con * son obligatorios";
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "Los campos con * son obligatorios";
      $this->redirigir("area=admin&c=sede&a=editar&id=$id");
    }

    if (!is_numeric($latitud) || !is_numeric($longitud) || $latitud < -90 || $latitud > 90 || $longitud < -180 || $longitud > 180){
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "La latitud y longitud deben ser valores numéricos válidos, entre -90 y 90 para latitud, y entre -180 y 180 para longitud";
      $this->redirigir("area=admin&c=sede&a=editar&id=$id");
    }

    $model = new Sede();
    $resultado = $model->actualizar($id, $nombre, $ciudad, $direccion, $telefono, $latitud, $longitud, $estado);

    if ($resultado > 0){
      $_SESSION['tipo_mensaje'] = "exito";
      $_SESSION['mensaje'] = "Sede actualizada exitosamente";
      $this->redirigir("area=admin&c=sede&a=index");
    } 
    else{
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "Error al actualizar la sede";
      $this->redirigir("area=admin&c=sede&a=editar&id=$id");
    }
  }

  public function eliminar($id){
    $this->soloPost("area=admin&c=sede&a=index");
    $model = new Sede();
    $resultado = $model->eliminar($id);

    if ($resultado > 0){
      $_SESSION['tipo_mensaje'] = "exito";
      $_SESSION['mensaje'] = "Sede eliminada exitosamente";
      $this->redirigir("area=admin&c=sede&a=index");
    } 
    else{
      $_SESSION['tipo_mensaje'] = "error";
      $_SESSION['mensaje'] = "Error al eliminar la sede";
      $this->redirigir("area=admin&c=sede&a=index");
    }
  }

  public function detalle($id){
    $model = new Sede();
    $sedeEncontrada = $model->encontrarSedePorId($id);

    if (empty($sedeEncontrada)){
      $_SESSION['mensaje'] = "No se encontró la sede";
      $_SESSION['tipo_mensaje'] = "error";
      $this->redirigir("area=admin&c=sede&a=index");
    }
    else{
      $busesAsignados = $model->obtenerBusesPorSede($id);
      $this->vista("admin/sede/detalle", ["sedeEncontrada" => $sedeEncontrada, "busesAsignados" => $busesAsignados]);
    }
  }

}