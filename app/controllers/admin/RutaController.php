<?php

require_once __DIR__.'/../../core/Controller.php';
require_once __DIR__.'/../../models/Ruta.php';
require_once __DIR__.'/../../models/Sede.php';
require_once __DIR__.'/../../actions/LimpiarDatos.php';

class RutaController extends Controller{

  protected $sede;
  protected $sedes;

  public function __construct()
  {
    $this->verificarRol(ROL_ADMIN_ID);
    $this->sede = new Sede();
    $this->sedes = $this->sede->listarSedes();
  }

  public function index(){
    $model = new Ruta();
    $rutas = $model->listarRutas();
    $this->vista("admin/ruta/index", ['rutas' => $rutas]);
  }

  public function crear(){
    $this->vista("admin/ruta/crear", ['sedes' => $this->sedes]);
  }

  public function guardar(){
    $this->soloPost("area=admin&c=ruta&a=index");
    $model = new Ruta();
    $resultado = $model->guardarRuta(
      $_POST['idSedeOrigen'],
      $_POST['idSedeDestino'],
      limpiarDatos($_POST['distancia']),
      limpiarDatos($_POST['duracion']),
      limpiarDatos($_POST['precioBase']),
      $_POST['estado']
    );

    if ($resultado === -1){
      $_SESSION['mensaje'] = "La sede de origen y la sede de destino no pueden ser iguales.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/ruta/crear", ['sedes' => $this->sedes]);
    }
    else if ($resultado === -2){
      $_SESSION['mensaje'] = "Ya existe una ruta registrada con la misma sede de origen y destino.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/ruta/crear", ['sedes' => $this->sedes]);
    }
    else if ($resultado === 0){
      $_SESSION['mensaje'] = "Ocurrió un error al registrar la ruta. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/ruta/crear", ['sedes' => $this->sedes]);
    }
    else{
      $_SESSION['mensaje'] = "Ruta registrada correctamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
      $this->redirigir("area=admin&c=ruta&a=index");
    }
  }

  public function editar($id){
    $model = new Ruta();
    $ruta = $model->obtenerRutaPorId($id);
    if ($ruta === false){
      $_SESSION['mensaje'] = "No se encontró la ruta especificada.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=ruta&a=index");
    }
    else{
      $this->vista("admin/ruta/editar", ['ruta' => $ruta, 'sedes' => $this->sedes]);
    }
  }

  public function actualizar($id){
    $this->soloPost("area=admin&c=ruta&a=index");
    $model = new Ruta();
    $resultado = $model->actualizarRuta(
      $id,
      $_POST['idSedeOrigen'],
      $_POST['idSedeDestino'],
      limpiarDatos($_POST['distancia']),
      limpiarDatos($_POST['duracion']),
      limpiarDatos($_POST['precioBase']),
      $_POST['estado']
    );

    if ($resultado === -1){
      $_SESSION['mensaje'] = "La sede de origen y la sede de destino no pueden ser iguales.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/ruta/editar", ['ruta' => $ruta, 'sedes' => $this->sedes]);
    }
    else if ($resultado === 0){
      $_SESSION['mensaje'] = "Ocurrió un error al actualizar la ruta. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/ruta/editar", ['ruta' => $ruta, 'sedes' => $this->sedes]);
    }
    else{
      $_SESSION['mensaje'] = "Ruta actualizada correctamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
      $this->redirigir("area=admin&c=ruta&a=index");
    }
  }

  public function eliminar($id){
    $this->soloPost("area=admin&c=ruta&a=index");
    $model = new Ruta();
    $resultado = $model->eliminarRuta($id);
    if ($resultado === -1){
      $_SESSION['mensaje'] = "No se puede eliminar una ruta que ya está inactiva.";
      $_SESSION['tipo_mensaje'] = 'error';
    }
    else if ($resultado === false){
      $_SESSION['mensaje'] = "Ocurrió un error al eliminar la ruta. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
    }
    else{
      $_SESSION['mensaje'] = "Ruta eliminada correctamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
    }
    $this->redirigir("area=admin&c=ruta&a=index");
  }
}