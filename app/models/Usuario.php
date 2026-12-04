<?php


class Usuario extends Model{

  const ROLES_USUARIO = [
    "admin" => "administrador",
    "vendedor" => "vendedor",
    "cliente" => "cliente"
  ];

  public function listarUsuarios(){
    //COALESCE -> Devuelve el primer valor no nulo de la lista de argumentos. Si todos los valores son nulos, devuelve NULL.
    $query = $this->bd->query("SELECT u.idUsuario, u.nombreUsuario, u.estado,
       r.nombreRol,
       COALESCE(c.nombres,    v.nombres)    AS nombres,
       COALESCE(c.apPaterno,  v.apPaterno)  AS apPaterno,
       COALESCE(c.apMaterno,  v.apMaterno)  AS apMaterno,
       COALESCE(c.dni,        v.dni)        AS dni,
       COALESCE(c.telefono,   v.telefono)   AS telefono,
       COALESCE(c.email,      v.email)      AS email,
       s.nombre AS sede
FROM usuario u
JOIN rol r            ON r.idRol = u.idrol
LEFT JOIN cliente c   ON c.idUsuario = u.idUsuario
LEFT JOIN vendedor v  ON v.idUsuario = u.idUsuario
LEFT JOIN sede s      ON s.idSede = v.idSede
ORDER BY u.idUsuario;");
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
      "rol" => ROL_CLIENTE_ID,
    ]);
  }

  public function obtenerUsuarioPorId($id){
    $prepare = $this->bd->prepare("SELECT u.idUsuario, u.nombreUsuario, u.estado,
       r.nombreRol,
       COALESCE(c.nombres,    v.nombres)    AS nombres,
       COALESCE(c.apPaterno,  v.apPaterno)  AS apPaterno,
       COALESCE(c.apMaterno,  v.apMaterno)  AS apMaterno,
       COALESCE(c.dni,        v.dni)        AS dni,
       COALESCE(c.telefono,   v.telefono)   AS telefono,
        COALESCE(c.email,      v.email)      AS email,
       s.nombre AS sede
FROM usuario u
JOIN rol r            ON r.idRol = u.idrol
LEFT JOIN cliente c   ON c.idUsuario = u.idUsuario
LEFT JOIN vendedor v  ON v.idUsuario = u.idUsuario
LEFT JOIN sede s      ON s.idSede = v.idSede
WHERE u.idUsuario = :id");
    $prepare -> execute([
      "id" => $id
    ]);
    return $prepare->fetch(PDO::FETCH_ASSOC);
  }

  public function actualizarUsuario($id, $nombreUsuario, $contrasena, $estado, $idRol, $nombres, $apPaterno, $apMaterno, $dni, $telefono, $idSede = null){
    if (!empty($contrasena)){
      $password_hash = password_hash($contrasena, PASSWORD_DEFAULT);
      $prepare = $this->bd->prepare("UPDATE usuario SET nombreUsuario = :nombreUsuario, contrasena = :contrasena, estado = :estado WHERE idUsuario = :id");
      $prepare -> execute([
        "id" => $id,
        "nombreUsuario" => $nombreUsuario,
        "contrasena" => $password_hash,
        "estado" => $estado
      ]);
    }
    else{
      $prepare = $this->bd->prepare("UPDATE usuario SET nombreUsuario = :nombreUsuario, estado = :estado WHERE idUsuario = :id");
      $prepare -> execute([
        "id" => $id,
        "nombreUsuario" => $nombreUsuario,
        "estado" => $estado
      ]);
    }

    if ($idRol == ROL_CLIENTE_ID){
      $prepare = $this->bd->prepare("UPDATE cliente SET nombres = :nombres, apPaterno = :apPaterno, apMaterno = :apMaterno, dni = :dni, telefono = :telefono WHERE idUsuario = :id");
      $prepare -> execute([
        "id" => $id,
        "nombres" => $nombres,
        "apPaterno" => $apPaterno,
        "apMaterno" => $apMaterno,
        "dni" => $dni,
        "telefono" => $telefono
      ]);
    }
    else if ($idRol == ROL_VENDEDOR_ID){
      $prepare = $this->bd->prepare("UPDATE vendedor SET nombres = :nombres, apPaterno = :apPaterno, apMaterno = :apMaterno, dni = :dni, telefono = :telefono, idSede = :idSede WHERE idUsuario = :id");
      $prepare -> execute([
        "id" => $id,
        "nombres" => $nombres,
        "apPaterno" => $apPaterno,
        "apMaterno" => $apMaterno,
        "dni" => $dni,
        "telefono" => $telefono,
        "idSede" => $idSede
      ]);
    }

    return $prepare->rowCount();
  }

  public function generarNombreUsuario($nombre, $apPaterno){
    return "$nombre.$apPaterno@movilunac.pe";
  }


}