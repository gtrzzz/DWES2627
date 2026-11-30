<?php
// TODO (UT4): Implementar cierre de sesión completo según apuntes:
// 1. session_start()
// 2. Vaciar $_SESSION = array()
// 3. session_destroy()
// 4. Eliminar cookie de sesión con setcookie(session_name(), '', time() - 1000, '/')
// 5. Redirigir a index.php

// 1) hay que arrancar la sesión para poder destruirla
session_start();

// 2) vacío todas las variables de la sesión
$_SESSION = array();

// 3) destruyo la sesión (borra el fichero sess_* del servidor)
session_destroy();

// 4) caduco la cookie de la sesión (PHPSESSID) poniéndole una fecha pasada
setcookie(session_name(), '', time() - 1000, '/');

// 5) vuelvo al login
header('Location: index.php');
exit();
