<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Boleto.php';

class BoletoController extends Controller {

  protected $boleto;

  public function __construct() {
    $this->verificarRol(ROL_ADMIN_ID);
    $this->boleto = new Boleto();
  }

  public function index() {
    $fecha = fn($k) => (isset($_GET[$k]) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET[$k])) ? $_GET[$k] : '';
    $filtros = [
      'q' => trim($_GET['q'] ?? ''),
      'estado' => $_GET['estado'] ?? '',
      'desde' => $fecha('desde'),
      'hasta' => $fecha('hasta'),
    ];
    $this->vista('admin/boleto/index', [
      'titulo' => 'Boletos y pagos',
      'boletos' => $this->boleto->listarTodos($filtros),
      'filtros' => $filtros,
    ]);
  }

  public function detalle($id) {
    $c = $this->boleto->comprobante((int)$id);
    if (!$c) {
      $this->mensaje("Boleto no encontrado.", 'error');
      $this->redirigir("area=admin&c=boleto&a=index");
    }
    $this->vista('admin/boleto/detalle', ['titulo' => 'Boleto ' . $c['codigo'], 'c' => $c]);
  }

  public function anular($id) {
    $this->soloPost("area=admin&c=boleto&a=index");
    $res = $this->boleto->anular((int)$id);
    $msg = [
      1  => ["Boleto anulado. El asiento quedó libre y el pago se marcó como anulado.", 'exito'],
      -1 => ["El boleto no existe.", 'error'],
      -2 => ["El boleto ya estaba anulado.", 'error'],
      -3 => ["No se puede anular: el viaje ya salió o finalizó.", 'error'],
      0  => ["Ocurrió un error al anular el boleto. No se modificó nada.", 'error'],
    ];
    [$texto, $tipo] = $msg[$res] ?? $msg[0];
    $this->mensaje($texto, $tipo);
    $this->redirigir("area=admin&c=boleto&a=detalle&id=" . (int)$id);
  }
}
