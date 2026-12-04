<?php


class Usuario extends Model{

  public function listarUsuarios(){
    $query = $this->bd->query("SELECT * FROM usuario");
    $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
    return $usuarios;
  }

  public function validarLogin($usuario, $contrasena): array | bool{
    $prepare = $this->bd->prepare("SELECT * FROM usuario WHERE nombreUsuario = :usuario");
    $prepare->execute([
      "usuario" => $usuario
    ]);

    $usuarioEncontrado = $prepare->fetch(PDO::FETCH_ASSOC);
    if (empty($usuarioEncontrado)){
      return false;
    }
    else if (isset($usuarioEncontrado) and !password_verify($contrasena, $usuarioEncontrado['contrasena'])){
      return false;
    }

    return $usuarioEncontrado;
  }

  public function registrar($usuario, $contrasena, $email){
    $prepare = $this->bd->prepare("SELECT * FROM usuario WHERE nombreUsuario = :usuario");
    $prepare -> execute([
      "usuario" => $usuario
    ]);
    if ($prepare->rowCount() > 0){
      return false;
    }
    $prepare = $this->bd->prepare("SELECT * FROM usuario WHERE email = :email");
    $prepare -> execute([
      "email" => $email
    ]);
    if ($prepare->rowCount() > 0){
      return false;
    }

    $password_hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $prepare = $this->bd->prepare("INSERT INTO usuario(nombreUsuario, contrasena, idRol) VALUES (:user, :pass, :rol)");
    $prepare -> execute([
      "user" => $usuario,
      "pass" => $password_hash,
      "id" => ROL_CLIENTE_ID,
    ]);
  }

  public function generarNombreUsuario($nombre, $apPaterno){
    return "$nombre.$apPaterno@movilunac.pe";
  }


}