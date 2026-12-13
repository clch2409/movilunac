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

    if (!$origen || !$destino) {
      $this->mensaje("Por favor, complete todos los campos de búsqueda.", 'error');
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }
    if ($origen === $destino) {
      $_SESSION['mensaje'] = "La sede de origen y destino no pueden ser la misma.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=buscar");
      return;
    }
    
    $viajes = $this->viaje->buscarViaje($origen, $destino, $fecha ?: null);
    $sedes = $this->sede->listarSedes();
    $this->vista('vendedor/venta/buscar', ['sedes' => $sedes, 'viajes' => $viajes]);
  }

  public function cliente($idViaje, $idCliente = null) {
    $viajeEncontrado = $this->viaje->encontrarViajePorId($idViaje);
    if (!$viajeEncontrado || $viajeEncontrado['estado'] !== 'programado') {
      $this->mensaje("El viaje seleccionado no existe o ya no está programado.", 'error');
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }
    $this->vista('vendedor/venta/cliente', ['viajeEncontrado' => $viajeEncontrado]);
  }

  public function documento() {
    $documento = trim($_GET['documento'] ?? '');
    $idViaje = (int)($_GET['id'] ?? 0);

    if (!$documento || !$idViaje) {
      $_SESSION['mensaje'] = "Documento no proporcionado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->redirigir("area=vendedor&c=venta&a=cliente&id=$idViaje");
      return;
    }

    $cliente = $this->usuario->buscarUsuarioPorDni($documento, 'cliente');
    $viajeEncontrado = $this->viaje->encontrarViajePorId($idViaje);
    if (!$viajeEncontrado) {
      $this->mensaje("El viaje no existe.", 'error');
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }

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

  // Paso 4a: confirmar datos y elegir método de pago (recibe POST del croquis de asientos)
  public function pago(){
    $this->soloPost("area=vendedor&c=venta&a=buscar");
    $idViaje = filter_var($_POST['viaje_id'] ?? null, FILTER_VALIDATE_INT);
    $documento = trim($_POST['cliente_documento'] ?? '');
    $idAsiento = filter_var($_POST['asiento_id'] ?? null, FILTER_VALIDATE_INT);
    $datos = $this->datosVenta($idViaje, $documento, $idAsiento);
    $datos['metodos'] = Boleto::METODOS_PAGO;
    $this->vista('vendedor/venta/pago', $datos);
  }

  // Paso 4b: registra boleto + pago en una transacción
  public function confirmar(){
    $this->soloPost("area=vendedor&c=venta&a=buscar");
    $idViaje = filter_var($_POST['viaje_id'] ?? null, FILTER_VALIDATE_INT);
    $documento = trim($_POST['cliente_documento'] ?? '');
    $idAsiento = filter_var($_POST['asiento_id'] ?? null, FILTER_VALIDATE_INT);
    $metodo = $_POST['metodo'] ?? '';
    $referencia = trim($_POST['referencia'] ?? '');

    $datos = $this->datosVenta($idViaje, $documento, $idAsiento);
    $idVendedor = $this->boleto->idVendedorPorUsuario($_SESSION['idUsuario']);

    if ($metodo !== 'efectivo' && $referencia === '' && in_array($metodo, Boleto::METODOS_PAGO, true)) {
      $this->mensaje("Ingrese el número de operación o referencia del pago con " . $metodo . ".", 'error');
      $datos['metodos'] = Boleto::METODOS_PAGO;
      $this->vista('vendedor/venta/pago', $datos);
      return;
    }

    $res = $this->boleto->vender($idViaje, $datos['clienteEncontrado']['idcliente'], $idVendedor, $idAsiento, $metodo, $referencia);

    if ($res > 0) {
      $this->mensaje("Venta registrada correctamente.");
      $this->redirigir("area=vendedor&c=venta&a=comprobante&id=$res");
    }
    $errores = [
      -1 => "El viaje ya no está disponible para la venta.",
      -2 => "El asiento seleccionado no pertenece al bus de este viaje.",
      -3 => "Asiento no disponible: otro vendedor lo acaba de vender. Elija otro asiento.",
      -4 => "Método de pago no válido.",
      -5 => "No se pudo identificar al cliente o al vendedor.",
      0  => "Ocurrió un error al registrar la venta. No se guardó nada; inténtelo nuevamente.",
    ];
    $this->mensaje($errores[$res] ?? $errores[0], 'error');
    $this->redirigir("area=vendedor&c=venta&a=asiento&id=$idViaje&doc=" . urlencode($documento));
  }

  public function comprobante($id){
    $c = $this->boleto->comprobante((int)$id);
    // Un vendedor solo puede ver los comprobantes de sus propias ventas
    if (!$c || (int)$c['vendedorUsuario'] !== (int)$_SESSION['idUsuario']) {
      $this->mensaje("Comprobante no encontrado.", 'error');
      $this->redirigir("area=vendedor&c=venta&a=historial");
    }
    $this->vista('vendedor/venta/comprobante', ['c' => $c, 'titulo' => 'Comprobante ' . $c['codigo']]);
  }

  public function historial(){
    $desde = $_GET['desde'] ?? '';
    $hasta = $_GET['hasta'] ?? '';
    $ok = fn($d) => $d === '' || preg_match('/^\d{4}-\d{2}-\d{2}$/', $d);
    if (!$ok($desde) || !$ok($hasta)) { $desde = $hasta = ''; }
    $ventas = $this->boleto->ventasDelVendedor($_SESSION['idUsuario'], $desde ?: null, $hasta ?: null);
    $this->vista('vendedor/venta/historial', ['ventas' => $ventas, 'desde' => $desde, 'hasta' => $hasta, 'titulo' => 'Mis ventas']);
  }

  private function datosVenta($idViaje, $documento, $idAsiento){
    if (!$idViaje || $documento === '' || !$idAsiento) {
      $this->mensaje("Debe elegir un asiento antes de continuar.", 'error');
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }
    $viaje = $this->viaje->encontrarViajePorId($idViaje);
    $cliente = $this->usuario->buscarUsuarioPorDni($documento, 'cliente');
    $back = "area=vendedor&c=venta&a=asiento&id=$idViaje&doc=" . urlencode($documento);
    if (!$viaje || !$cliente || $viaje['estado'] !== 'programado') {
      $this->mensaje("No se pudo validar el viaje o el cliente.", 'error');
      $this->redirigir("area=vendedor&c=venta&a=buscar");
    }
    $asiento = null;
    foreach ($this->bus->obtenerAsientosPorBus($viaje['idBus']) as $a) {
      if ((int)$a['idAsiento'] === (int)$idAsiento) { $asiento = $a; }
    }
    $ocupados = array_map(fn($b) => (int)$b['numeroAsiento'], $this->boleto->obtenerBoletosPorViaje($idViaje));
    if (!$asiento || in_array((int)$asiento['numero'], $ocupados, true)) {
      $this->mensaje("El asiento elegido no está disponible. Elija otro.", 'error');
      $this->redirigir($back);
    }
    return ['viajeEncontrado' => $viaje, 'clienteEncontrado' => $cliente, 'asientoElegido' => $asiento, 'titulo' => 'Pago'];
  }
}
