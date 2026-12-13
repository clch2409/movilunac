<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Viaje.php';
require_once __DIR__ . '/../../models/Ruta.php';
require_once __DIR__ . '/../../models/Bus.php';
require_once __DIR__ . '/../../models/Conductor.php';
require_once __DIR__ . '/../../actions/ObtenerHora.php';

class ViajeController extends Controller {

  protected $viaje;
  protected $ruta;
  protected $bus;
  protected $conductor;
  public function __construct() {
    $this->verificarRol(ROL_ADMIN_ID);
    $this->viaje = new Viaje();
    $this->ruta = new Ruta();
    $this->bus = new Bus();
    $this->conductor = new Conductor();
  }
    
  public function index() {
    $viajes = $this->viaje->listarViajes();
    $this->vista('admin/viaje/index', ['viajes' => $viajes]);
  }
    
  public function crear(){
    $rutas = $this->ruta->listarRutasActivas();
    $buses = $this->bus->listarBusesDisponibles();
    $conductores = $this->conductor->listarConductoresActivos();
    $this->vista('admin/viaje/crear', ['rutas' => $rutas, 'buses' => $buses, 'conductores' => $conductores]);
  }

  public function editar($idViaje) {
    $viaje = $this->viaje->encontrarViajePorId($idViaje);
    if (!$viaje) {
      $_SESSION['mensaje'] = "Viaje no encontrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=index");
      exit();
    }
    $rutas = $this->ruta->listarRutasActivas();
    $buses = $this->bus->listarBusesDisponibles();
    $conductores = $this->conductor->listarConductoresActivos();
    $this->vista('admin/viaje/editar', ['viaje' => $viaje, 'rutas' => $rutas, 'buses' => $buses, 'conductores' => $conductores]);
  }

  public function guardar() {
    $this->soloPost("area=admin&c=viaje&a=index");
    $idRuta = (int)($_POST['idRuta'] ?? 0);
    $idBus = (int)($_POST['idBus'] ?? 0);
    $fechaSalida = trim($_POST['fechaSalida'] ?? '');
    $precio = ($_POST['precio'] ?? '') !== '' ? $_POST['precio'] : null;
    $idConductor = (int)($_POST['idConductor'] ?? 0);

    if (!$idRuta || !$idBus || !$idConductor || $fechaSalida === '' || strtotime($fechaSalida) === false || ($precio !== null && (!is_numeric($precio) || $precio <= 0))) {
      $_SESSION['mensaje'] = "Complete todos los campos con valores válidos (el precio debe ser mayor a 0).";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir(isset($idViaje) ? "area=admin&c=viaje&a=editar&id=$idViaje" : "area=admin&c=viaje&a=crear");
    }

    $resultado = $this->viaje->crearViaje($idRuta, $idBus, $fechaSalida, $precio, $idConductor);

    if ($resultado === -1) {
      $_SESSION['mensaje'] = "El bus seleccionado no está disponible para el viaje en las fechas indicadas.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=crear");
      exit();
    } elseif ($resultado === -2) {
      // Error al crear el viaje
      $_SESSION['mensaje'] = "Ruta no encontrada o no válida.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=crear");
      exit();
    } 
    else if ($resultado === -3) {
      // El conductor no está disponible
      $_SESSION['mensaje'] = "El bus seleccionado no está disponible para el viaje en las fechas indicadas.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=crear");
      exit();
    }
    else if ($resultado === -4) {
      // Error al crear el viaje
      $_SESSION['mensaje'] = "La fecha de salida no puede ser anterior a la fecha y hora actual.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=crear");
      exit();
    }
    else if ($resultado === -5) {
      // No hay conductores disponibles
      $_SESSION['mensaje'] = "El conductor elegido no está disponible (inactivo, licencia vencida o con otro viaje en esas fechas).";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=crear");
      exit();
    }
    else if ($resultado === 0) {
      // Error al crear el viaje
      $_SESSION['mensaje'] = "Ocurrió un error al crear el viaje. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=crear");
      exit();
    }
    else {
      // Viaje creado exitosamente
      $_SESSION['mensaje'] = "Viaje creado exitosamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
      $this->redirigir("area=admin&c=viaje&a=index");
      exit();
    }
  }

  public function actualizar($idViaje){
    $this->soloPost("area=admin&c=viaje&a=index");
    $idRuta = (int)($_POST['idRuta'] ?? 0);
    $idBus = (int)($_POST['idBus'] ?? 0);
    $fechaSalida = trim($_POST['fechaSalida'] ?? '');
    $precio = ($_POST['precio'] ?? '') !== '' ? $_POST['precio'] : null;
    $idConductor = (int)($_POST['idConductor'] ?? 0);

    if (!$idRuta || !$idBus || !$idConductor || $fechaSalida === '' || strtotime($fechaSalida) === false || ($precio !== null && (!is_numeric($precio) || $precio <= 0))) {
      $_SESSION['mensaje'] = "Complete todos los campos con valores válidos (el precio debe ser mayor a 0).";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir(isset($idViaje) ? "area=admin&c=viaje&a=editar&id=$idViaje" : "area=admin&c=viaje&a=crear");
    }

    $resultado = $this->viaje->actualizarViaje($idViaje, $idRuta, $idBus, $fechaSalida, $idConductor, $precio);

    if ($resultado === -1) {
      $_SESSION['mensaje'] = "El bus seleccionado no está disponible para el viaje en las fechas indicadas.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } elseif ($resultado === -2) {
      $_SESSION['mensaje'] = "Ruta no encontrada o no válida.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } elseif ($resultado === -3) {
      $_SESSION['mensaje'] = "El bus seleccionado no está disponible para el viaje en las fechas indicadas.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } elseif ($resultado === -4) {
      $_SESSION['mensaje'] = "La fecha de salida no puede ser anterior a la fecha y hora actual.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } elseif ($resultado === -5) {
      $_SESSION['mensaje'] = "El conductor elegido no está disponible (inactivo, licencia vencida o con otro viaje en esas fechas).";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } elseif ($resultado === -6) {
      $_SESSION['mensaje'] = "Solo se pueden editar viajes programados.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=index");
      exit();
    } elseif ($resultado === -7) {
      $_SESSION['mensaje'] = "No se puede cambiar el bus de un viaje que ya tiene boletos vendidos.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } elseif ($resultado === 0) {
      $_SESSION['mensaje'] = "Ocurrió un error al actualizar el viaje. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=editar&id=$idViaje");
      exit();
    } else {
      $_SESSION['mensaje'] = "Viaje actualizado exitosamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
      $this->redirigir("area=admin&c=viaje&a=index");
    }
  }

  public function finalizar($idViaje) {
    $this->soloPost("area=admin&c=viaje&a=index");
    $resultado = $this->viaje->finalizarViaje($idViaje);

    if ($resultado == -1) {
      $_SESSION['mensaje'] = "El viaje no existe.";
      $_SESSION['tipo_mensaje'] = 'error';
      
    } elseif ($resultado == -2) {
      $_SESSION['mensaje'] = "El viaje no se puede finalizar antes de la fecha de llegada estimada.";
      $_SESSION['tipo_mensaje'] = 'error';
    } else {
      $_SESSION['mensaje'] = "Viaje finalizado exitosamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
    }
    $this->redirigir("area=admin&c=viaje&a=index");
  }

  public function cancelar($idViaje) {
    $this->soloPost("area=admin&c=viaje&a=index");
    $resultado = $this->viaje->cancelarViaje($idViaje);
    if ($resultado) {
      $_SESSION['mensaje'] = "Viaje cancelado exitosamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
    } else {
      $_SESSION['mensaje'] = "Ocurrió un error al cancelar el viaje. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
    }
    $this->redirigir("area=admin&c=viaje&a=index");
  }

  public function iniciar($idViaje) {
    $this->soloPost("area=admin&c=viaje&a=index");
    $resultado = $this->viaje->iniciarViaje($idViaje);
    if ($resultado == -1){
      $_SESSION['mensaje'] = "El viaje no existe";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=index");
      exit();
    }
    else if ($resultado == -2){
      $_SESSION['mensaje'] = "El viaje no se puede iniciar antes de la fecha de salida programada";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=admin&c=viaje&a=index");
      exit();
    }
    else{
      $_SESSION['mensaje'] = "Viaje iniciado exitosamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
    }
    $this->redirigir("area=admin&c=viaje&a=index");
  }
}
