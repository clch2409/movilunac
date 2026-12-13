<?php

require_once __DIR__ . '/../core/Model.php';

class Conductor extends Model {

  public function listarConductores() {
    $sql = "SELECT * FROM conductor";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function encontrarConductorPorId($id) {
    $sql = "SELECT * FROM conductor WHERE idConductor = :id";
    $stmt = $this->bd->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function listarConductoresDisponibles($fechaSalida, $fechaLlegadaEstimada) {
    $sql = "SELECT * FROM conductor c
            WHERE NOT EXISTS (
                SELECT 1
                FROM viaje v
                WHERE v.idConductor = c.idConductor
                  AND v.estado IN ('programado', 'en_curso')
                  AND (
                    (v.fechaSalida <= :fechaLlegadaEstimada AND v.fechaLlegadaEstimada >= :fechaSalida)
                  )
            )";
    $stmt = $this->bd->prepare($sql);
    $stmt->bindParam(':fechaSalida', $fechaSalida);
    $stmt->bindParam(':fechaLlegadaEstimada', $fechaLlegadaEstimada);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function listarConductoresActivos() {
    $sql = "SELECT * FROM conductor WHERE estado = 'disponible'";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // true si el conductor existe, no está inactivo, su licencia sigue vigente al llegar
  // y no tiene otro viaje programado/en curso que se cruce con el rango indicado.
  public function estaDisponible($idConductor, $fechaSalida, $fechaLlegadaEstimada, $idViaje = null) {
    $sql = "SELECT COUNT(*) FROM conductor c
            WHERE c.idConductor = :idConductor
              AND c.estado <> 'inactivo'
              AND c.fechaVencimientoLicencia >= DATE(:llegadaLic)
              AND NOT EXISTS (
                SELECT 1 FROM viaje v
                WHERE v.idConductor = c.idConductor
                  AND v.estado IN ('programado', 'en_curso')
                  AND v.fechaSalida <= :llegada AND v.fechaLlegadaEstimada >= :salida
                  AND (:idViaje IS NULL OR v.idViaje <> :idViaje2)
              )";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([
      ':idConductor' => $idConductor,
      ':llegadaLic' => $fechaLlegadaEstimada,
      ':llegada' => $fechaLlegadaEstimada,
      ':salida' => $fechaSalida,
      ':idViaje' => $idViaje,
      ':idViaje2' => $idViaje,
    ]);
    return (int)$stmt->fetchColumn() > 0;
  }
}
