<?php

require __DIR__ . '/../models/UsuarioModel.php';

class AuthController extends Controller{

  public function login(){
    $this->vista("auth/login");
  }

  public function validar(){
    $model = new UsuarioModel();
    $usuario = $model->sanitizarDatos($_POST['nombreUsuario']);
    $contrasena = $model->sanitizarDatos($_POST['contrasena']);
    $validado = $model->validarLogin($usuario, $contrasena);

    if ($validado){
      $this->redirigir("area=cliente&c=cliente&a=index");
    }
  }



}