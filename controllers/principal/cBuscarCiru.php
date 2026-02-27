<?php
require_once(__DIR__ . "/../../models/conexion-latin1.php");
require('../../models/principal/mPrincipal.php');
require('../../controllers/functions.php');

$obj = new Principal();
$hoy = date("Y-m-d");

if (isset($_POST['queryString'])) {
    $queryString = trim($_POST['queryString']); // Eliminamos espacios adicionales
    $query = $obj->ultimacirub($conx, $hoy, $queryString); // Pasamos el texto de búsqueda
    if ($query) {
        foreach ($query as $datos2) {
            $pid = $datos2['pid'];
            $fechacirugia = $datos2['fechacirugia'];
            $tipodecirugia = $datos2['tipodecirugia'];
            $cirujanoprincipal = $datos2['cirujanoprincipal'];
            $estepaciente = $obj->namePaciente($conx, $pid);

            $estafecha = fechanice($fechacirugia);
            $estemedico = $obj->nameMedico($conx, $cirujanoprincipal);
            echo "<li class='prueba2'>
                <b><a href='index.php?acc=exp&pid=$pid' style='text-decoration: none; color: #2462c0;'>$estepaciente</a></b><br />
                Cirugía: <span style='color:#990000;'>$tipodecirugia</span><br />
                Dr. $estemedico
            </li>";
        }
    } else {
        echo '<li>No se encontraron resultados.</li>';
    }
}
