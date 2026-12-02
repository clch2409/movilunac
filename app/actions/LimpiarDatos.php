<?php

function limpiarDatos($dato){
  $dato = htmlspecialchars($dato);
  $dato = trim($dato);
  $dato = stripslashes($dato);

  return $dato;
}