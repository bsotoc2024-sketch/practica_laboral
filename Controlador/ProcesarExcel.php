<?php

require_once '../Modelo/ExcelModelo.php';

if (isset($_FILES['archivo_excel']) && $_FILES['archivo_excel']['error'] == 0) {
    $rutaTemporal = $_FILES['archivo_excel']['tmp_name'];
    $modelo = new ExcelModelo();
    $datos = $modelo->leerExcel($rutaTemporal);

    session_start();
    $_SESSION['datos_excel'] = $datos;
    header('Location: ../Vista/MostrarDatos.php');
    exit;
} else {
    echo "Error al subir el archivo.";
}
?>