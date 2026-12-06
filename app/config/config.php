<?php

define('BASE_URL', '/public');

define('DB_HOST', 'localhost'); //CONSTANTE
define('DB_NAME', 'movilunac');
define('DB_USER', 'root');
define('DB_PASS', 'root');

define('ROL_ADMIN', "admin");
define('ROL_VENDEDOR', "vendedor");
define('ROL_CLIENTE', "cliente");

define('ROL_ADMIN_ID', 1);
define('ROL_VENDEDOR_ID', 2);
define('ROL_CLIENTE_ID', 3);

define('REGEX_CONTRASENA', '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{6,}$/');
