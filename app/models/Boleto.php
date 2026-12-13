<?php

require_once __DIR__ . '/../core/Model.php'; 
class Boleto extends Model{



  public function buscarViajeCercano($idUsuario, $fechaSalida){
    $sql = "
      SELECT bo.idBoleto, bo.codigo, v.fechaSalida, v.fechaLlegadaEstimada, bo.numeroAsiento, bu.placa, bo.precio as precioCobrado, bo.estado as estadoBoleto,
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
      AND bo.estado = 'vendido'
      AND v.estado IN ('programado','en_curso')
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
      SELECT bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio AS precioCobrado, bo.estado AS estadoBoleto,
             c.nombres AS nombreCliente, c.apPaterno AS apellidoCliente, c.dni AS documentoCliente
      FROM boleto bo
      INNER JOIN cliente c ON c.idcliente = bo.idCliente
      WHERE bo.idViaje = :idViaje AND bo.estado = 'vendido'
    ";
    $stmt = $this->bd->prepare($sql);
    $stmt->execute([':idViaje' => $idViaje]);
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


  const METODOS_PAGO = ['efectivo', 'tarjeta', 'transferencia'];

  public function idVendedorPorUsuario($idUsuario){
    $st = $this->bd->prepare("SELECT idVendedor FROM vendedor WHERE idUsuario = :u");
    $st->execute([':u' => $idUsuario]);
    $r = $st->fetchColumn();
    return $r ? (int)$r : null;
  }

  /**
   * Vende un boleto y registra su pago en UNA transacción.
   * Devuelve el idBoleto, o: -1 viaje no vendible, -2 asiento inválido, -3 asiento ocupado,
   * -4 método de pago inválido, -5 cliente/vendedor inválido, 0 error.
   */
  public function vender($idViaje, $idCliente, $idVendedor, $idAsiento, $metodo, $referencia = null){
    if (!in_array($metodo, self::METODOS_PAGO, true)) return -4;
    try {
      $this->bd->beginTransaction();
      // FOR UPDATE bloquea la fila del viaje: dos vendedores no pueden vender a la vez el mismo viaje
      $st = $this->bd->prepare("SELECT idViaje, idBus, precio FROM viaje WHERE idViaje = :v AND estado = 'programado' AND fechaSalida > NOW() FOR UPDATE");
      $st->execute([':v' => $idViaje]);
      $viaje = $st->fetch(PDO::FETCH_ASSOC);
      if (!$viaje) { $this->bd->rollBack(); return -1; }

      $st = $this->bd->prepare("SELECT idAsiento, numero FROM asiento WHERE idAsiento = :a AND idBus = :b");
      $st->execute([':a' => $idAsiento, ':b' => $viaje['idBus']]);
      $asiento = $st->fetch(PDO::FETCH_ASSOC);
      if (!$asiento) { $this->bd->rollBack(); return -2; }

      $st = $this->bd->prepare("SELECT COUNT(*) FROM cliente WHERE idcliente = :c");
      $st->execute([':c' => $idCliente]);
      if (!$st->fetchColumn() || !$idVendedor) { $this->bd->rollBack(); return -5; }

      $st = $this->bd->prepare("SELECT COUNT(*) FROM boleto WHERE idViaje = :v AND idAsiento = :a");
      $st->execute([':v' => $idViaje, ':a' => $idAsiento]);
      if ($st->fetchColumn() > 0) { $this->bd->rollBack(); return -3; }

      $codigo = 'BOL-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
      $st = $this->bd->prepare("INSERT INTO boleto (codigo, idViaje, idCliente, idVendedor, idAsiento, numeroAsiento, precio, estado)
                                VALUES (:codigo, :v, :c, :ve, :a, :n, :p, 'vendido')");
      $st->execute([':codigo' => $codigo, ':v' => $idViaje, ':c' => $idCliente, ':ve' => $idVendedor,
                    ':a' => $idAsiento, ':n' => $asiento['numero'], ':p' => $viaje['precio']]);
      $idBoleto = (int)$this->bd->lastInsertId();

      $st = $this->bd->prepare("INSERT INTO pago (idBoleto, metodo, monto, referencia, estado) VALUES (:b, :m, :monto, :r, 'pagado')");
      $st->execute([':b' => $idBoleto, ':m' => $metodo, ':monto' => $viaje['precio'],
                    ':r' => ($referencia !== null && $referencia !== '') ? substr($referencia, 0, 50) : null]);

      $this->bd->commit();
      return $idBoleto;
    } catch (PDOException $e) {
      if ($this->bd->inTransaction()) $this->bd->rollBack();
      // 1062 = clave duplicada: otro vendedor tomó el asiento justo antes (UNIQUE idViaje+idAsiento)
      if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) return -3;
      return 0;
    }
  }

  private const SQL_COMPROBANTE = "
      SELECT bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio, bo.estado AS estadoBoleto, bo.fechaVenta,
             v.idViaje, v.fechaSalida, v.fechaLlegadaEstimada, v.estado AS estadoViaje,
             bu.placa, bu.tipo AS tipoBus,
             s.nombre AS sedeOrigen, s.ciudad AS ciudadOrigen, s.direccion AS dirOrigen,
             s1.nombre AS sedeDestino, s1.ciudad AS ciudadDestino,
             c.nombres AS clienteNombres, c.apPaterno AS clienteApPaterno, c.apMaterno AS clienteApMaterno, c.dni AS clienteDni, c.email AS clienteEmail,
             ve.nombres AS vendedorNombres, ve.apPaterno AS vendedorApPaterno, ve.idUsuario AS vendedorUsuario,
             p.metodo, p.monto, p.referencia, p.estado AS estadoPago, p.fechaPago
      FROM boleto bo
      INNER JOIN viaje v ON v.idViaje = bo.idViaje
      INNER JOIN ruta r ON r.idRuta = v.idRuta
      INNER JOIN sede s ON s.idSede = r.idSedeOrigen
      INNER JOIN sede s1 ON s1.idSede = r.idSedeDestino
      INNER JOIN bus bu ON bu.idBus = v.idBus
      INNER JOIN cliente c ON c.idcliente = bo.idCliente
      INNER JOIN vendedor ve ON ve.idVendedor = bo.idVendedor
      LEFT JOIN pago p ON p.idBoleto = bo.idBoleto
      WHERE bo.idBoleto = :id";

  public function comprobante($idBoleto){
    $st = $this->bd->prepare(self::SQL_COMPROBANTE);
    $st->execute([':id' => $idBoleto]);
    return $st->fetch(PDO::FETCH_ASSOC);
  }

  public function ventasDelVendedor($idUsuario, $desde = null, $hasta = null){
    $sql = "SELECT bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio, bo.estado, bo.fechaVenta,
                   c.nombres, c.apPaterno, c.dni, p.metodo,
                   s.ciudad AS ciudadOrigen, s1.ciudad AS ciudadDestino, v.fechaSalida
            FROM boleto bo
            INNER JOIN vendedor ve ON ve.idVendedor = bo.idVendedor
            INNER JOIN cliente c ON c.idcliente = bo.idCliente
            INNER JOIN viaje v ON v.idViaje = bo.idViaje
            INNER JOIN ruta r ON r.idRuta = v.idRuta
            INNER JOIN sede s ON s.idSede = r.idSedeOrigen
            INNER JOIN sede s1 ON s1.idSede = r.idSedeDestino
            LEFT JOIN pago p ON p.idBoleto = bo.idBoleto
            WHERE ve.idUsuario = :u";
    $params = [':u' => $idUsuario];
    if ($desde) { $sql .= " AND DATE(bo.fechaVenta) >= :d"; $params[':d'] = $desde; }
    if ($hasta) { $sql .= " AND DATE(bo.fechaVenta) <= :h"; $params[':h'] = $hasta; }
    $sql .= " ORDER BY bo.fechaVenta DESC LIMIT 300";
    $st = $this->bd->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  public function resumenVendedor($idUsuario){
    $st = $this->bd->prepare("SELECT
        COALESCE(SUM(DATE(bo.fechaVenta) = CURDATE() AND bo.estado='vendido'),0) AS boletosHoy,
        COALESCE(SUM(CASE WHEN DATE(bo.fechaVenta) = CURDATE() AND bo.estado='vendido' THEN bo.precio END),0) AS montoHoy,
        COALESCE(SUM(bo.estado='vendido'),0) AS boletosTotal,
        COALESCE(SUM(CASE WHEN bo.estado='vendido' THEN bo.precio END),0) AS montoTotal
      FROM boleto bo INNER JOIN vendedor ve ON ve.idVendedor = bo.idVendedor WHERE ve.idUsuario = :u");
    $st->execute([':u' => $idUsuario]);
    return $st->fetch(PDO::FETCH_ASSOC);
  }

  // ---------- Administración ----------
  public function listarTodos($f = []){
    $sql = "SELECT bo.idBoleto, bo.codigo, bo.numeroAsiento, bo.precio, bo.estado, bo.fechaVenta,
                   c.nombres, c.apPaterno, c.dni, ve.nombres AS vendedor, ve.apPaterno AS vendedorAp,
                   s.ciudad AS ciudadOrigen, s1.ciudad AS ciudadDestino, v.fechaSalida, v.estado AS estadoViaje,
                   p.metodo, p.estado AS estadoPago
            FROM boleto bo
            INNER JOIN cliente c ON c.idcliente = bo.idCliente
            INNER JOIN vendedor ve ON ve.idVendedor = bo.idVendedor
            INNER JOIN viaje v ON v.idViaje = bo.idViaje
            INNER JOIN ruta r ON r.idRuta = v.idRuta
            INNER JOIN sede s ON s.idSede = r.idSedeOrigen
            INNER JOIN sede s1 ON s1.idSede = r.idSedeDestino
            LEFT JOIN pago p ON p.idBoleto = bo.idBoleto
            WHERE 1=1";
    $params = [];
    if (!empty($f['estado']) && in_array($f['estado'], ['vendido','anulado'], true)) { $sql .= " AND bo.estado = :estado"; $params[':estado'] = $f['estado']; }
    if (!empty($f['q'])) { $sql .= " AND (bo.codigo LIKE :q OR c.dni LIKE :q2 OR c.apPaterno LIKE :q3 OR c.nombres LIKE :q4)";
      $like = '%' . $f['q'] . '%'; $params[':q'] = $like; $params[':q2'] = $like; $params[':q3'] = $like; $params[':q4'] = $like; }
    if (!empty($f['desde'])) { $sql .= " AND DATE(bo.fechaVenta) >= :desde"; $params[':desde'] = $f['desde']; }
    if (!empty($f['hasta'])) { $sql .= " AND DATE(bo.fechaVenta) <= :hasta"; $params[':hasta'] = $f['hasta']; }
    $sql .= " ORDER BY bo.fechaVenta DESC LIMIT 300";
    $st = $this->bd->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  /**
   * Anula un boleto: boleto 'anulado' + pago 'anulado' + libera el asiento (idAsiento NULL, se conserva numeroAsiento).
   * Devuelve 1 ok, -1 no existe, -2 ya anulado, -3 el viaje ya salió/terminó, 0 error.
   */
  public function anular($idBoleto){
    try {
      $this->bd->beginTransaction();
      $st = $this->bd->prepare("SELECT bo.estado, v.estado AS estadoViaje, v.fechaSalida FROM boleto bo INNER JOIN viaje v ON v.idViaje = bo.idViaje WHERE bo.idBoleto = :id FOR UPDATE");
      $st->execute([':id' => $idBoleto]);
      $b = $st->fetch(PDO::FETCH_ASSOC);
      if (!$b) { $this->bd->rollBack(); return -1; }
      if ($b['estado'] === 'anulado') { $this->bd->rollBack(); return -2; }
      if (!in_array($b['estadoViaje'], ['programado','cancelado'], true) ) { $this->bd->rollBack(); return -3; }
      if ($b['estadoViaje'] === 'programado' && strtotime($b['fechaSalida']) <= time()) { $this->bd->rollBack(); return -3; }

      $this->bd->prepare("UPDATE boleto SET estado = 'anulado', idAsiento = NULL WHERE idBoleto = :id")->execute([':id' => $idBoleto]);
      $this->bd->prepare("UPDATE pago SET estado = 'anulado' WHERE idBoleto = :id")->execute([':id' => $idBoleto]);
      $this->bd->commit();
      return 1;
    } catch (Exception $e) {
      if ($this->bd->inTransaction()) $this->bd->rollBack();
      return 0;
    }
  }
}
