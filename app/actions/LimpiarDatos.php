<?php

// Solo recorta espacios. El escape HTML se hace al MOSTRAR (htmlspecialchars en las vistas);
// escaparlo antes de guardar duplicaba el escape y alteraba nombres como "O'Brien" o "A&B".
function limpiarDatos($dato){
  return trim(stripslashes((string)$dato));
}
