<?php

function obtenerHora($minutos) {
  return intdiv($minutos, 60) . 'h ' . ($minutos % 60) . 'm';
}
