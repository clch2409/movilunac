
<?php

require_once __DIR__.'/../../models/Usuario.php';
require_once __DIR__.'/../../actions/LimpiarDatos.php';


class UsuarioController extends Controller{
  
  public function __construct()
  {
    $this->verificarRol(ROL_ADMIN_ID);
  }

  public function index(){
    $model = new Usuario();
    $this->vista("admin/usuario/index", ["usuarios" => $model->listarUsuarios()]);
  }
}