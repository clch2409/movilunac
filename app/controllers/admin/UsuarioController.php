
<?php

require_once __DIR__.'/../../models/Usuario.php';
require_once __DIR__.'/../../actions/LimpiarDatos.php';
require_once __DIR__.'/../../models/Sede.php';


class UsuarioController extends Controller{
  
  protected $sede;
  protected $sedes;
  public function __construct()
  {
    $this->verificarRol(ROL_ADMIN_ID);
    $this->sede = new Sede();
    $this->sedes = $this->sede->listarSedes();
  }

  public function index($rol = null){
    $model = new Usuario();
    $usuarios = $model->listarUsuarios($rol);
    $this->vista("admin/usuario/index", ['usuarios' => $usuarios, 'roles' => Usuario::ROLES_USUARIO]);
  }

  public function editar($id){
    $model = new Usuario();
    $this->vista("admin/usuario/editar", ["usuario" => $model->obtenerUsuarioPorId($id), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes, "scriptsExtra" => ["usuario"]]);
  }

  public function crear(){
    $model = new Sede();
    $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes, "scriptsExtra" => ["usuario"]]);
  }

  public function guardar(){
    $model = new Usuario();
    $resultado = $model->registrar(
      limpiarDatos($_POST['password']),
      limpiarDatos($_POST['estado']),
      $_POST['rol'],
      limpiarDatos($_POST['nombres']),
      limpiarDatos($_POST['apPaterno']),
      limpiarDatos($_POST['apMaterno']),
      limpiarDatos($_POST['dni']),
      limpiarDatos($_POST['telefono']),
      $_POST['email'],
      isset($_POST['idSede']) ? $_POST['idSede'] : null
    );

    if ($resultado === -1){
      $_SESSION['mensaje'] = "El nombre de usuario generado ya existe. Por favor, cambie los nombres o apellidos.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -2){
      $_SESSION['mensaje'] = "El DNI ingresado ya está registrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -3){
      $_SESSION['mensaje'] = "El teléfono ingresado ya está registrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -4){
      $_SESSION['mensaje'] = "El correo electrónico ingresado ya está registrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -5){
      $_SESSION['mensaje'] = "El nombre de usuario generado ya existe. Por favor, cambie los nombres o apellidos.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -6){
      $_SESSION['mensaje'] = "El correo electrónico ingresado no es válido.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -7){
      $_SESSION['mensaje'] = "La contraseña no cumple con los requisitos de seguridad.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === 0){
      $_SESSION['mensaje'] = "Ocurrió un error al registrar el usuario. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/crear", ['roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else{
      $this->redirigir("area=admin&c=usuario&a=index");
    }
  }

  public function actualizar(){
    $model = new Usuario();
    $resultado = $model->actualizar(
      limpiarDatos($_POST['idUsuario']),
      limpiarDatos($_POST['password']),
      limpiarDatos($_POST['estado']),
      $_POST['rol'],
      limpiarDatos($_POST['nombres']),
      limpiarDatos($_POST['apPaterno']),
      limpiarDatos($_POST['apMaterno']),
      limpiarDatos($_POST['dni']),
      limpiarDatos($_POST['telefono']),
      $_POST['email'],
      isset($_POST['idSede']) ? $_POST['idSede'] : null
    );

    if ($resultado === -1){
      $_SESSION['mensaje'] = "El nombre de usuario generado ya existe. Por favor, cambie los nombres o apellidos.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/editar", ['usuario' => $model->obtenerUsuarioPorId($_POST['idUsuario']), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -2){
      $_SESSION['mensaje'] = "El DNI ingresado ya está registrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/editar", ['usuario' => $model->obtenerUsuarioPorId($_POST['idUsuario']), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -3){
      $_SESSION['mensaje'] = "El teléfono ingresado ya está registrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/editar", ['usuario' => $model->obtenerUsuarioPorId($_POST['idUsuario']), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -4){
      $_SESSION['mensaje'] = "El correo electrónico ingresado ya está registrado.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/editar", ['usuario' => $model->obtenerUsuarioPorId($_POST['idUsuario']), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === -5){
      $_SESSION['mensaje'] = "El nombre de usuario generado ya existe. Por favor, cambie los nombres o apellidos.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/editar", ['usuario' => $model->obtenerUsuarioPorId($_POST['idUsuario']), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else if ($resultado === 0){
      $_SESSION['mensaje'] = "Ocurrió un error al actualizar el usuario. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
      $this->vista("admin/usuario/editar", ['usuario' => $model->obtenerUsuarioPorId($_POST['idUsuario']), 'roles' => Usuario::ROLES_USUARIO, 'sedes' => $this->sedes]);
    }
    else{
      $this->redirigir("area=admin&c=usuario&a=index");
    }
  }

  public function eliminar($id){
    $model = new Usuario();
    $resultado = $model->eliminar($id);

    if ($resultado === 0){
      $_SESSION['mensaje'] = "Ocurrió un error al eliminar el usuario. Por favor, inténtelo nuevamente.";
      $_SESSION['tipo_mensaje'] = 'error';
    }
    else if ($resultado === -1){
      $_SESSION['mensaje'] = "El usuario ya está inactivo.";
      $_SESSION['tipo_mensaje'] = 'error';
    }
    else if ($resultado === -2){
      $_SESSION['mensaje'] = "No se puede eliminar el usuario que está actualmente logueado.";
      $_SESSION['tipo_mensaje'] = 'error';
    }
    else{
      $_SESSION['mensaje'] = "Usuario eliminado correctamente.";
      $_SESSION['tipo_mensaje'] = 'exito';
    }

    $this->redirigir("area=admin&c=usuario&a=index");
  }
}