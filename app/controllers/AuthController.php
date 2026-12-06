<?php

require __DIR__ . '/../models/Usuario.php';
require __DIR__ . '/../actions/LimpiarDatos.php';

class AuthController extends Controller{


  public function login(){
    if (isset($_SESSION['idUsuario'], $_SESSION['idrol'])) {
      $this->redirigir($this->inicioPorRol($_SESSION['idrol']));
    }
    $this->vista("auth/login", ["estilosExtra" => ["login.css"]]);
  }

  private function inicioPorRol($idRol){
    return match((int)$idRol) {
      ROL_ADMIN_ID    => "area=admin&c=bus&a=index",
      ROL_VENDEDOR_ID => "area=vendedor&c=cliente&a=index",
      default         => "area=cliente&c=viaje&a=index",
    };
  }

  public function logout(){
    session_destroy();
    $this->redirigir("c=auth&a=login");
  }

  public function validar(){
    $model = new Usuario();
    $usuario = limpiarDatos($_POST['nombreUsuario']);
    $contrasena = limpiarDatos($_POST['contrasena']);
    
    if (empty($usuario) || empty($contrasena)){
      $mensaje = "Todos los campos son obligatorios";
      $_SESSION['mensaje_error'] = $mensaje;
      $this->redirigir("c=auth&a=login");
      return;
    }

    $validado = $model->validarLogin($usuario, $contrasena);

    if ($validado){
      $_SESSION['idrol'] = $validado['idrol'];
      $_SESSION['nombre'] = $validado['nombreUsuario'];
      $_SESSION['idUsuario'] = $validado['idUsuario'];
      if ($validado['idrol'] == ROL_ADMIN_ID){
        $this->redirigir("area=admin&c=bus&a=index");
      }
      else if ($validado['idrol'] == ROL_VENDEDOR_ID){
        $this->redirigir("area=vendedor&c=cliente&a=index");
      }
      else if ($validado['idrol'] == ROL_CLIENTE_ID){
        $this->redirigir("area=cliente&c=viaje&a=index");
      }
      unset($_SESSION['mensaje']);
    }
    else if ($validado === -3){
      $mensaje = "El usuario se encuentra inactivo. Por favor, contacte con el administrador.";
      $_SESSION['mensaje_error'] = $mensaje;
      $this->redirigir("c=auth&a=login");
    }
    else{
      $mensaje = "Ingrese correctamente sus datos";
      $_SESSION['mensaje_error'] = $mensaje;
      $this->redirigir("c=auth&a=login");
    }
  }



}