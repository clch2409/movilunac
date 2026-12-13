<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Estadistica.php';

class DashboardController extends Controller {

  public function __construct() {
    $this->verificarRol(ROL_ADMIN_ID);
  }

  public function index() {
    $m = new Estadistica();
    $datos = [
      'ventasPorDia' => $m->ventasPorDia(14),
      'rutasTop' => $m->rutasTop(5),
      'ventasPorVendedor' => $m->ventasPorVendedor(),
      'viajesPorEstado' => $m->viajesPorEstado(),
    ];
    $this->vista('admin/dashboard/index', [
      'titulo' => 'Dashboard',
      'resumen' => $m->resumen(),
      'datosGraficos' => $datos,
      'usarChart' => true,
      'scriptsExtra' => ['dashboard'],
    ]);
  }
}
