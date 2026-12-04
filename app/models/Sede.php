<?php

require_once __DIR__ . '/../core/Model.php';

class Sede extends Model{

  public function listarSedes(){
    $query = $this->bd->query("SELECT * FROM sede");
    $sedes = $query->fetchAll(PDO::FETCH_ASSOC);
    return $sedes;
  }

  public function encontrarSedePorId($id){
    $prepare = $this->bd->prepare("SELECT * FROM sede WHERE idSede = :id");
    $prepare->execute([
      ":id" => $id
    ]);
    $sedeEncontrada = $prepare->fetch(PDO::FETCH_ASSOC);

    return $sedeEncontrada;
  }

  public function crearSede($nombre, $ciudad, $direccion, $telefono, $latitud, $longitud, $estado){
    $prepare = $this->bd->prepare("INSERT INTO sede(nombre, ciudad, direccion, telefono, latitud, longitud, estado) VALUES (:nombre, :ciudad, :direccion, :telefono, :latitud, :longitud, :estado)");
    $prepare->execute([
      ":nombre" => $nombre,
      ":ciudad" => $ciudad,
      ":direccion" => $direccion,
      ":telefono" => $telefono,
      ":latitud" => $latitud,
      ":longitud" => $longitud,
      ":estado" => $estado
    ]);
    return $this->bd->lastInsertId();
  }

  public function actualizar($id, $nombre, $ciudad, $direccion, $telefono, $latitud, $longitud, $estado){
    $prepare = $this->bd->prepare("UPDATE sede SET nombre = :nombre, ciudad = :ciudad, direccion = :direccion, telefono = :telefono, latitud = :latitud, longitud = :longitud, estado = :estado WHERE idSede = :id");
    $prepare->execute([
      ":id" => $id,
      ":nombre" => $nombre,
      ":ciudad" => $ciudad,
      ":direccion" => $direccion,
      ":telefono" => $telefono,
      ":latitud" => $latitud,
      ":longitud" => $longitud,
      ":estado" => $estado
    ]);
    return $prepare->rowCount();
  }

  public function eliminar($id){
    $prepare = $this->bd->prepare("UPDATE sede SET estado = 'inactiva' WHERE idSede = :id");
    $prepare->execute([
      ":id" => $id
    ]);
    return $prepare->rowCount();
  }

  public function reactivar($id){
    $prepare = $this->bd->prepare("UPDATE sede SET estado = 'activa' WHERE idSede = :id");
    $prepare->execute([
      ":id" => $id
    ]);
    return $prepare->rowCount();
  }

  public function obtenerBusesPorSede($idSede){
    $prepare = $this->bd->prepare("SELECT * FROM bus WHERE idSede = :idSede");
    $prepare->execute([
      ":idSede" => $idSede
    ]);
    $buses = $prepare->fetchAll(PDO::FETCH_ASSOC);
    return $buses;
  }

}