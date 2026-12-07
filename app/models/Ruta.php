<?php

require_once __DIR__.'/../core/Model.php';

class Ruta extends Model{

  public function listarRutas(){
    $sql = "
      SELECT r.idRuta,
              s.nombre as sedeOrigen, s1.nombre as sedeDestino,
                r.distanciaKm as distancia,
                r.duracionMin as duracion,
                r.precioBase,
                r.estado
      FROM ruta r
      INNER JOIN sede s
      ON idSedeOrigen = s.idSede
      INNER JOIN sede s1
      ON idSedeDestino = s1.idSede;
    ";
    $query = $this->bd->query($sql);
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }

  public function listarRutasActivas(){
    $sql = "
      SELECT r.idRuta,
              s.nombre as sedeOrigen, s1.nombre as sedeDestino,
                r.distanciaKm as distancia,
                r.duracionMin as duracion,
                r.precioBase,
                r.estado
      FROM ruta r
      INNER JOIN sede s
      ON idSedeOrigen = s.idSede
      INNER JOIN sede s1
      ON idSedeDestino = s1.idSede
      WHERE r.estado = 'activa';
    ";
    $query = $this->bd->query($sql);
    return $query->fetchAll(PDO::FETCH_ASSOC);
  }

  public function guardarRuta($idSedeOrigen, $idSedeDestino, $distanciaKm, $duracionMin, $precioBase, $estado){
    if ($idSedeOrigen === $idSedeDestino){
      return -1;
    }

    $prepare = $this->bd->prepare("SELECT * FROM ruta WHERE idSedeOrigen = :idSedeOrigen AND idSedeDestino = :idSedeDestino");
    $prepare->execute([
      ':idSedeOrigen' => $idSedeOrigen,
      ':idSedeDestino' => $idSedeDestino
    ]);

    if ($prepare->rowCount() > 0){
      return -2;
    }

    $this->bd->beginTransaction();
    try{
      $sql = "
      INSERT INTO ruta (idSedeOrigen, idSedeDestino, distanciaKm, duracionMin, precioBase, estado)
      VALUES (:idSedeOrigen, :idSedeDestino, :distanciaKm, :duracionMin, :precioBase, :estado);
      ";
      $prepare = $this->bd->prepare($sql);
      $prepare->execute([
        ':idSedeOrigen' => $idSedeOrigen,
        ':idSedeDestino' => $idSedeDestino,
        ':distanciaKm' => $distanciaKm,
        ':duracionMin' => $duracionMin,
        ':precioBase' => $precioBase,
        ':estado' => $estado
      ]);
    }
    catch(PDOException $e){
      $this->bd->rollBack();
      $_SESSION['debug'] = $e->getMessage();
      return 0;
    }
    $this->bd->commit();
    return $prepare->execute();
  }

  public function actualizarRuta($idRuta, $idSedeOrigen, $idSedeDestino, $distanciaKm, $duracionMin, $precioBase, $estado){
    if ($idSedeOrigen === $idSedeDestino){
      return -1;
    }

    $prepare = $this->bd->prepare("SELECT * FROM ruta WHERE idSedeOrigen = :idSedeOrigen AND idSedeDestino = :idSedeDestino AND idRuta != :idRuta");
    $prepare->execute([
      ':idSedeOrigen' => $idSedeOrigen,
      ':idSedeDestino' => $idSedeDestino,
      ':idRuta' => $idRuta
    ]);

    if ($prepare->rowCount() > 0){
      return -2;
    }

    $this->bd->beginTransaction();
    try{
      $sql = "
      UPDATE ruta
      SET idSedeOrigen = :idSedeOrigen,
          idSedeDestino = :idSedeDestino,
          distanciaKm = :distanciaKm,
          duracionMin = :duracionMin,
          precioBase = :precioBase,
          estado = :estado
      WHERE idRuta = :idRuta;
      ";
      $prepare = $this->bd->prepare($sql);
      $prepare->execute([
        ':idRuta' => $idRuta,
        ':idSedeOrigen' => $idSedeOrigen,
        ':idSedeDestino' => $idSedeDestino,
        ':distanciaKm' => $distanciaKm,
        ':duracionMin' => $duracionMin,
        ':precioBase' => $precioBase,
        ':estado' => $estado
      ]);
    }
    catch(PDOException $e){
      $this->bd->rollBack();
      $_SESSION['debug'] = $e->getMessage();
      return 0;
    }
    $this->bd->commit();
    return true;
  }

  public function eliminarRuta($idRuta){
    $prepare = $this->bd->prepare("SELECT * FROM ruta WHERE idRuta = :idRuta");
    $prepare->execute([':idRuta' => $idRuta]);
    $ruta = $prepare->fetch(PDO::FETCH_ASSOC);
    if ($ruta['estado'] === 'inactiva'){
      return -1;
    }

    $this->bd->beginTransaction();
    try{
      $sql = "UPDATE ruta SET estado = 'inactiva' WHERE idRuta = :idRuta";
      $prepare = $this->bd->prepare($sql);
      $prepare->execute([':idRuta' => $idRuta]);
    }
    catch(PDOException $e){
      $this->bd->rollBack();
      $_SESSION['debug'] = $e->getMessage();
      return false;
    }
    $this->bd->commit();
    return true;
  }

  public function obtenerRutaPorId($idRuta){
    $prepare = $this->bd->prepare("SELECT * FROM ruta WHERE idRuta = :idRuta");
    $prepare->execute([':idRuta' => $idRuta]);
    return $prepare->fetch(PDO::FETCH_ASSOC);
  }
}