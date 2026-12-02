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

}