<?php


class Usuario extends Model{

  const ROLES_USUARIO = [
    "admin" => "administrador",
    "vendedor" => "vendedor",
    "cliente" => "cliente"
  ];

  public function listarUsuarios($rol = null){
    //COALESCE -> Devuelve el primer valor no nulo de la lista de argumentos. Si todos los valores son nulos, devuelve NULL.
    $sql = "SELECT u.idUsuario, u.nombreUsuario, u.estado,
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
LEFT JOIN sede s      ON s.idSede = v.idSede";
    if ($rol !== null && $rol !== 'all') {
      $sql .= " WHERE r.nombreRol = :rol";
    }
    $sql .= " ORDER BY u.idUsuario;";
    if ($rol !== null && $rol !== 'all') {
      $query = $this->bd->prepare($sql);
      $query->execute([':rol' => $rol]);
    } else {
      $query = $this->bd->query($sql);
    }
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
      return -1;
    }
    else if (isset($usuarioEncontrado) and !password_verify($contrasena, $usuarioEncontrado['contrasena'])){
      return -2;
    }
    else if ($usuarioEncontrado['estado'] === 'inactivo'){
      return -3;
    }

    return $usuarioEncontrado;
  }

  public function registrar($contrasena, $estado, $rol, $nombres, $apPaterno, $apMaterno, $dni, $telefono, $email, $fechaContratacion = '', $idSede = null){
    $nombreUsuario = $this->generarNombreUsuario($nombres, $apPaterno);
    $idRol = match($rol){
      "admin" => ROL_ADMIN_ID,
      "vendedor" => ROL_VENDEDOR_ID,
      "cliente" => ROL_CLIENTE_ID,
      default => throw new Exception("Rol inválido")
    };
    $prepare = $this->bd->prepare("SELECT * FROM usuario WHERE nombreUsuario = :nombreUsuario");
    $prepare->execute([
      "nombreUsuario" => $nombreUsuario
    ]);
    if ($prepare->rowCount() > 0){
      return -1;
    }

    $prepare = $this->bd->prepare("SELECT * FROM cliente WHERE dni = :dni");
    $prepare->execute([
      "dni" => $dni
    ]);
    if ($prepare->rowCount() > 0){
      return -2;
    }

    $prepare = $this->bd->prepare("SELECT * FROM vendedor WHERE dni = :dni");
    $prepare->execute([
      "dni" => $dni
    ]);
    if ($prepare->rowCount() > 0){
      return -2;
    }

    $prepare = $this->bd->prepare("SELECT * FROM cliente WHERE telefono = :telefono");
    $prepare->execute([
      "telefono" => $telefono
    ]);
    if ($prepare->rowCount() > 0){
      return -3;
    }

    $prepare = $this->bd->prepare("SELECT * FROM vendedor WHERE telefono = :telefono");
    $prepare->execute([
      "telefono" => $telefono
    ]);
    if ($prepare->rowCount() > 0){
      return -3;
    }

    $prepare = $this->bd->prepare("SELECT * FROM cliente WHERE email = :email");
    $prepare->execute([
      "email" => $email
    ]);
    if ($prepare->rowCount() > 0){
      return -4;
    }

    $prepare = $this->bd->prepare("SELECT * FROM vendedor WHERE email = :email");
    $prepare->execute([
      "email" => $email
    ]);
    if ($prepare->rowCount() > 0){
      return -4;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
      return -5; // Correo electrónico inválido
    }

    if (!preg_match(REGEX_CONTRASENA, $contrasena)) {
      return -6; // Contraseña no cumple con los requisitos
    }

    if ($idRol == ROL_VENDEDOR_ID && empty($idSede)) {
      return -7; // El vendedor debe tener una sede asignada
    }

    $password_hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $this->bd->beginTransaction();
    try {
        $prepare = $this->bd->prepare("INSERT INTO usuario (nombreUsuario, contrasena, estado, idRol) VALUES (:nombreUsuario, :contrasena, :estado, :idRol)");
        $prepare->execute([
          "nombreUsuario" => $nombreUsuario,
          "contrasena" => $password_hash,
          "estado" => $estado,
          "idRol" => $idRol
        ]);
        $idUsuario = $this->bd->lastInsertId();   // justo después del insert, antes de otro

        if ($idRol == ROL_CLIENTE_ID){
          $prepare = $this->bd->prepare("INSERT INTO cliente (nombres, apPaterno, apMaterno, dni, telefono, fechaRegistro, email, idUsuario) VALUES (:nombres, :apPaterno, :apMaterno, :dni, :telefono, CURDATE(), :email, :idUsuario)");
          $prepare->execute([
            "nombres" => $nombres, "apPaterno" => $apPaterno, "apMaterno" => $apMaterno,
            "dni" => $dni, "telefono" => $telefono, "email" => $email, "idUsuario" => $idUsuario
          ]);
        }
        else if ($idRol == ROL_VENDEDOR_ID){
          $prepare = $this->bd->prepare("INSERT INTO vendedor (nombres, apPaterno, apMaterno, dni, telefono, fechaContratacion, email, idSede, idUsuario) VALUES (:nombres, :apPaterno, :apMaterno, :dni, :telefono, :fechaContratacion, :email, :idSede, :idUsuario)");
          $prepare->execute([
            "nombres" => $nombres, "apPaterno" => $apPaterno, "apMaterno" => $apMaterno,
            "dni" => $dni, "telefono" => $telefono, "email" => $email, "fechaContratacion" => $fechaContratacion,
            "idSede" => $idSede, "idUsuario" => $idUsuario
          ]);
        }
        $this->bd->commit();
        return true;
    }
    catch (PDOException $e) {
      if ($this->bd->inTransaction()) {
        $this->bd->rollBack();
      }
      $_SESSION['debug'] = $e->getMessage();
      return ($e->errorInfo[1] ?? 0) == 1062 ? -7 : 0;   // 1062 = valor duplicado (UNIQUE)
    }
  }
  public function obtenerUsuarioPorId($id){
    $prepare = $this->bd->prepare("SELECT u.idUsuario, u.nombreUsuario, u.estado,
       r.nombreRol,
       r.idRol,
       COALESCE(c.nombres,    v.nombres)    AS nombres,
       COALESCE(c.apPaterno,  v.apPaterno)  AS apPaterno,
       COALESCE(c.apMaterno,  v.apMaterno)  AS apMaterno,
       COALESCE(c.dni,        v.dni)        AS dni,
       COALESCE(c.telefono,   v.telefono)   AS telefono,
        COALESCE(c.email,      v.email)      AS email,
       s.nombre AS sede,
       s.idSede AS idSede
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

  public function actualizar($id, $contrasena, $estado, $idRol, $nombres, $apPaterno, $apMaterno, $dni, $telefono, $email, $fechaContratacion, $idSede = null){
    $nombreUsuario = $this->generarNombreUsuario($nombres, $apPaterno);

    $prepare = $this->bd->prepare("SELECT * FROM usuario WHERE nombreUsuario = :nombreUsuario and idUsuario != :id");
    $prepare->execute([
      "nombreUsuario" => $nombreUsuario,
      "id" => $id
    ]);
    if ($prepare->rowCount() > 0){
      return -1;
    }

    $prepare = $this->bd->prepare("SELECT * FROM cliente WHERE dni = :dni and idUsuario != :id");
    $prepare->execute([
      "dni" => $dni,
      "id" => $id
    ]);
    if ($prepare->rowCount() > 0){
      return -2;
    }

    $prepare = $this->bd->prepare("SELECT * FROM vendedor WHERE dni = :dni and idUsuario != :id");
    $prepare->execute([
      "dni" => $dni,
      "id" => $id
    ]);
    if ($prepare->rowCount() > 0){
      return -2;
    }

    $prepare = $this->bd->prepare("SELECT * FROM cliente WHERE telefono = :telefono and idUsuario != :id");
    $prepare->execute([
      "telefono" => $telefono,
      "id" => $id
    ]);
    if ($prepare->rowCount() > 0){
      return -3;
    }

    $prepare = $this->bd->prepare("SELECT * FROM vendedor WHERE telefono = :telefono and idUsuario != :id");
    $prepare->execute([
      "telefono" => $telefono,
      "id" => $id
    ]);
    if ($prepare->rowCount() > 0){
      return -3;
    }

    $prepare = $this->bd->prepare("SELECT * FROM cliente WHERE email = :email and idUsuario != :id");
    $prepare->execute([
      "email" => $email,
      "id" => $id
    ]);
    if ($prepare->rowCount() > 0){
      return -4;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
      return -5; // Correo electrónico inválido
    }

    if (!empty($contrasena) && !preg_match(REGEX_CONTRASENA, $contrasena)) {
      return -6; // Contraseña no cumple con los requisitos
    }

    if ($idRol == ROL_VENDEDOR_ID && empty($idSede)) {
      return -7; // El vendedor debe tener una sede asignada
    }

    $this->bd->beginTransaction();
    try{
      if (!empty($contrasena)){
        $password_hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $prepare = $this->bd->prepare("UPDATE usuario SET nombreUsuario = :nombreUsuario, contrasena = :contrasena, estado = :estado WHERE idUsuario = :id");
        $prepare -> execute([
          "id" => $id,
          "nombreUsuario" => $nombreUsuario,
          "contrasena" => $password_hash,
          "estado" => $estado,
        ]);
      }
      else{
        $prepare = $this->bd->prepare("UPDATE usuario SET nombreUsuario = :nombreUsuario, estado = :estado WHERE idUsuario = :id");
        $prepare -> execute([
          "id" => $id,
          "nombreUsuario" => $nombreUsuario,
          "estado" => $estado,
        ]);
      }

      if ($idRol == ROL_CLIENTE_ID){
        $prepare = $this->bd->prepare("UPDATE cliente SET nombres = :nombres, apPaterno = :apPaterno, apMaterno = :apMaterno, dni = :dni, telefono = :telefono, email = :email WHERE idUsuario = :id");
        $prepare -> execute([
          "id" => $id,
          "nombres" => $nombres,
          "apPaterno" => $apPaterno,
          "apMaterno" => $apMaterno,
          "dni" => $dni,
          "telefono" => $telefono,
          "email" => $email
        ]);
      }
      else if ($idRol == ROL_VENDEDOR_ID){
        $prepare = $this->bd->prepare("UPDATE vendedor SET nombres = :nombres, apPaterno = :apPaterno, apMaterno = :apMaterno, dni = :dni, telefono = :telefono, email = :email, fechaContratacion = :fechaContratacion, idSede = :idSede WHERE idUsuario = :id");
        $prepare -> execute([
          "id" => $id,
          "nombres" => $nombres,
          "apPaterno" => $apPaterno,
          "apMaterno" => $apMaterno,
          "dni" => $dni,
          "telefono" => $telefono,
          "email" => $email,
          "fechaContratacion" => $fechaContratacion,
          "idSede" => $idSede
        ]);
      }
    }
    catch(PDOException $e) {
      if ($this->bd->inTransaction()) {
        $this->bd->rollBack();
      }
      $_SESSION['debug'] = $e->getMessage();
      return ($e->errorInfo[1] ?? 0) == 1062 ? -5 : 0;   // 1062 = valor duplicado (UNIQUE)
    }
    $this->bd->commit();
    return true;
  }

  public function buscarUsuarioPorDni($dni, $tipoUsuario){
    $tabla = match($tipoUsuario){
      "cliente" => "cliente",
      "vendedor" => "vendedor",
      default => throw new Exception("Tipo de usuario inválido")
    };
    $prepare = $this->bd->prepare("SELECT * FROM $tabla INNER JOIN usuario u ON u.idUsuario = $tabla.idUsuario WHERE dni = :dni");
    $prepare->execute([
      "dni" => $dni
    ]);
    return $prepare->fetch(PDO::FETCH_ASSOC);
  }

  public function eliminar($id){
    $this->bd->beginTransaction();
    try{
      $prepare = $this->bd->prepare("SELECT estado, idrol FROM usuario WHERE idUsuario = :id");
      $prepare -> execute([
        "id" => $id
      ]);
      $usuario = $prepare->fetch(PDO::FETCH_ASSOC);
      $estadoUsuario = $usuario['estado'];
      $idRol = $usuario['idrol'];
      if ($estadoUsuario === 'inactivo'){
        return -1; // Usuario ya inactivo
      }
      else if ($idRol ==$_SESSION['idrol']){
        return -2; // No se puede eliminar el usuario que está actualmente logueado
      }
      $prepare = $this->bd->prepare("UPDATE usuario SET estado = 'inactivo' WHERE idUsuario = :id");
      $prepare -> execute([
        "id" => $id
      ]);
    }
    catch(PDOException $e) {
      if ($this->bd->inTransaction()) {
        $this->bd->rollBack();
      }
      $_SESSION['debug'] = $e->getMessage();
      return 0;
    }
    $this->bd->commit();
    return $prepare->rowCount();
  }

  public function generarNombreUsuario($nombre, $apPaterno){
    $nombre = lcfirst(explode(" ", $nombre)[0]);
    $apPaterno = lcfirst($apPaterno);
    return "$nombre.$apPaterno@movilunac.pe";
  }


}