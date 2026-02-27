<?php
// session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

require_once("./models/conexion-latin1.php");

require_once("./controllers/functions.php");

require_once("./models/principal/mPrincipal.php");
require_once("./models/publicidad/mPublicidad.php");
// require('./controllers/functions2.php');

date_default_timezone_set('America/El_Salvador');
$obj = new Principal();

$obj2 = new Publicidad($conx);

$hoy = date('Y-m-d');

$rol = $_SESSION["vsRol"];

$user = $_SESSION["vsUser"];

$medico_asoc = $_SESSION["vsIdMedico"];



//----------------------Cirugías de hoy y mañana-------------------------------
$manana2 = date('Y-m-d', strtotime('+1 day'));
//cirugias de hoy
$resultado1 = $obj->ObtenerCirugiasHoyMañana($conx, $hoy);
$datosCirugias = $resultado1['datosCirugias'];
$cantidadCirugias2 = $resultado1['cantidadCirugias'];
//cirugias de manana
$resultado3 = $obj->ObtenerCirugiasHoyMañana2($conx, $manana2);
$datosCirugias_manana = $resultado3['datosCirugias'];
$cantidadCirugias_manana = $resultado3['cantidadCirugias'];

$hoy2 = date('Y-m-d');
$manana2 = date('Y-m-d', strtotime('+1 day'));
$inicio_hoy = $hoy2 . " 00:00:00";  // Fecha de inicio de hoy
$fin_manana = $manana2 . " 23:59:59";  // Fecha de fin de mañana

$cirugiasmedicosgeneral = $obj->getCirugiasMedicos($conx, $user, $inicio_hoy, $fin_manana);
$cirugiasgeneralesadmins = $obj->getCirugiasMedicos2($conx, $inicio_hoy, $fin_manana);
//----------------------Ultimas diez cirugías----------------------------------

$resultado2 = $obj->ObtenerUltimasCirugias($conx, $hoy);

// $rescirugiasviejas = $obj->CantObtenerUltimasCirugias($conx, $hoy);



//----------------------Cumpleaños Médicos-------------------------------------

$resultado4 = $obj->ObtenerCumpleañosMedicos($conx);

// $rescumplemedicos = $obj->CantObtenerCumpleañosMedicos($conx);
$datoscumplemedicos = $resultado4['datosCumpleMedicos'];
$cantidadCumpleañeros = $resultado4['cantidadCumpleañeros'];

//----------------------Cumpleaños Pacientes------------------------------------

$resultado5 = $obj->ObtenerCumpleañosPacientes($conx);
$cantidadCumplePacientes = $resultado5['cantidadCumpleañeros'];
$datoscumplepacientes = $resultado5['datosCumplePacientes'];
// $cantidadCumpleañeros = $resultado5['cantidadCumpleañeros'];


//----------------------Citas de hoy y mañana-----------------------------------

$resultado6 = $obj->ObtenerCitasHoyMañana($conx, $hoy);
$cuantascitas = $resultado6['cantidadCitas'];
// $cuantascitas = $obj->CantObtenerCitasHoyMañana($conx, $hoy);
$datosCitas = $resultado6['datosCitas'];
$resultadoM = $obj->ObtenerCitasmanana($conx, $hoy);
$cuantasCitasM = $resultadoM['cantidadCitas'];
$datosCitasM = $resultadoM['datosCitasM'];

//-------------------Últimos 5 pacientes ingresados-----------------------------

$resultado7 = $obj->ObtenerUltimosPacientes($conx, $user);
$resultcinco = $resultado7['cantidad'];
$result = $resultado7['pacientes'];

$resultado8 = $obj->ObtenerUsuarioMedicos($conx);


// ultimos 5 pacietes roles gerenciales
$pacientes_gerenciales = $obj->ObtenerUltimosPacientes2($conx);
$cantidad_ingresos = $pacientes_gerenciales['cantidad'];
$pacientes_ingresos = $pacientes_gerenciales['pacientes'];



//consultas para la vista de medicos rol 5 y 6
//procedimientos de hoy y de manana

$hoy = date('Y-m-d');
$manana = date('Y-m-d', strtotime('+1 day'));
$cirugiasHoy = $obj->getCirugiasHoy($conx, $hoy, $user);
$conteocirugiashoy = count($cirugiasHoy);
$cirugiasManana = $obj->getCirugiasManana($conx, $manana, $user);
$conteocirugiasmanana = count($cirugiasManana);
//termina procedimientos de hoy y manana

//consultas de hoy y manana
$consultashoy = $obj->getConsultasHoy($conx, $hoy, $user);
$consultasManana = $obj->getConsultasManana($conx, $manana, $user);
$consultasgenerales = $obj->getConsultasGeneral($conx, $hoy, $manana, $user);
$consultasgeneralesadmins = $obj->getConsultasGeneral2($conx, $hoy, $manana);
//termina de hoy y manana

//termina rol medico
if ($rol === 1 || $rol === 2 || $rol == 9 || $rol === 10 || $rol === 12 || $rol === 15) { //Roles Gerencial y Administrador.
    //habitaciones general
    $habitacionesGenerales = $obj->ObtenerAllHabitaciones($conx);
    //cirugias de hoy general
    $cirugiasGenerales = $obj->getCirugiasHoyGeneral($conx, $hoy);
    //cirugias de manana general
    $cirugiasGeneralesManana = $obj->getCirugiasMananaGeneral($conx, $manana);
    //consultas de hoy general
    $consultasHoyGeneralesEnf = $obj->getConsultasHoyGeneral($conx, $hoy);
    //consultas de manana general
    $consultaMananaGeneralesEnf = $obj->getConsultasMananaGeneral($conx, $manana);
    require("./views/principal/vPrincipal.php");
} else if ($rol === 3 || $rol === 4 || $rol == 14) { //Rol Enfermeria.
    //habitaciones general
    $habitacionesGenerales = $obj->ObtenerAllHabitaciones($conx);
    //cirugias de hoy general
    $cirugiasGenerales = $obj->getCirugiasHoyGeneral($conx, $hoy);
    //cirugias de manana general
    $cirugiasGeneralesManana = $obj->getCirugiasMananaGeneral($conx, $manana);
    //consultas de hoy general
    $consultasHoyGeneralesEnf = $obj->getConsultasHoyGeneral($conx, $hoy);
    //consultas de manana general
    $consultaMananaGeneralesEnf = $obj->getConsultasMananaGeneral($conx, $manana);
    require("./views/principal/vPrincipal2.php");
} else if ($rol === 5 || $rol === 6) { //Rol Médico.

    require("./views/principal/vPrincipal3.php");
} else if (($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")) || ($rol == 16)) {
    //habitaciones general
    $habitacionesGenerales = $obj->ObtenerAllHabitaciones($conx);
    //cirugias de hoy general
    $cirugiasGenerales = $obj->getCirugiasHoyGeneral($conx, $hoy);
    //cirugias de manana general
    $cirugiasGeneralesManana = $obj->getCirugiasMananaGeneral($conx, $manana);
    //consultas de hoy general
    $consultasHoyGeneralesEnf = $obj->getConsultasHoyGeneral($conx, $hoy);
    //consultas de manana general
    $consultaMananaGeneralesEnf = $obj->getConsultasMananaGeneral($conx, $manana);
    
    require("./views/principal/vPrincipal5.php");
} else if ($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")) {
    $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
    while ($data = $resultado9->fetch_array()) {
        $user = $data['login'];
    }

    require("./views/principal/vPrincipal4.php");
}
?>