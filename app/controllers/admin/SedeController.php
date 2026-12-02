

<?php

require_once __DIR__.'/../../models/Sede.php';

class SedeController extends Controller{

public function __construct()
{
  $this->verificarRol(ROL_ADMIN_ID);
}

  public function index(){
    $model = new Sede();
    $this->vista("admin/sede/index", ["sedes" => $model->listarSedes()]);
  }

  public function crear(){
    $this->vista("admin/sede/crear");
  }

  public function editar($id){
    $model = new Sede();
    $sedeEncontrada = $model->encontrarSedePorId($id);

    if (empty($sedeEncontrada)){
      $_SESSION['mensaje'] = "No se encontró la sede";
      $this->redirigir("area=admin&c=sede&a=index");
    }
    else{
      $this->vista("admin/sede/editar", ["sedeEncontrada" => $sedeEncontrada]);
    }
  }

}