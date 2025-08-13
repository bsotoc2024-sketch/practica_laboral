<?php
/**
 * Provee una conexión global a MySQL mediante mysqli.
 *
 * Expone la variable $mysqli ya inicializada o termina la ejecución si la conexión falla.
 */
$mysqli = new mysqli("localhost", "root", "", "prueba_database");
if ($mysqli->connect_errno) {
    echo "Error al conectar a la base de datos: " . $mysqli->connect_error;
    exit;
}
?>