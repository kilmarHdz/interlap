<?php
require_once('./models/conexion-latin1.php');

require_once('./models/historia_clinica/mHistoriaClinica.php');

require_once('./models/historia_clinica/mControlesNotasMedicas.php');

$historiaClinica = new historiaClinica();

$evolucionInterconsulta = new evolucionInterconsulta();

$interconsultas = new Interconsultas();
$resexistePrimeraCiru = $historiaClinica->obtenerFilaHistoriaClinica($conx, $pid);
$respexistencia = $historiaClinica->obtenerFilasDatosPaciente($conx, $pid);

if ($respexistencia == 0) {
    echo "Lo sentimos, no existe este paciente.";
} else {
    while ($datosPaciente = $pexistencia->fetch_array()) {

        $nombre1 = mb_convert_encoding($datosPaciente['nombre1'], 'UTF-8', 'ISO-8859-1');

        $nombre2 = mb_convert_encoding($datosPaciente['nombre2'], 'UTF-8', 'ISO-8859-1');

        $apellido1 = mb_convert_encoding($datosPaciente['apellido1'], 'UTF-8', 'ISO-8859-1');

        $apellido2 = mb_convert_encoding($datosPaciente['apellido2'], 'UTF-8', 'ISO-8859-1');

        $sexo = $datosPaciente['sexo'];



        $sistemanum = trim($datosPaciente['sistemanum']);

        $estaturacm0 = trim($datosPaciente['estaturacm0']);

        $pesoactuallbs0 = trim($datosPaciente['pesoactuallbs0']);

        $estaturapies = trim($datosPaciente['estaturapies']);

        $estaturapulgadas = trim($datosPaciente['estaturapulgadas']);

        $pesoactuallbs = trim($datosPaciente['pesoactuallbs']);

        $estaturacm = trim($datosPaciente['estaturacm']);

        $pesoactualkg = trim($datosPaciente['pesoactualkg']);



        $fechanac = $datosPaciente['fechanac'];

        $consultapor = $datosPaciente['causaprimeravisita'];





        $pesoideal = $datosPaciente['pesoideal'];

        $porcentajedegrasa = $datosPaciente['porcentajedegrasa'];
    }
    $edad = calcage($fechanac);

    if ($edad == 0) {

        $mostraredad = "Menos de un año";
    } else {

        if ($edad < 0) {

            $mostraredad = "No definida";
        } else {

            $mostraredad = $edad . " Años";
        }
    }
    if ($resexistePrimeraCiru == 0) {

        $contador = 0;

        echo "Historia Clínica no se ha generado para $nombre1 $nombre2 $apellido1 $apellido2";

        /* echo <<<esteboton

                <form action='addprimera.php' method='post' name="agregar" onsubmit='return confirmar("$usuario");'>

                    <input type="hidden" name="pid" id="pid" value="$pid">

                    <input type="submit" name="enviar" value="Generar Historia Clínica" class="botonazul">

                    <br /><br />

                </form>

            esteboton; */
    } else {

        $contador = 1;

        while ($datosHxClinica = $existePrimeraCiru2->fetch_array()) {
            $idHxClinica = $datosHxClinica['id'];
            //$primeraciruid = $infoprimeraciru['id'];
            $consultaPor = $datosHxClinica['consulta_por'];
            $presenteenfermedad1a = $datosHxClinica['presenteenfermedad1a'];
            $pa1a = $datosHxClinica['pa1a'];
            $pulso1a = $datosHxClinica['pulso1a'];
            $fr1a = $datosHxClinica['fr1a'];
            $t1a = $datosHxClinica['t1a'];
            $complementofisico1a = $datosHxClinica['complementofisico1a'];
            $complementodiagnostico1a = $datosHxClinica['complementodiagnostico1a'];
            $creadoPor = $datosHxClinica['usuario'];
            $estafecha = $datosHxClinica['fecha'];
            $antecedentes = $datosHxClinica['antecedentes'];
            $plan = $datosHxClinica['plan'];
            $observaciones = $datosHxClinica['observaciones'];
            $proximacita = $datosHxClinica['proximacita'];

            $nomUsuario = $historiaClinica->obtenerNombreUsuario($conx, $usuario);
            while ($datosNombre = $nomUsuario->fetch_array()) {
                $nombre = $datosNombre['nombre'];
                $apellido = $datosNombre['apellido'];
                $mostrarNomUsuario = $nombre . " " . $apellido;
            }
            $prueba = "<b>$contador- " . "Cx: " . $consultaPor . ", " . fechaok($estafecha) . "</b><br />";
            $contador++;
        }
    }
}
