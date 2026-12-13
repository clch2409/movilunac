<?php

require_once __DIR__ . '/../core/Model.php';

// Consultas agregadas para el dashboard del administrador (solo lectura).
class Estadistica extends Model {

  public function resumen(){
    $r = $this->bd->query("SELECT
        (SELECT COUNT(*) FROM boleto WHERE estado='vendido') AS boletosVendidos,
        (SELECT COALESCE(SUM(monto),0) FROM pago WHERE estado='pagado') AS ingresos,
        (SELECT COUNT(*) FROM boleto WHERE estado='anulado') AS boletosAnulados,
        (SELECT COUNT(*) FROM viaje WHERE estado='programado' AND fechaSalida >= NOW()) AS viajesProgramados,
        (SELECT COUNT(*) FROM viaje WHERE estado='en_curso') AS viajesEnCurso,
        (SELECT COUNT(*) FROM cliente) AS clientes,
        (SELECT COUNT(*) FROM bus WHERE estado='disponible') AS busesDisponibles,
        (SELECT COALESCE(SUM(monto),0) FROM pago WHERE estado='pagado' AND DATE(fechaPago)=CURDATE()) AS ingresosHoy")->fetch(PDO::FETCH_ASSOC);
    return $r;
  }

  public function ventasPorDia($dias = 14){
    $st = $this->bd->prepare("SELECT DATE(bo.fechaVenta) AS dia, COUNT(*) AS boletos, COALESCE(SUM(bo.precio),0) AS monto
      FROM boleto bo WHERE bo.estado='vendido' AND bo.fechaVenta >= DATE_SUB(CURDATE(), INTERVAL :d DAY)
      GROUP BY DATE(bo.fechaVenta) ORDER BY dia");
    $st->bindValue(':d', (int)$dias, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  public function rutasTop($limite = 5){
    $st = $this->bd->prepare("SELECT CONCAT(s.ciudad,' → ',s1.ciudad) AS ruta, COUNT(bo.idBoleto) AS boletos
      FROM boleto bo INNER JOIN viaje v ON v.idViaje=bo.idViaje INNER JOIN ruta r ON r.idRuta=v.idRuta
      INNER JOIN sede s ON s.idSede=r.idSedeOrigen INNER JOIN sede s1 ON s1.idSede=r.idSedeDestino
      WHERE bo.estado='vendido' GROUP BY r.idRuta, s.ciudad, s1.ciudad ORDER BY boletos DESC LIMIT :l");
    $st->bindValue(':l', (int)$limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  public function ventasPorVendedor(){
    $st = $this->bd->query("SELECT CONCAT(ve.nombres,' ',ve.apPaterno) AS vendedor, COUNT(*) AS boletos, COALESCE(SUM(bo.precio),0) AS monto
      FROM boleto bo INNER JOIN vendedor ve ON ve.idVendedor=bo.idVendedor
      WHERE bo.estado='vendido' GROUP BY ve.idVendedor, ve.nombres, ve.apPaterno ORDER BY monto DESC LIMIT 8");
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  public function viajesPorEstado(){
    return $this->bd->query("SELECT estado, COUNT(*) AS total FROM viaje GROUP BY estado")->fetchAll(PDO::FETCH_ASSOC);
  }
}
