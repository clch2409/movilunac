<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Sede.php';
require_once __DIR__ . '/../../models/Viaje.php';
require_once __DIR__ . '/../../models/Bus.php';
require_once __DIR__ . '/../../models/Usuario.php';
require_once __DIR__ . '/../../models/Boleto.php';

class VentaController extends Controller {

  protected $sede;
  protected $viaje;
  protected $usuario;
  protected $boleto;
  protected $bus;

  public function __construct() {
    $this->verificarRol(ROL_VENDEDOR_ID);
    $this->sede = new Sede();
    $this->viaje = new Viaje();
    $this->usuario = new Usuario();
    $this->boleto = new Boleto();
    $this->bus = new Bus();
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

  public function cliente($idViaje, $idCliente = null) {
    $viajeEncontrado = $this->viaje->encontrarViajePorId($idViaje);
    $this->vista('vendedor/venta/cliente', ['viajeEncontrado' => $viajeEncontrado]);
  }

  public function documento() {
    $documento = $_GET['documento'] ?? null;
    $idViaje = $_GET['id'];

    if (!$documento || !$idViaje) {
      $_SESSION['mensaje'] = "Documento no proporcionado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=cliente&id=$idViaje");
      return;
    }

    $cliente = $this->usuario->buscarUsuarioPorDni($documento, 'cliente');
    $viajeEncontrado = $this->viaje->encontrarViajePorId($idViaje);

    if ($cliente) {
      $this->vista("vendedor/venta/cliente", ['cliente' => $cliente, 'viajeEncontrado' => $viajeEncontrado]);
    } else {
      $_SESSION['mensaje'] = "Cliente no encontrado. Por favor, registre al cliente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("vendedor/venta/cliente", ['viajeEncontrado' => $viajeEncontrado]);
    }
  }

  public function registrarCliente(){
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $_SESSION['mensaje'] = "Método de solicitud no válido.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

    $nombre = trim($_POST['nombre'] ?? '');
    $apPaterno = trim($_POST['apPaterno'] ?? '');
    $apMaterno = trim($_POST['apMaterno'] ?? '');
    $documento = trim($_POST['documento'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $correo = trim($_POST['email'] ?? '');
    $idViaje = filter_var($_POST['idViaje'] ?? null, FILTER_VALIDATE_INT);
    $contrasena = $_POST['password'] ?? '';

    if (!$idViaje || $idViaje < 1) {
      $_SESSION['mensaje'] = "No se pudo identificar el viaje. Seleccione nuevamente el viaje para registrar al cliente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

    $urlCliente = "area=vendedor&c=venta&a=cliente&id=$idViaje";
    if (!$nombre || !$apPaterno || !$apMaterno || !$documento || !$telefono || !$correo || !$contrasena) {
      $_SESSION['mensaje'] = "Por favor, complete todos los campos obligatorios del cliente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir($urlCliente);
    }

    $resultado = $this->usuario->registrar(
      $contrasena,
      'activo',
      'cliente',
      $nombre,
      $apPaterno,
      $apMaterno,
      $documento,
      $telefono,
      $correo
    );

    if ($resultado === true) {
      $usuario = $this->usuario->buscarUsuarioPorDni($documento, 'cliente');
      if (!$usuario || empty($usuario['idUsuario'])) {
        $_SESSION['mensaje'] = "El cliente se registró, pero no se pudo cargar para continuar con la venta.";
        $_SESSION['tipo_mensaje'] = 'error';
        $this->redirigir($urlCliente);
      }

      $_SESSION['mensaje'] = "Cliente registrado exitosamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
      $this->redirigir("area=vendedor&c=venta&a=asiento&id=$idViaje&doc=". urlencode($documento));
    }

    $mensajesError = [
      -1 => "El nombre de usuario generado ya existe. Cambie los nombres o apellidos del cliente.",
      -2 => "El DNI ingresado ya está registrado.",
      -3 => "El teléfono ingresado ya está registrado.",
      -4 => "El correo electrónico ingresado ya está registrado.",
      -5 => "El correo electrónico ingresado no es válido.",
      -6 => "La contraseña no cumple con los requisitos de seguridad.",
      -7 => "Uno de los datos del cliente ya está registrado.",
      0 => "Ocurrió un error al registrar el cliente. Por favor, inténtelo nuevamente."
    ];

    $_SESSION['mensaje'] = $mensajesError[$resultado] ?? "Ocurrió un error al registrar el cliente. Por favor, inténtelo nuevamente.";
    $_SESSION['tipo_mensaje'] = 'error';
    $this->redirigir($urlCliente);
  }

  public function asiento(){
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

    $idViaje = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $documento = trim(urldecode($_GET['doc'] ?? ''));

    if (!$idViaje || $idViaje < 1 || empty($documento)) {
      $_SESSION['mensaje'] = "No se pudo identificar el viaje o el cliente. Seleccione nuevamente el viaje para continuar con la venta.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

    $viajeEncontrado = $this->viaje->encontrarViajePorId($idViaje);
    if (!$viajeEncontrado || $viajeEncontrado['estado'] !== 'programado') {
      $_SESSION['mensaje'] = "El viaje seleccionado no existe o ya no se encuentra programado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

    if ((int)$viajeEncontrado['asientosDisponibles'] <= 0) {
      $_SESSION['mensaje'] = "Este viaje ya no cuenta con asientos disponibles.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

    $clienteEncontrado = $this->usuario->buscarUsuarioPorDni($documento, 'cliente');
    if (!$clienteEncontrado) {
      $_SESSION['mensaje'] = "No se encontró el cliente especificado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=cliente&id=$idViaje");
    }

    $boletos = $this->boleto->obtenerBoletosPorViaje($idViaje);
    $boletosOcupados = array_map(function($boleto) {
      return (int)$boleto['numeroAsiento'];
    }, $boletos);

    $asientosBus = $this->bus->obtenerAsientosPorBus($viajeEncontrado['idBus']);

    $this->vista('vendedor/venta/asiento', [
      'viajeEncontrado' => $viajeEncontrado,
      'clienteEncontrado' => $clienteEncontrado,
      'boletosOcupados' => $boletosOcupados,
      'asientosBus' => $asientosBus,
      'scriptsExtra' => ['estadoAsiento']
    ]);
  }
}