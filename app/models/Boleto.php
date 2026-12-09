<?php

require_once __DIR__ . '/../core/Model.php'; 
class Boleto extends Model{


  public function buscarViajeCercano($idCliente, $fechaSalida){
    $sql = "
      SELECT v.fechaSalida, v.fechaLlegadaEstimada, bo.numeroAsiento, bu.placa, bo.precio as precioCobrado, bo.estado as estadoBoleto,
        s.nombre as sedeOrigen, s.ciudad as ciudadOrigen, s1.nombre as sedeDestino, s1.ciudad as ciudadDestino
      FROM boleto bo
      INNER JOIN viaje v
      ON bo.idViaje = v.idViaje
      INNER JOIN ruta r
      ON r.idRuta = v.idRuta
      INNER JOIN sede s
      ON s.idSede = r.idSedeOrigen
      INNER JOIN sede s1
      ON s1.idSede = r.idSedeDestino
      INNER JOIN bus bu
      ON bu.idBus = v.idBus
      WHERE bo.idCliente = :idCliente
      AND v.fechaSalida >= :fechaSalida
      ORDER BY v.fechaSalida ASC
      LIMIT 1
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idCliente' => $idCliente,
      ':fechaSalida' => $fechaSalida
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function listarViajesCliente($idCliente){
    $sql = "
      SELECT bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio as precioCobrado, bo.estado as estadoBoleto,
             v.fechaSalida, v.fechaLlegadaEstimada, v.estado as estadoViaje,
             s.nombre as sedeOrigen, s.ciudad as ciudadOrigen, s1.nombre as sedeDestino, s1.ciudad as ciudadDestino
      FROM boleto bo
      INNER JOIN viaje v
      ON bo.idViaje = v.idViaje
      INNER JOIN ruta r
      ON r.idRuta = v.idRuta
      INNER JOIN sede s
      ON s.idSede = r.idSedeOrigen
      INNER JOIN sede s1
      ON s1.idSede = r.idSedeDestino
      WHERE bo.idCliente = :idCliente
      ORDER BY v.fechaSalida DESC
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idCliente' => $idCliente
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function obtenerBoletosPorViaje($idViaje){
    $sql = "
      SELECT bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio as precioCobrado, bo.estado as estadoBoleto,
             c.nombre as nombreCliente, c.apellido as apellidoCliente, c.documento as documentoCliente
      FROM boleto bo
      INNER JOIN usuario c
      ON c.idUsuario = bo.idCliente
      WHERE bo.idViaje = :idViaje
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idViaje' => $idViaje
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

}