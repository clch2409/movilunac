<?php

require_once __DIR__ . '/../core/Model.php'; 
class Boleto extends Model{



  public function buscarViajeCercano($idUsuario, $fechaSalida){
    $sql = "
      SELECT bo.idBoleto,v.fechaSalida, v.fechaLlegadaEstimada, bo.numeroAsiento, bu.placa, bo.precio as precioCobrado, bo.estado as estadoBoleto,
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
      INNER JOIN cliente c
      ON c.idCliente = bo.idCliente
      INNER JOIN usuario u
      ON u.idUsuario = c.idUsuario
      WHERE u.idUsuario = :idUsuario
      AND v.fechaSalida >= :fechaSalida
      ORDER BY v.fechaSalida ASC
      LIMIT 1
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idUsuario' => $idUsuario,
      ':fechaSalida' => $fechaSalida
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function listarViajesCliente($idUsuario){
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
      INNER JOIN cliente c
      ON c.idCliente = bo.idCliente
      INNER JOIN usuario u
      ON u.idUsuario = c.idUsuario
      WHERE u.idUsuario = :idUsuario
      ORDER BY v.fechaSalida DESC
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idUsuario' => $idUsuario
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

  public function detalleBoleto($idBoleto, $idUsuario) {
    $sql = "
        SELECT 
            bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio AS precioCobrado, bo.estado AS estadoBoleto,
            v.fechaSalida, v.fechaLlegadaEstimada, v.estado AS estadoViaje,
            bu.placa, bu.marca, bu.modelo, bu.tipo AS tipoBus,
            s.nombre AS sedeOrigen, s.ciudad AS ciudadOrigen, s.direccion AS dirOrigen,
            s.latitud AS latOrigen, s.longitud AS lngOrigen,
            s1.nombre AS sedeDestino, s1.ciudad AS ciudadDestino, s1.direccion AS dirDestino,
            s1.latitud AS latDestino, s1.longitud AS lngDestino,
            p.metodo AS metodoPago, p.estado AS estadoPago
        FROM boleto bo
        INNER JOIN viaje v ON bo.idViaje = v.idViaje
        INNER JOIN cliente c ON c.idCliente = bo.idCliente
        INNER JOIN usuario u ON u.idUsuario = c.idUsuario
        INNER JOIN ruta r ON v.idRuta = r.idRuta
        INNER JOIN bus bu ON v.idBus = bu.idBus
        INNER JOIN sede s ON r.idSedeOrigen = s.idSede
        INNER JOIN sede s1 ON r.idSedeDestino = s1.idSede
        LEFT JOIN pago p ON p.idBoleto = bo.idBoleto
        WHERE bo.idBoleto = :idBoleto
          AND u.idUsuario = :idUsuario
        LIMIT 1
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
        ':idBoleto' => $idBoleto,
        ':idUsuario' => $idUsuario
    ]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}