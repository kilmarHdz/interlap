<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        padding: 20px;
    }

    .tabla-datos {
        width: 100%;
        border-collapse: collapse;
        background-color: #fff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .tabla-dato {
        padding: 15px;
        border: 1px solid #ddd;
        vertical-align: top;
    }

    .titulo {
        text-align: center;
        font-size: 1.2em;
        color: #004b6b;
        margin-bottom: 10px;
    }

    .alerta {
        color: #990000;
    }

    .tabla-conteo {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-conteo td {
        padding: 8px;
        text-align: center;
        border: 1px solid #ddd;
    }

    .tabla-conteo-campo {
        font-weight: bold;
    }

    .tabla-conteo-total {
        background-color: #f0f8ff;
    }

    .tabla-conteo-paciente {
        background-color: #ffecf0;
    }

    .observaciones {
        font-size: 15px;
        margin-top: 20px;
    }
</style>
<?php
date_default_timezone_set("America/El_Salvador");

require_once(__DIR__ . "/../../models/conexion-latin1.php");
require_once(__DIR__ . "/../../controllers/functions.php");

if (array_key_exists('token', $_POST)) {

    $hoy = date("Y-m-d");

    $estado = mysqli_query($conx, "select valor from pantalla where id='1'");
    $resestado = unresmas($estado, 0);

    if ($resestado == 1) {

        $cirugiastodas = "(select id,pid,tipodecirugia,nombre_especifico,cirujanoprincipal,desde,quirofano,fechacirugia,enfermera,circulante,anestesiologo from cirugias where fechacirugia >= '$hoy') UNION (select id,pid,tipodecirugia,nombre_especifico,cirujanoprincipal,desde,quirofano,fechacirugia,enfermera,circulante,anestesiologo from programacion where fechacirugia >= '$hoy') order by fechacirugia asc,desde asc limit 10";
        $cirugiastodas2 = mysqli_query($conx, $cirugiastodas);
        $cuantascirugiastodas = mysqli_num_rows($cirugiastodas2);

        if ($cuantascirugiastodas == 0) {
            echo "<div class='alerta'>No hay cirugías programadas</div><br /><br />";
        } else {

            $columns = 2;
            echo "<div class='tabla-datos' align='left'>";
            echo "<table class='tabla-conteo' border='0' cellspacing='0' cellpadding='0'>\n";

            for ($i = 0; $tres = mysqli_fetch_assoc($cirugiastodas2); $i++) {

                if (($i % $columns) == 0) {
                    echo " <tr>\n";
                }

                // Asignación de datos
                $id = $tres['id'];
                $pid = $tres['pid'];
                $tipodecirugia = $tres['tipodecirugia'];
                $nombre_especifico = $tres['nombre_especifico'];
                $fechacirugia = $tres['fechacirugia'];
                $estemedico = $tres['cirujanoprincipal'];
                $desde = $tres['desde'];
                $quirofano = $tres['quirofano'];
                $enfermera = $tres['enfermera'];
                $circular = $tres['circulante'];
                $anestesiologo = $tres['anestesiologo'];

                if ($pid != 0) {
                    $infopaciente = mysqli_query($conx, "select nombre1,apellido1,pais from pacientes where pid='$pid'");
                    while ($info = mysqli_fetch_array($infopaciente)) {
                        $nombrepaciente = $info['nombre1'] . " " . $info['apellido1'];
                        $paispaciente = substr($info['pais'], 0, 2);
                    }
                } else {
                    $nombrepaciente = unresmas(mysqli_query($conx, "select paciente from programacion where id='$id'"), 0);
                    $paispaciente = "";
                }

                $mostrarquirofano = $quirofano ? "Quirófano: $quirofano" : "";
                $mostrarenfermera = $enfermera ? unresmas(mysqli_query($conx, "select nombre from medicos where login='$enfermera'"), 0) : "";
                $mostrarcircular = $circular ? unresmas(mysqli_query($conx, "select nombre from medicos where login='$circular'"), 0) : "";
                $mostraranestesiologo = $anestesiologo ? "Dr(a). " . unresmas(mysqli_query($conx, "select nombre from medicos where login='$anestesiologo'"), 0) : "";
                $medico = "Dr(a). " . unresmas(mysqli_query($conx, "select nombre from medicos where login='$estemedico'"), 0);
                $mostrarfecha = fechanice($fechacirugia);

                // Mostrar información
                echo "<td class='tabla-dato' width='580'>";
                echo <<<ESTOOO
                <div class="titulo"><b>$nombre_especifico</b></div>
                <div><span class="alerta"><b>Médico: </b></span> <b>$medico</b></div>
                <div><span class="alerta"><b>Anestesia: </b></span> <b>$mostraranestesiologo</b></div>
                <div><span class="alerta"><b>Instrumentista: </b></span> <b>$mostrarenfermera</b></div>
                <div><span class="alerta"><b>Circular: </b></span> <b>$mostrarcircular</b></div>
                <div><b>$mostrarquirofano</b></div>
                <div><span class="alerta">$mostrarfecha ($desde Hrs)</span></div>
                ESTOOO;
                echo "</td>\n";

                if (($i % $columns) == ($columns - 1)) {
                    echo " </tr>\n";
                }
            }

            echo "</table>";
            echo "</div>";
        }
    } else {
        echo "";
    }
} else {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
?>