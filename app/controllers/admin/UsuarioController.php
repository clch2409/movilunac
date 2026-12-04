
<?php

require_once __DIR__.'/../../models/Usuario.php';
require_once __DIR__.'/../../actions/LimpiarDatos.php';
require_once __DIR__.'/../../models/Sede.php';


class UsuarioController extends Controller{
  
  public function __construct()
  {
    $this->verificarRol(ROL_ADMIN_ID);
  }

  public function index(){
    $model = new Usuario();
    $usuarios = $model->listarUsuarios();
    $this->vista("admin/usuario/index", ['usuarios' => $usuarios, 'roles' => Usuario::ROLES_USUARIO]);
  }

  public function editar($id){
    $model = new Usuario();
    $modelSede = new Sede();
    $sedes = $modelSede->listarSedes();
    $this->vista("admin/usuario/editar", ["usuario" => $model->obtenerUsuarioPorId($id), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $sedes]);
  }

  public function crear(){
    $model = new Sede();
    $sedes = $model->listarSedes();
    $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $sedes]);
  }
}