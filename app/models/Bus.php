<?php

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . './Sede.php';
class Bus extends Model{

  const ESTADOS_BUS = [
    "disponible" => "disponible",
    "mantenimiento" => "mantenimiento",
    "de_viaje" => "de_viaje",
  ];

  public function listarBuses(){
    $query = $this->bd->query("SELECT * FROM bus");
    $buses = $query->fetchAll(PDO::FETCH_ASSOC);
    foreach ($buses as &$bus) {
      $sede = new Sede();
      $sedeEncontrada = $sede->encontrarSedePorId($bus['idSede']);
      $bus['nombreSede'] = $sedeEncontrada['nombre'];
    }
    return $buses;
  }

  public function encontrarBusPorId($id){
    $prepare = $this->bd->prepare("SELECT * FROM bus WHERE idBus = :id");
    $prepare->execute([
      ":id" => $id
    ]);
    $busEncontrado = $prepare->fetch(PDO::FETCH_ASSOC);

    return $busEncontrado;
  }

  public function crearBus($placa, $marca, $modelo, $capacidad, $idSede){
    $this->bd->beginTransaction();
    try {
      $prepare = $this->bd->prepare("INSERT INTO bus(placa, marca, modelo, capacidad, idSede, estado) VALUES (:placa, :marca, :modelo, :capacidad, :idSede, :estado)");
      $prepare->execute([
        ":placa" => $placa,
        ":marca" => $marca,
        ":modelo" => $modelo,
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

  public function actualizar($id, $placa, $marca, $modelo, $capacidad, $idSede, $estado){
    $prepare = $this->bd->prepare("UPDATE bus SET placa = :placa, marca = :marca, modelo = :modelo, capacidad = :capacidad, idSede = :idSede, estado = :estado WHERE idBus = :id");
    $prepare->execute([
      ":id" => $id,
      ":placa" => $placa,
      ":marca" => $marca,
      ":modelo" => $modelo,
      ":capacidad" => $capacidad,
      ":idSede" => $idSede,
      ":estado" => $estado
    ]);
    return $prepare->rowCount();
  }

  public function cambiarEstado($id, $tipoEstado){
    $prepare = $this->bd->prepare("UPDATE bus SET estado = :estado WHERE idBus = :id");
    if (!array_key_exists($tipoEstado, self::ESTADOS_BUS)) {
      return 0; // Estado inválido, no se realiza la actualización
    }
    $prepare->execute([
      ":id" => $id,
      ":estado" => $tipoEstado
    ]);
    return $prepare->rowCount();
  }

  public function obetenerAsientosPorBus($idBus){
    $prepare = $this->bd->prepare("SELECT numero FROM asiento WHERE idBus = :idBus");
    $prepare->execute([
      ":idBus" => $idBus
    ]);
    $asientos = $prepare->fetchAll(PDO::FETCH_ASSOC);
    return $asientos;
  }

}