

<?php


class SedeController extends Controller{

public function __construct()
{
  $this->verificarRol(ROL_ADMIN_ID);
}

  public function index(){
    $this->vista("admin/sede/index");
  }

}