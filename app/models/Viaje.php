<?php

require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/Bus.php';
require_once __DIR__ . '/Conductor.php';

class Viaje extends Model{


  public function listarViajes($estado = null) {
    $sql = "SELECT v.idViaje, v.fechaSalida, v.fechaLlegadaEstimada, v.precio, v.estado,
      s.nombre as sedeOrigen, s.ciudad as ciudadOrigen, s1.nombre as sedeDestino, s1.ciudad as ciudadDestino,
      c.nombres as nombreConductor, c.apPaterno as apellidoConductor,
      b.placa as placaBus, b.tipo as tipoBus, b.capacidad as capacidad, 
      COUNT(bo.idBoleto) as asientosOcupados,
      (b.capacidad - COUNT(bo.idBoleto)) as asientosDisponibles
    FROM viaje v
    INNER JOIN ruta r ON v.idRuta = r.idRuta
    INNER JOIN bus b ON v.idBus = b.idBus
    INNER JOIN sede s ON r.idSedeOrigen = s.idSede
    INNER JOIN sede s1 ON r.idSedeDestino = s1.idSede
    INNER JOIN conductor c ON v.idConductor = c.idConductor
    LEFT JOIN boleto bo ON v.idViaje = bo.idViaje AND bo.estado = 'vendido'";
    
    $params = [];
    if ($estado) {
      $sql .= " WHERE v.estado = :estado AND v.fechaSalida >= NOW()";
      $params[':estado'] = $estado;
    }
    $sql .= " GROUP BY v.idViaje, v.fechaSalida, v.fechaLlegadaEstimada, v.precio, v.estado,
      sedeOrigen, ciudadOrigen, sedeDestino, ciudadDestino,
      nombreConductor, apellidoConductor,
      placaBus, tipoBus, capacidad
      ORDER BY v.fechaSalida ASC;";
      
    $stmt = $this->bd->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function verificarDisponibilidadBusEnViajes($idBus, $fechaSalida, $fechaLlegadaEstimada, $idViaje = null) {
    $sql = "SELECT COUNT(*) as count
            FROM viaje
            WHERE idBus = :idBus
              AND estado IN ('programado', 'en_curso')
              AND (
                (fechaSalida <= :fechaLlegadaEstimada AND fechaLlegadaEstimada >= :fechaSalida)
              )";
    
    if ($idViaje) {
        $sql .= " AND idViaje != :idViaje";
    }

    $stmt = $this->bd->prepare($sql);
    $stmt->bindParam(':idBus', $idBus);
    $stmt->bindParam(':fechaSalida', $fechaSalida);
    $stmt->bindParam(':fechaLlegadaEstimada', $fechaLlegadaEstimada);
    
    if ($idViaje) {
        $stmt->bindParam(':idViaje', $idViaje);
    }

    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['count'] == 0; // Retorna true si no hay viajes en conflicto
  }

  public function crearViaje($idRuta, $idBus, $fechaSalida, $precio, $idConductor, $estado = 'programado') {
    $conductor = new Conductor();
    if (!$this->verificarEstadoBus($idBus)) {
      return -1; // El bus no está disponible
    }

    // Obtener la duración de la ruta
    $prepareRuta = $this->bd->prepare("SELECT duracionMin as duracion, precioBase FROM ruta WHERE idRuta = :idRuta");
    $prepareRuta->execute([
      ":idRuta" => $idRuta
    ]);
    $ruta = $prepareRuta->fetch(PDO::FETCH_ASSOC);
    if (!$ruta) {
      return -2; // Ruta no encontrada
    }
    $duracion = $ruta['duracion'];

    // Calcular la fecha de llegada estimada
    $fechaLlegadaEstimada = $this->calcularFechaLlegadaEstimada($fechaSalida, $duracion);

    // Verificar disponibilidad del bus en el rango de fechas
    if (!$this->verificarDisponibilidadBusEnViajes($idBus, $fechaSalida, $fechaLlegadaEstimada)) {
      return -3; // El bus tiene un viaje en conflicto
    }

    if (!$this->verificarFechaSalida($fechaSalida)) {
      return -4; // La fecha de salida es anterior a la fecha actual
    }

    // Verificar disponibilidad del conductor en el rango de fechas
    // El conductor ELEGIDO debe estar activo, con licencia vigente y sin viajes que se crucen
    if (!$conductor->estaDisponible($idConductor, $fechaSalida, $fechaLlegadaEstimada)) {
      return -5;
    }

    $this->bd->beginTransaction();
    try{
      // Insertar el viaje en la base de datos
      $prepareInsert = $this->bd->prepare("INSERT INTO viaje (idRuta, idBus, fechaSalida, fechaLlegadaEstimada, precio, estado, idConductor) VALUES (:idRuta, :idBus, :fechaSalida, :fechaLlegadaEstimada, :precio, :estado, :idConductor)");
      if ($precio == null){
        $prepareInsert->execute([
          ":idRuta" => $idRuta,
          ":idBus" => $idBus,
          ":fechaSalida" => $fechaSalida,
          ":fechaLlegadaEstimada" => $fechaLlegadaEstimada,
          ":precio" => $ruta['precioBase'], // Usar el precio base de la ruta si no se proporciona un precio
          ":estado" => $estado,
          ":idConductor" => $idConductor
        ]);
      } else {
        $prepareInsert->execute([
          ":idRuta" => $idRuta,
          ":idBus" => $idBus,
          ":fechaSalida" => $fechaSalida,
          ":fechaLlegadaEstimada" => $fechaLlegadaEstimada,
          ":precio" => $precio,
          ":estado" => $estado,
          ":idConductor" => $idConductor
        ]);
      }
    } catch (Exception $e) {
      $this->bd->rollBack();
      $_SESSION['debug'] = $e->getMessage();
      return 0; // Error al crear el viaje
    }
    $this->bd->commit();
    return 1; // Viaje creado exitosamente
  }

  public function actualizarViaje($idViaje, $idRuta, $idBus, $fechaSalida, $idConductor, $precio = null) {
    $conductor = new Conductor();
    if (!$this->verificarEstadoBus($idBus)) {
      return -1; // El bus no está disponible
    }

    // Obtener la duración de la ruta
    $prepareRuta = $this->bd->prepare("SELECT duracionMin as duracion, precioBase FROM ruta WHERE idRuta = :idRuta");
    $prepareRuta->execute([
      ":idRuta" => $idRuta
    ]);
    $ruta = $prepareRuta->fetch(PDO::FETCH_ASSOC);
    if (!$ruta) {
      return -2; // Ruta no encontrada
    }
    $duracion = $ruta['duracion'];

    // Calcular la fecha de llegada estimada
    $fechaLlegadaEstimada = $this->calcularFechaLlegadaEstimada($fechaSalida, $duracion);

    // Verificar disponibilidad del bus en el rango de fechas, excluyendo el viaje actual
    if (!$this->verificarDisponibilidadBusEnViajes($idBus, $fechaSalida, $fechaLlegadaEstimada, $idViaje)) {
      return -3; // El bus tiene un viaje en conflicto
    }

    if (!$this->verificarFechaSalida($fechaSalida)) {
      return -4; // La fecha de salida es anterior a la fecha actual
    }

    // Verificar disponibilidad del conductor en el rango de fechas
    if (!$conductor->estaDisponible($idConductor, $fechaSalida, $fechaLlegadaEstimada, $idViaje)) {
      return -5;
    }

    // Con boletos vendidos no se puede cambiar el bus (los asientos ya vendidos pertenecen al bus original)
    $actual = $this->encontrarViajePorId($idViaje);
    if (!$actual || $actual['estado'] !== 'programado') {
      return -6;
    }
    if ((int)$actual['idBus'] !== (int)$idBus && (int)$actual['asientosOcupados'] > 0) {
      return -7;
    }

    $this->bd->beginTransaction();
    try {
    // Actualizar el viaje
      $prepare = $this->bd->prepare("UPDATE viaje SET idRuta = :idRuta, idBus = :idBus, fechaSalida = :fechaSalida, fechaLlegadaEstimada = :fechaLlegadaEstimada, precio = :precio, idConductor = :idConductor WHERE idViaje = :idViaje");
      if ($precio == null){
      $prepare->execute([
        ":idRuta" => $idRuta,
        ":idBus" => $idBus,
        ":fechaSalida" => $fechaSalida,
        ":fechaLlegadaEstimada" => $fechaLlegadaEstimada,
        ":precio" => $ruta['precioBase'], // Usar el precio base de la ruta si no se proporciona un precio
        ":idConductor" => $idConductor,
        ":idViaje" => $idViaje
      ]);
    } else {
      $prepare->execute([
        ":idRuta" => $idRuta,
        ":idBus" => $idBus,
        ":fechaSalida" => $fechaSalida,
        ":fechaLlegadaEstimada" => $fechaLlegadaEstimada,
        ":precio" => $precio,
        ":idConductor" => $idConductor,
        ":idViaje" => $idViaje
      ]);
    }
      $this->bd->commit();
      return 1;
    } catch (Exception $e) {
      $this->bd->rollBack();
      $_SESSION['debug'] = $e->getMessage();
      return 0; // Error al actualizar el viaje
    }
  }

  public function buscarViaje($idOrigen, $idDestino, $fechaSalida) {
    $sql = "SELECT v.idViaje, v.fechaSalida, v.fechaLlegadaEstimada, v.precio,
            s.nombre as sedeOrigen, s.ciudad as ciudadOrigen, s1.ciudad as ciudadDestino, s1.nombre as sedeDestino,
            b.placa as placaBus, b.tipo as tipoBus,
            b.capacidad as capacidad,
            COUNT(bo.idBoleto) as asientosOcupados,
            (b.capacidad - COUNT(bo.idBoleto)) as asientosDisponibles
            FROM viaje v
            INNER JOIN ruta r ON v.idRuta = r.idRuta
            INNER JOIN bus b ON v.idBus = b.idBus
            INNER JOIN sede s ON r.idSedeOrigen = s.idSede
            INNER JOIN sede s1 ON r.idSedeDestino = s1.idSede
            LEFT JOIN boleto bo ON v.idViaje = bo.idViaje AND bo.estado = 'vendido'
            WHERE s.idSede = :origen AND s1.idSede = :destino AND v.estado = 'programado'";
    
    $params = [
      ":origen" => $idOrigen,
      ":destino" => $idDestino
    ];

    if (!empty($fechaSalida)) {
      $sql .= " AND DATE(v.fechaSalida) = :fechaSalida AND v.fechaSalida >= NOW()";
      $params[":fechaSalida"] = $fechaSalida;
    } else {
      $sql .= " AND v.fechaSalida >= NOW()";
    }

    $sql .= " GROUP BY v.idViaje, v.fechaSalida, v.fechaLlegadaEstimada, v.precio,
            sedeOrigen, ciudadOrigen, sedeDestino, ciudadDestino,
            placaBus, tipoBus, capacidad
            ORDER BY v.fechaSalida ASC;";

    $stmt = $this->bd->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function verificarEstadoBus($idBus) {
    $bus = new Bus();
    $busEncontrado = $bus->encontrarBusPorId($idBus);
    return $busEncontrado['estado'] === Bus::ESTADOS_BUS['disponible'];
  }

  public function calcularFechaLlegadaEstimada($fechaSalida, $duracion) {
    $fechaSalidaObj = new DateTime($fechaSalida);
    $fechaSalidaObj->modify("+{$duracion} minutes");
    return $fechaSalidaObj->format('Y-m-d H:i:s');
  }

  public function verificarFechaSalida($fechaSalida){
    $hoy = new DateTime();
    $fecha = new DateTime($fechaSalida);
    return $fecha >= $hoy;
  }

  public function iniciarViaje($idViaje) {
    $viajeEncontrado = $this->encontrarViajePorId($idViaje);
    if (!$viajeEncontrado) {
      return -1; // Viaje no encontrado
      }
    $fechaSalida = new DateTime($viajeEncontrado['fechaSalida']);
    $fechaActual = new DateTime();

    if ($fechaActual < $fechaSalida) {
      return -2; // No se puede iniciar el viaje antes de la fecha de salida
    }
    $prepare = $this->bd->prepare("UPDATE viaje SET estado = 'en_curso' WHERE idViaje = :idViaje");
    $prepare->execute([
      ":idViaje" => $idViaje
    ]);
    return $prepare->rowCount();
  }

  public function finalizarViaje($idViaje) {
    $viajeEncontrado = $this->encontrarViajePorId($idViaje);
    if (!$viajeEncontrado) {
      return -1; // Viaje no encontrado
    }

    $fechaLlegadaEstimada = new DateTime($viajeEncontrado['fechaLlegadaEstimada']);
    $fechaActual = new DateTime();

    if ($fechaActual < $fechaLlegadaEstimada) {
      return -2; // No se puede finalizar el viaje antes de la fecha de llegada estimada
    }

    $prepare = $this->bd->prepare("UPDATE viaje SET estado = 'finalizado' WHERE idViaje = :idViaje");
    $prepare->execute([
      ":idViaje" => $idViaje
    ]);
    return $prepare->rowCount();
  }

  public function cancelarViaje($idViaje) {
    $prepare = $this->bd->prepare("UPDATE viaje SET estado = 'cancelado' WHERE idViaje = :idViaje AND estado = 'programado'");
    $prepare->execute([
      ":idViaje" => $idViaje
    ]);
    return $prepare->rowCount();
  }

  public function encontrarViajePorId($idViaje) {
    $prepare = $this->bd->prepare("
      SELECT v.idViaje, v.idRuta, v.idConductor, v.fechaSalida, v.fechaLlegadaEstimada, v.precio, v.estado,
             s.nombre as sedeOrigen, s.ciudad as ciudadOrigen, s1.ciudad as ciudadDestino, s1.nombre as sedeDestino,
             b.placa as placaBus, b.tipo as tipoBus, b.idBus as idBus,
             b.capacidad as capacidad,
             COUNT(bo.idBoleto) as asientosOcupados,
             (b.capacidad - COUNT(bo.idBoleto)) as asientosDisponibles
      FROM viaje v
      INNER JOIN ruta r ON v.idRuta = r.idRuta
      INNER JOIN bus b ON v.idBus = b.idBus
      INNER JOIN sede s ON r.idSedeOrigen = s.idSede
      INNER JOIN sede s1 ON r.idSedeDestino = s1.idSede
      LEFT JOIN boleto bo ON v.idViaje = bo.idViaje AND bo.estado = 'vendido'
      WHERE v.idViaje = :idViaje
      GROUP BY v.idViaje, v.idRuta, v.idConductor, v.fechaSalida, v.fechaLlegadaEstimada, v.precio, v.estado,
               sedeOrigen, ciudadOrigen, sedeDestino, ciudadDestino, placaBus, tipoBus, idBus, capacidad");
    $prepare->execute([
      ":idViaje" => $idViaje
    ]);
    return $prepare->fetch(PDO::FETCH_ASSOC);
  }

  public function obtenerBoletosPorViaje($idViaje){
    $sql = "
      SELECT bo.idBoleto, bo.codigo, bo.idAsiento, bo.numeroAsiento, bo.precio as precioCobrado, bo.estado as estadoBoleto,
             c.nombres as nombreCliente, c.apPaterno as apellidoCliente, c.dni as documentoCliente
      FROM boleto bo
      INNER JOIN cliente c
      ON c.idcliente = bo.idCliente
      WHERE bo.idViaje = :idViaje
      AND bo.estado = 'vendido'
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idViaje' => $idViaje
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }
}