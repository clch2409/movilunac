<?php

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/Sede.php';
class Bus extends Model{

  const ESTADOS_BUS = [
    "disponible" => "disponible",
    "en_viaje" => "en_viaje",
    "mantenimiento" => "mantenimiento",
    "inactivo" => "inactivo"
  ];

  public function listarBuses(){
    $query = $this->bd->query("SELECT bus.*, sede.nombre AS nombreSede FROM bus INNER JOIN sede ON bus.idSede = sede.idSede");
    $buses = $query->fetchAll(PDO::FETCH_ASSOC);
    
    return $buses;
  }

  public function listarBusesDisponibles(){
    $query = $this->bd->query("SELECT bus.*, sede.nombre AS nombreSede FROM bus INNER JOIN sede ON bus.idSede = sede.idSede WHERE bus.estado = 'disponible'");
    $buses = $query->fetchAll(PDO::FETCH_ASSOC);
    
    return $buses;
  }

  public function encontrarBusPorId($id){
    $prepare = $this->bd->prepare("SELECT * FROM bus WHERE idBus = :id");
    $prepare->execute([
      ":id" => $id
    ]);
    $busEncontrado = $prepare->fetch(PDO::FETCH_ASSOC);
    $sede = new Sede();
    $sedeEncontrada = $sede->encontrarSedePorId($busEncontrado['idSede']);
    $busEncontrado['nombreSede'] = $sedeEncontrada['nombre'];

    return $busEncontrado;
  }

  public function crearBus($placa, $marca, $modelo, $tipo, $capacidad, $idSede){
    $this->bd->beginTransaction();
    try {
      $prepare = $this->bd->prepare("SELECT COUNT(*) FROM bus WHERE placa = :placa");
      $prepare->execute([
        ":placa" => $placa
      ]);
      $count = $prepare->fetchColumn();
      if ($count > 0) {
        return -1;
      }

      if ($capacidad < 10 || $capacidad > 60) {
        return -2;
      }
      $prepare = $this->bd->prepare("INSERT INTO bus(placa, marca, modelo, tipo, capacidad, idSede, estado) VALUES (:placa, :marca, :modelo, :tipo, :capacidad, :idSede, :estado)");
      $prepare->execute([
        ":placa" => $placa,
        ":marca" => $marca,
        ":modelo" => $modelo,
        ":tipo" => $tipo,
        ":capacidad" => $capacidad,
        ":idSede" => $idSede,
        ":estado" => self::ESTADOS_BUS['disponible']
      ]);
      $idBus = $this->bd->lastInsertId();
      for ($i = 1; $i <= $capacidad; $i++) {
        $prepare = $this->bd->prepare("INSERT INTO asiento(numero, idBus) VALUES (:numero, :idBus)");
        $prepare->execute([
          ":numero" => $i,
          ":idBus" => $idBus
        ]);
      }
      $this->bd->commit();
      return $idBus;
    } catch (Exception $e) {
      $this->bd->rollBack();
      return 0;
    }
  }

  public function actualizar($id, $placa, $marca, $modelo, $tipo, $idSede, $estado){
    $prepare = $this->bd->prepare("UPDATE bus SET placa = :placa, marca = :marca, modelo = :modelo, tipo = :tipo, idSede = :idSede, estado = :estado WHERE idBus = :id");
    $prepare->execute([
      ":id" => $id,
      ":placa" => $placa,
      ":marca" => $marca,
      ":modelo" => $modelo,
      ":tipo" => $tipo,
      ":idSede" => $idSede,
      ":estado" => $estado
    ]);
    return $prepare->rowCount();
  }

  public function cambiarEstado($id, $tipoEstado){
    $prepare = $this->bd->prepare("UPDATE bus SET estado = :estado WHERE idBus = :id");
    if (!array_key_exists($tipoEstado, self::ESTADOS_BUS)) {
      return 0;
    }
    $prepare->execute([
      ":id" => $id,
      ":estado" => $tipoEstado
    ]);
    return $prepare->rowCount();
  }

  public function eliminar($id){
    $prepare = $this->bd->prepare("UPDATE bus SET estado = :estado WHERE idBus = :id");
    $prepare->execute([
      ":id" => $id,
      ":estado" => self::ESTADOS_BUS['inactivo']
    ]);
    return $prepare->rowCount();
  }

  public function obtenerAsientosPorBus($idBus){
    $prepare = $this->bd->prepare("SELECT idAsiento, numero FROM asiento WHERE idBus = :idBus ORDER BY numero ASC");
    $prepare->execute([
      ":idBus" => $idBus
    ]);
    return $prepare->fetchAll(PDO::FETCH_ASSOC);
  }

}