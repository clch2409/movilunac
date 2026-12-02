<?php

class Rol extends Model{

  public function obtenerRolPorId($idRol){
    $prepare = $this->bd->prepare("SELECT * FROM rol WHERE idRol = :id");
    $prepare->execute([
      ":id" => $idRol,
    ]);
  }

}