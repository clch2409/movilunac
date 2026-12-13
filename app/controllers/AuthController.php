<?php

require __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller{

  public function login(){
    // Si ya inició sesión no se vuelve a mostrar el login (evita ver el navbar en esta pantalla)
    if (isset($_SESSION['idUsuario'], $_SESSION['idrol'])) {
      $this->redirigir($this->inicioPorRol($_SESSION['idrol']));
    }
    $this->vista("auth/login", ["estilosExtra" => ["login.css"]]);
  }

  private function inicioPorRol($idRol){
    return match((int)$idRol) {
      ROL_ADMIN_ID    => "area=admin&c=dashboard&a=index",
      ROL_VENDEDOR_ID => "area=vendedor&c=inicio&a=index",
      default         => "area=cliente&c=inicio&a=index",
    };
  }

  public function logout(){
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $p = session_get_cookie_params();
      setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    session_start();
    $this->redirigir("c=auth&a=login");
  }

  public function validar(){
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $this->redirigir("c=auth&a=login");
    }

    // La contraseña NO se "limpia": se compara tal cual contra el hash (htmlspecialchars la alteraría)
    $usuario = trim($_POST['nombreUsuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if ($usuario === '' || $contrasena === ''){
      $_SESSION['mensaje_error'] = "Todos los campos son obligatorios";
      $this->redirigir("c=auth&a=login");
    }

    $model = new Usuario();
    $validado = $model->validarLogin($usuario, $contrasena);

    if (is_array($validado)){
      session_regenerate_id(true);
      $_SESSION['idrol'] = (int)$validado['idrol'];
      $_SESSION['nombre'] = $validado['nombreUsuario'];
      $_SESSION['idUsuario'] = (int)$validado['idUsuario'];
      unset($_SESSION['mensaje_error']);
      $this->redirigir($this->inicioPorRol($validado['idrol']));
    }

    if ($validado === -3){
      $_SESSION['mensaje_error'] = "El usuario se encuentra inactivo. Por favor, contacte con el administrador.";
    }
    else{
      // Mismo mensaje para usuario inexistente y contraseña errónea (no revela cuál falló)
      $_SESSION['mensaje_error'] = "Usuario o contraseña incorrectos";
    }
    $this->redirigir("c=auth&a=login");
  }

}
