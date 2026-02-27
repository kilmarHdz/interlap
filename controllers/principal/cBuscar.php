<?php
require_once(__DIR__ . "/../../models/conexion-latin1.php");

if (isset($_POST['queryString'])) {
    $queryString = ($_POST['queryString']);
    if (strlen($queryString) > 0) {
        $query = mysqli_query($conx, "SELECT pid, nombre1, nombre2, apellido1, apellido2, 'pacientes' AS source
        FROM pacientes
        WHERE nombre1 LIKE '%$queryString%' OR nombre2 LIKE '%$queryString%' OR apellido1 LIKE '%$queryString%' OR apellido2 LIKE '%$queryString%'");

        if ($query) {
            while ($result = mysqli_fetch_array($query)) {
                $pid = $result['pid'];
                $nombre1 = $result['nombre1'];
                $nombre2 = $result['nombre2'];
                $apellido1 = $result['apellido1'];
                $apellido2 = $result['apellido2'];
                $source = $result['source'];

                if ($source == 'pacientes') {
                    $link = 'index.php?acc=exp&pid=' . $pid;
                } else {
                    $link = 'index.php?acc=vExpediente_Pte_Sin_Exp&pid=' . $pid;
                }

                echo "<li class='prueba'><a href='$link'>PID: " . $pid . " | Nombre: " . $nombre1 . " " . $nombre2 . " | Apellidos: " . $apellido1 . " " . $apellido2 . "</a></li>";
            }
        } else {
            echo "Hubo un problema con la búsqueda";
        }
    }
}
