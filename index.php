<?php
$tiempodevida = 76400;
ini_set('session.gc_maxlifetime', 86400);
session_set_cookie_params($tiempodevida);

session_start();
$_SESSION['start_time'] = time();
if(isset($_GET['acc'])) {

    $action = $_GET['acc'];

}else {

    $action ='vlogin';

}
require_once('controllers/functions2.php');
?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>INTERLAP</title>

    <link rel="icon" href="assets/images/logoms.png" type="image/x-icon">

    <!--------------------------------------------- CSS ---------------------------------------------------------------->

    <!--<link rel="stylesheet" type="text/css" href="assets/css/style2.css" />-->

    <!--<link type="text/css" rel="stylesheet" media="all" href="assets/css/chat.css" />

    <link type="text/css" rel="stylesheet" media="all" href="assets/css/screen.css" />-->

    <link rel="stylesheet" type="text/css" href="assets/css/menu.css" />

    <!------------------------------------------ 29-06-23 ---------------------------------------------->

    <!--<link rel="stylesheet" type="text/css" href="assets/css/estilos-sistema1.css" />-->

    <link rel="stylesheet" href="assets/css/pacientes/apprise.css" type="text/css" />

    <!------------------------------------------ 11-08-23 ---------------------------------------------->

    <link rel="stylesheet" type="text/css" href="assets/css/medicos/buscar_tabla.css" />

    <!------------------------------------------ 14-08-23 ---------------------------------------------->

    <link rel="stylesheet" type="text/css" href="assets/css/cirugias/tabla_cirugias.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/cirugias/detalles_cirugia.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/cirugias/timePicker.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/medicos/estilos_ver.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/autocompletar/hallazgos.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/autocompletar/tecnicas.css" />

    <!------------------------------------------ Expediente ---------------------------------------------->

    <link rel="stylesheet" type="text/css" href="assets/css/estilosL.css" />

    <link href="assets/SpryAssets/SpryTabbedPanels.css rel="stylesheet" type="text/css" />

    <link rel="stylesheet" type="text/css" href="assets/css/pacientes/ingreso_egreso/autocompletar.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/historia_clinica/formsHxClinica.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/historia_clinica/vistaHxClinica.css" />

    <!------------------------------------------------------------------------------------------------------------------>

    <link rel="stylesheet" type="text/css" href="assets/css/cargosno/cargosno.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/cirugias_exp/evaluacion.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/cotizar_procedimiento/cotizaciones.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/cotizar_procedimiento/paquetes.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/cargos/styles_cargos.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/necesidades/necesidades.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/aseguradoras/aseguradoras.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/pantallas_quirofanos/quirofano1.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/peso_altura/peso_altura.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/reportes_operatorios/resportes.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/examenes/examenes.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/indicaciones//indicaciones.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/examenes/multi-select-tag.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/citas/citas.css" />

    <link rel="stylesheet" type="text/css" href="assets/css/gabinete/gabinete.css" />

    <!---------------------------------------------- JS ---------------------------------------------------------------->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script type="text/javascript" src="assets/js/mantener_sesion.js"></script>

    <script type="text/javascript" src="assets/js/ddaccordion.js"></script>

    <script type="text/javascript" src="assets/js/jconfirmaction.jquery.js"></script>

    <!------------------------------------------ Expediente ---------------------------------------------->

    <script src="assets/js/SpryTabbedPanels.js"></script>

    <!------------------------------------------ 29-06-23 ---------------------------------------------->

    <script type="text/javascript" src="assets/js/pacientes/scw.js"></script>

    <!------------------------------------------ 18-07-23 ---------------------------------------------->

    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">

    <!------------------------------------------------------------------------------------------------------------------>

    <!------------------------------------------ 11-08-23 ---------------------------------------------->

    <script type="text/javascript" src="assets/js/medicos/buscar_tabla.js"></script>

    <!------------------------------------------------------------------------------------------------------------------>

    <script type="text/javascript" src="assets/js/historia_clinica/validarPresion.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/autoload_cirugias.js"></script>

    <script type="text/javascript" src="assets/js/recordatorios/recordatorios.js"></script>

    <script type="text/javascript" src="assets/js/ingreso_egreso/medicoEncargado.js"></script>

    

    

    <script type="text/javascript">

        ddaccordion.init({

            headerclass: "submenuheader", 

            contentclass: "submenu", 

            revealtype: "click", 

            mouseoverdelay: 200, 

            collapseprev: true, 

            defaultexpanded: [], 

            onemustopen: false, 

            animatedefault: false, 

            persiststate: true, 

            toggleclass: ["", ""],

            togglehtml: ["suffix", "", ""], 

            animatespeed: "fast", 

            oninit:function(headers, expandedindices){

            },

            onopenclose:function(header, index, state, isuseractivated){ 

            }

        })





        $(document).ready(function() {

            $('.ask').jConfirmAction();

        });

    </script>

</head>

<body>

    <?php

if ($action === 'vlogin') {

    require("views/vLogin.php");

}else if($action === 'auten_log'){

    // Validar user del login.

    require("controllers/cLogin.php");

}else if($action === 'SearchExp'){
    validar_session();
    $ac_mod_pac = 2;

    require("controllers/pacientes/cMod.php");

}else if($action === 'SearchPacExp'){
    validar_session();
    $ac_bus_pac = 2;

    require("controllers/pacientes/cBuscar.php");

}else if($action === 'vVerCirugias1'){
    validar_session();
    $ac_cirugias = 6;

    $id = $_GET['id'];

    require("controllers/cirugias/cCirugias.php");

}else if($action === 'vVerCirugias2'){
    validar_session();
    $ac_cirugias = 7;

    $id = $_GET['id'];

    require("controllers/cirugias/cCirugias.php");

}else if($action === 'vDetalles_Medicos'){
    validar_session();
    $ac_medicos = 2;

    $id = $_GET['id'];

    require("controllers/medicos/cMedicos.php");

}else if($action === 'vDetalles_Tecnicos'){
    validar_session();
    $ac_tecnicos = 2;

    $id = $_GET['id'];

    require("controllers/tecnicos/cTecnicos.php");

}else if($action === 'vDetalles_Hallazgos'){
    validar_session();
    $ac_autocompletar = 4;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vDetalles_Tecnicas'){
    validar_session();
    $ac_autocompletar = 10;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vDetalles_Recetas'){
    validar_session();
    $ac_autocompletar = 31;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vVerConsentimiento'){
    validar_session();
    $ac_autocompletar = 23;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vDetalles_Consentimiento'){
    validar_session();
    $ac_autocompletar = 24;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vVerHallazgo'){
    validar_session();
    $ac_autocompletar = 34;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vVerTecnica'){
    validar_session();
    $ac_autocompletar = 35;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vVerReceta'){
    validar_session();
    $ac_autocompletar = 36;

    $id = $_GET['id'];

    require("controllers/autocompletar/cAutocompletar.php");

}else if($action === 'vFormCirugiasRegistradas'){
    validar_session();
    $ac_consultar_cir = 2;

    require("controllers/consultar_cirugias/cConsultar.php");

}else if($action === 'vVerEvaluacion'){
    validar_session();
    $ac_eva_cirugias = 2;

    $id = $_GET['id'];

    require("controllers/evaluacion_cirugias/cEvaluacion.php");

}else if($action === 'vAsignarExpediente'){
    validar_session();
    $ac_cirugias = 12;

    $id = $_GET['id'];

    require("controllers/cirugias/cCirugias.php");

}else if($action === 'vImprimir_Azul1'){
    validar_session();
    $ac_cargosno = 8;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vImprimir_Roja1'){
    validar_session();
    $ac_cargosno = 9;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vImprimir_Verde1'){
    validar_session();
    $ac_cargosno = 19;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vCambiar_Estado_Cuenta_Sin_Exp'){
    validar_session();
    $ac_cargosno = 10;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vFormAddDescuentosCargosNo'){
    validar_session();
    $ac_cargosno = 12;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vDevolucionesCuentaCargosNo'){
    validar_session();
    $ac_cargosno = 14;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vRegistrarAbonoCargosNo'){
    validar_session();
    $ac_cargosno = 15;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vVerAbonosCargosNo'){
    validar_session();
    $ac_cargosno = 17;

    $id = $_GET['id'];

    require("controllers/cargosno/cCargosNo.php");

}else if($action === 'vFormSentEvaluacion'){
    validar_session();
    $ac_cirugias_exp = 12;

    $id = $_GET['id'];

    require("controllers/cirugias_exp/cCirugiasExp.php");

}else if($action === 'vFormAddPrecioTiempo'){
    validar_session();
    $ac_precios_proce = 2;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioDias'){
    validar_session();
    $ac_precios_proce = 4;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioCoagulacion'){
    validar_session();
    $ac_precios_proce = 6;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioOtroEquipo'){
    validar_session();
    $ac_precios_proce = 8;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioAnestesia'){
    validar_session();
    $ac_precios_proce = 10;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioTipoCirugia'){
    validar_session();
    $ac_precios_proce = 12;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioEdadPaciente'){
    validar_session();
    $ac_precios_proce = 14;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioEnfermedades'){
    validar_session();
    $ac_precios_proce = 16;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormAddPrecioAreaUtilizar'){
    validar_session();
    $ac_precios_proce = 18;

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioTiempo'){
    validar_session();
    $ac_precios_proce = 29;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioDias'){
    validar_session();
    $ac_precios_proce = 31;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioCoagulacion'){
    validar_session();
    $ac_precios_proce = 33;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioOtroEquipo'){
    validar_session();
    $ac_precios_proce = 35;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioAnestesia'){
    validar_session();
    $ac_precios_proce = 37;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioTipoCirugia'){
    validar_session();
    $ac_precios_proce = 39;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioEdadPaciente'){
    validar_session();
    $ac_precios_proce = 41;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioEnfermedadesPadece'){
    validar_session();
    $ac_precios_proce = 43;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vFormModPrecioAreaUtilizar'){
    validar_session();
    $ac_precios_proce = 45;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPrecios.php");

}else if($action === 'vListadoCotizaciones'){
    validar_session();
    $ac_pedir_cotizacion = 11;

    require("controllers/cMenu.php");
    require("controllers/cotizar_procedimiento/cCotizacion.php");

}else if($action === 'vFormModMonto'){

    $ac_pedir_cotizacion = 15;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cCotizacion.php");

}else if($action === 'vVerPaquetes'){
    validar_session();
    $ac_paquetes = 2;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPaquetes.php");

}else if($action === 'vPaquetePDF'){
    validar_session();
    $ac_paquetes = 6;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPaquetes.php");

}else if($action === 'vPaquetePDF_Enfermeria'){
    validar_session();
    $ac_paquetes = 7;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPaquetes.php");

}else if($action === 'vPaquetePDF2'){
    validar_session();
    $ac_paquetes = 10;

    $id = $_GET['id'];

    require("controllers/cotizar_procedimiento/cPaquetes.php");

}else if($action === 'vRecordatorioCirugiaStaff'){
    validar_session();
    $ac_recordatorio = 1;

    $event_id = $_GET['event_id'];

    require("controllers/recordatorios/cRecordatorios.php");

}else if($action === 'vRecordatorioCumpleStaff'){
    validar_session();
    $ac_recordatorio = 2;

    require("controllers/recordatorios/cRecordatorios.php");

}else if($action === 'vRecordatorioCumplePacientes'){
    validar_session();
    $ac_recordatorio = 3;

    require("controllers/recordatorios/cRecordatorios.php");

}else if($action === 'vCambiar_Estado_Cuenta_Exp'){
    validar_session();
    $ac_cargos = 8;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vImprimir_Azul2'){
    validar_session();
    $ac_cargos = 10;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vImprimir_Roja2'){
    validar_session();
    $ac_cargos = 11;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vImprimir_Verde2'){
    validar_session();
    $ac_cargos = 25;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vFormAddDescuentosCargos'){
    validar_session();
    $ac_cargos = 12;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vDevolucionesCuentaCargos'){
    validar_session();
    $ac_cargos = 14;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vRegistrarAbonoCargos'){
    validar_session();
    $ac_cargos = 15;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vVerAbonosCargos'){
    validar_session();
    $ac_cargos = 17;

    $id = $_GET['id'];

    require("controllers/cargos/cCargos.php");

}else if($action === 'vImprimirReceta'){
    validar_session();
    $ac_recetas = 7;

    $id = $_GET['id'];

    require("controllers/recetas/cRecetas.php");

}else if($action === 'vVerAseguradora'){
    validar_session();
    $ac_aseguradoras = 7;

    $id = $_GET['id'];

    require("controllers/aseguradoras/cAseguradoras.php");

}else if($action === 'vVerProyector'){
    validar_session();
    $ac_quirofano1 = 2;

    require("controllers/quirofano1/cQuirofano.php");

}else if($action === 'vImportarDatos'){
    validar_session();
    $ac_quirofano1 = 3;

    require("controllers/quirofano1/cQuirofano.php");

}else if($action === 'vFormModScreenData'){
    validar_session();
    $ac_quirofano1 = 5;

    $id = $_GET['id'];

    require("controllers/quirofano1/cQuirofano.php");

}else if($action === 'vVerProyector2'){
    validar_session();
    $ac_quirofano2 = 2;

    require("controllers/quirofano2/cQuirofano.php");

}else if($action === 'vImportarDatos2'){
    validar_session();
    $ac_quirofano2 = 3;

    require("controllers/quirofano2/cQuirofano.php");

}else if($action === 'vFormModScreenData2'){
    validar_session();
    $ac_quirofano2 = 5;

    $id = $_GET['id'];

    require("controllers/quirofano2/cQuirofano.php");

}else if($action === 'vVerProyector3'){
    validar_session();
    $ac_procedimientos = 2;

    require("controllers/procedimientos/cProcedimientos.php");

}else if($action === 'vImportarDatos3'){
    validar_session();
    $ac_procedimientos = 3;

    require("controllers/procedimientos/cProcedimientos.php");

}else if($action === 'vFormModScreenData3'){
    validar_session();
    $ac_procedimientos = 5;

    $id = $_GET['id'];

    require("controllers/procedimientos/cProcedimientos.php");

}else if($action === 'vVerProyector4'){
    validar_session();
    $ac_recepcion = 2;

    require("controllers/recepcion/cRecepcion.php");

}else if($action === 'vFormAddDocumento'){
    validar_session();
    $ac_documentos = 3;

    $pid = $_GET['pid'];

    require("controllers/documentos/cDocumentos.php");

}else if($action === 'vFormAddFotos'){
    validar_session();
    $ac_fotos = 2;

    $pid = $_GET['pid'];

    require("controllers/fotos/cFotos.php");

}else if($action === 'vFormAddNota'){
    validar_session();
    $ac_notas = 8;

    $id = $_GET['id'];

    require("controllers/notas_enfermeria/cNotas.php");

}else if($action === 'vFormModNota'){
    validar_session();
    $ac_notas = 10;

    $id = $_GET['id'];

    $proced = $_GET['proced'];

    require("controllers/notas_enfermeria/cNotas.php");

}else if($action === 'vFormAddPesoAltura'){
    validar_session();
    $ac_reg_peso = 2;

    $pid = $_GET['pid'];

    $proced = $_GET['proced'];

    require("controllers/peso_altura/cPeso_altura.php");

}else if($action === 'vImprimirReporteO'){
    validar_session();
    $ac_reporte_op = 4;

    $id = $_GET['id'];

    require("controllers/reportes_operatorios/cReportesO.php");

}else if($action === 'vFormAddExamenes'){
    validar_session();
    $ac_examenes = 3;

    $pid = $_GET['pid'];

    require("controllers/examenes/cExamenes.php");

}else if($action === 'vVerGrupoIndicaciones'){
    validar_session();
    $ac_indicacionesAuto = 12;

    $id = $_GET['id'];

    require("controllers/indicaciones_auto/cIndicacionesAuto.php");

}else if($action === 'vFormModEspecialidadGrupo'){
    validar_session();
    $ac_indicacionesAuto = 13;

    $id = $_GET['id'];

    require("controllers/indicaciones_auto/cIndicacionesAuto.php");

}else if($action === 'vVerIndicacionesConjuntas'){
    validar_session();
    $ac_indicaciones = 11;

    $proced = $_GET['proced'];

    require("controllers/indicaciones/cIndicaciones.php");

}else if($action === 'vImprimirOrden'){
    validar_session();
    $ac_examenes = 4;

    $ordenid = $_GET['ordenid'];

    require("controllers/examenes/cExamenes.php");

}else if($action === 'vSelect_exams'){
    validar_session();
    $ac_examenes = 7;

    $ordenid = $_GET['ordenid'];

    $pid = $_GET['pid'];

    require("controllers/examenes/cExamenes.php");

}else if($action === 'vImprimirOrdenGabinete'){
    validar_session();
    $ac_exams_gabinete = 4;

    $ordenid = $_GET['ordenid'];

    require("controllers/gabinete/cGabinete.php");

}else if($action === 'vFormAddFotosEstGabinete'){
    validar_session();
    $ac_exams_gabinete = 6;

    $ordenid = $_GET['ordenid'];

    require("controllers/gabinete/cGabinete.php");

}else if($action === 'vFormAddHonorarioCita'){
    validar_session();
    $ac_citas = 10;

    $cita = $_GET['cita'];

    require("controllers/citas/cCitas.php");

}else if($action === 'vFormAddFotosEstGabinete2'){
    validar_session();
    $ac_exams_gabinete = 14;

    $ordenid = $_GET['ordenid'];

    require("controllers/gabinete/cGabinete.php");

}else if ($action === 'vDetalleCitas') {
    $pid = $_GET['pid'];
    validar_session();
    $ac_citas = 12;
    require("controllers/citas/cCitas.php");
} else if ($action === 'vVerdetallesenf') {
    $acExp = 3;
    $proced = $_GET['proced'];
    $pid = $_GET['pid'];
    $id = $_GET['id'];
    require('controllers/pacientes/cExpediente.php');
} else if ($action === 'vVerdetallesIndicaciones') {
    $acExp = 4;
    $proced = $_GET['proced'];
    $pid = $_GET['pid'];
    require('controllers/pacientes/cExpediente.php');
}else if ($action === 'vDetallesFacturasMedicos') {
    validar_session();
    $action_facturacion_medicos = 20;
    $idfactura = $_GET['idfactura'];
    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
} else if ($action == 'vDetallesEmisor') {
    validar_session();
    $action_facturacion_medicos = 26;
    $id = $_GET['id'];
    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
} else if ($action === 'vDetallesClientesPrivados') {      //detalles clientes privados de facturacion medicos
    validar_session();
    $action_facturacion_medicos = 27;
    $id = $_GET['id'];
    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
}else if ($action === 'vModificarAccesoFacturacion') {
    validar_session();
    $action_facturacion_medicos = 39;
    $id = $_GET['id'];
    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
}else {

    require("controllers/cMenu.php");



    switch ($action) {

        case 'inicio':
            validar_session();
            require("controllers/principal/cPrincipal.php");
            break;

        case 'cerrar_sesion':

            require("logout.php");

            break;

        case 'list_pacientes':
            validar_session();
            require("controllers/pacientes/cListado.php");

            break;

        case 'list_pacientes2':
            validar_session();
            require("controllers/pacientes/cListado2.php");

            break;

        //-----------------------Perfil de Usuario---------------------------

        case 'perfil_usuario':
            validar_session();
            $ac_perfilusuario = 1;

            require("controllers/perfilusuario/cPerfil.php");

            break;

        case 'vFormModPerfil':
            validar_session();
            $ac_perfilusuario = 2;

            $id = $_GET['id'];

            require("controllers/perfilusuario/cPerfil.php");

            break;

        case 'update_perfil_usuario':
            validar_session();
            $ac_perfilusuario = 3;

            require("controllers/perfilusuario/cPerfil.php");

            break;

        //-------------------------------------------------------------------

        //---------------------------28-06-23--------------------------------

        //-----------------------Agregar Pacientes.--------------------------

        case 'vAdd':
            validar_session();
            $ac_add_pac = 1;

            require("controllers/pacientes/cAdd.php");

            break;

        case 'insert_pac':
            validar_session();
            $ac_add_pac = 2;

            require("controllers/pacientes/cAdd.php");

            break;

        //-------------------------------------------------------------------

        //----------------------Modificar Pacientes.-------------------------

        case 'vBuscarMod':
            validar_session();
            $ac_mod_pac = 1;

            require("controllers/pacientes/cMod.php");

            break;

        case 'go_to_mod':
            validar_session();
            $ac_mod_pac = 3;

            require("controllers/pacientes/cMod.php");

            break;

        case 'update_pac':
            validar_session();
            $ac_mod_pac = 4;

            require("controllers/pacientes/cMod.php");

            break;

        //-------------------------------------------------------------------

        //----------------------Buscar Pacientes.-------------------------

        case 'vBuscarPacXp':
            validar_session();
            $ac_bus_pac = 1;

            require("controllers/pacientes/cBuscar.php");

            break;

        //-------------------------------------------------------------------

        //----------------------Cirugias.-------------------------

        case 'vCirugias':
            validar_session();
            $ac_cirugias = 1;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'vAddCirugiaSinExp':
            validar_session();
            $ac_cirugias = 2;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'insertCir_sinExp':
            validar_session();
            $ac_cirugias = 3;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'vAddCirugiaExp':
            validar_session();
            $ac_cirugias = 4;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'DeleteCirExp':
            validar_session();
            $ac_cirugias = 8;

            $id = $_GET['id'];

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'DeleteCirSinExp':
            validar_session();

            $ac_cirugias = 9;

            $id = $_GET['id'];

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'vModProgramacion':
            validar_session();

            $ac_cirugias = 10;

            $id = $_GET['id'];

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'asignar_paciente_exp':
            validar_session();

            $ac_cirugias = 13;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'update_cirugia_sin_exp':
            validar_session();

            $ac_cirugias = 11;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'delete_detalles_cirugia':
            validar_session();

            $ac_cirugias = 14;

            $id = $_GET['id'];

            $idcir = $_GET['idcir'];

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'vFormAddDetalles':
            validar_session();

            $ac_cirugias = 15;

            $idcir = $_GET['idcir'];

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'insert_detalles_cirugia':
            validar_session();

            $ac_cirugias = 16;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'vFormModDetalles':
            validar_session();

            $ac_cirugias = 17;

            $idcir = $_GET['idcir'];

            $id_det_cotizacion = $_GET['id'];

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'insertCir_sinExp2':
            validar_session();

            $ac_cirugias = 18;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'update_detalles_sin_exp':
            validar_session();

            $ac_cirugias = 19;

            require("controllers/cirugias/cCirugias.php");

            break;

        case 'update_cirugia_sin_exp_EnfMed':
            validar_session();

            $ac_cirugias = 20;

            require("controllers/cirugias/cCirugias.php");

            break;

        //-------------------------------------------------------------------

        //-----------------------Cirugías con Cx-----------------------------

        case 'vAddCirugiaConExp':
            validar_session();

            $ac_cirugias_exp = 1;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'insert_cirugia_con_exp':
            validar_session();

            $ac_cirugias_exp = 2;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'insert_cirugia_conexp_enfmed':
            validar_session();

            $ac_cirugias_exp = 3;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'vModCirugiaConExp':
            validar_session();

            $ac_cirugias_exp = 4;

            $id = $_GET['id'];

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'update_cirugia_con_exp':
            validar_session();

            $ac_cirugias_exp = 5;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'update_cirugia_con_exp_enf':
            validar_session();

            $ac_cirugias_exp = 6;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'delete_detalles_cirugia_exp':
            validar_session();

            $ac_cirugias_exp = 7;

            $id = $_GET['id'];

            $idcir = $_GET['idcir'];

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'vFormAddDetallesExp':
            validar_session();

            $ac_cirugias_exp = 8;

            $idcir = $_GET['idcir'];

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'insert_detalles_cirugia_exp':
            validar_session();

            $ac_cirugias_exp = 9;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'vFormModDetallesExp':
            validar_session();

            $ac_cirugias_exp = 10;

            $idcir = $_GET['idcir'];

            $id_det_cotizacion = $_GET['id'];

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        case 'update_detalles_con_exp':
            validar_session();

            $ac_cirugias_exp = 11;

            require("controllers/cirugias_exp/cCirugiasExp.php");

            break;

        //-------------------------------------------------------------------

        //---------------------------Médicos---------------------------------

        case 'vMedicos':
            validar_session();

            $ac_medicos = 1;

            require("controllers/medicos/cMedicos.php");

            break;

        case 'vFormAddMedico':
            validar_session();

            $ac_medicos = 3;

            require("controllers/medicos/cMedicos.php");

            break;

        case 'insert_med':
            validar_session();

            $ac_medicos = 4;

            require("controllers/medicos/cMedicos.php");

            break;

        case 'vFormModMedico':
            validar_session();

            $ac_medicos = 5;

            $id = $_GET['id'];

            require("controllers/medicos/cMedicos.php");

            break;

        case 'update_med':
            validar_session();

            $ac_medicos = 6;

            require("controllers/medicos/cMedicos.php");

            break;

        case 'DeleteMedico':
            validar_session();

            $ac_medicos = 7;

            $login = $_GET['login'];

            require("controllers/medicos/cMedicos.php");

            break;

        case 'DeleteEspecialidad':
            validar_session();

            $ac_medicos = 8;

            $id_esp = $_GET['id_esp'];

            $id_med = $_GET['id_med'];

            require("controllers/medicos/cMedicos.php");

            break;

        case 'update_med2':
            validar_session();

            $ac_medicos = 9;

            require("controllers/medicos/cMedicos.php");

            break;

        //-------------------------------------------------------------------

        //-------------------Técnicos Institucionales------------------------

        case 'vTecnicosIns':
            validar_session();

            $ac_tecnicos = 1;

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'vFormAddTecnico':
            validar_session();

            $ac_tecnicos = 3;

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'insert_tecnico':
            validar_session();

            $ac_tecnicos = 4;

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'vFormModTecnico':
            validar_session();

            $ac_tecnicos = 5;

            $id = $_GET['id'];

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'update_tecnico':
            validar_session();

            $ac_tecnicos = 6;

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'DeleteTecnico':
            validar_session();

            $ac_tecnicos = 7;

            $login = $_GET['login'];

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'vTecnicosInsInactivos':
            validar_session();

            $ac_tecnicos = 8;

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'tecnico_activo':
            validar_session();

            $ac_tecnicos = 9;

            $id = $_GET['id'];

            require("controllers/tecnicos/cTecnicos.php");

            break;

        case 'tecnico_inactivo':
            validar_session();

            $ac_tecnicos = 10;

            $id = $_GET['id'];

            require("controllers/tecnicos/cTecnicos.php");

            break;

        //-------------------------------------------------------------------

        //-------------------------Autocompletar-----------------------------

        case 'vHallazgos':
            validar_session();

            $ac_autocompletar = 1;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormAddHallazgo':
            validar_session();

            $ac_autocompletar = 2;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'insert_hallazgo':
            validar_session();

            $ac_autocompletar = 3;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_cat_hallazgo':
            validar_session();

            $ac_autocompletar = 5;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormModHallazgo':
            validar_session();

            $ac_autocompletar = 6;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_hallazgo':
            validar_session();

            $ac_autocompletar = 7;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'delete_hallazgo':
            validar_session();

            $ac_autocompletar = 8;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        //-------------------------------------------------------------------

        case 'vTecnicas':
            validar_session();

            $ac_autocompletar = 9;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_cat_tecnica':
            validar_session();

            $ac_autocompletar = 11;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormAddTecnicas':
            validar_session();

            $ac_autocompletar = 12;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'insert_tecnica':
            validar_session();

            $ac_autocompletar = 13;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormModTecnica':
            validar_session();

            $ac_autocompletar = 14;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_tecnica':
            validar_session();

            $ac_autocompletar = 15;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'delete_tecnica':
            validar_session();

            $ac_autocompletar = 16;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        //-------------------------------------------------------------------

        case 'vConsentimiento':
            validar_session();

            $ac_autocompletar = 17;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormAddConsentimiento':
            validar_session();

            $ac_autocompletar = 18;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'insert_consentimiento':
            validar_session();

            $ac_autocompletar = 19;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormModConsentimiento':
            validar_session();

            $ac_autocompletar = 20;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_consentimiento':
            validar_session();

            $ac_autocompletar = 21;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'delete_consentimiento':
            validar_session();

            $ac_autocompletar = 22;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_cat_consentimiento':
            validar_session();

            $ac_autocompletar = 25;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        //-------------------------------------------------------------------

        case 'vRecetas':
            validar_session();

            $ac_autocompletar = 26;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormAddReceta':
            validar_session();

            $ac_autocompletar = 27;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'insert_receta':
            validar_session();

            $ac_autocompletar = 28;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'vFormModRecetas':
            validar_session();

            $ac_autocompletar = 29;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_receta':
            validar_session();

            $ac_autocompletar = 30;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'update_cat_receta':
            validar_session();

            $ac_autocompletar = 32;

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        case 'delete_receta':
            validar_session();

            $ac_autocompletar = 33;

            $id = $_GET['id'];

            require("controllers/autocompletar/cAutocompletar.php");

            break;

        //-------------------------------------------------------------------

        //Expedientes

        case 'exp':
            validar_session();

            $acExp = 1;

            $pid = $_GET['pid'];

            require("controllers/pacientes/cExpediente.php");

            break;

        case 'go_to_mod':
            validar_session();

            $ac_mod_pac = 3;

            require("controllers/pacientes/cMod.php");

            break;

        case 'update_pac':
            validar_session();

            $ac_mod_pac = 4;

            require("controllers/pacientes/cMod.php");

            break;

        //Ingreso-Egreso

        case 'vIngresoEgreso':
            validar_session();
            $ac_ingreso_egreso = 1;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;
        case 'vAgregarHojaIngreso':
            validar_session();
            $ac_ingreso_egreso = 2;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;
        case 'insert_ingreso':
            validar_session();
            $ac_ingreso_egreso = 3;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;
        case 'vModiciarHojaIngreso':
            validar_session();
            $ac_ingreso_egreso = 4;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;
        case 'update_ingreso':
            validar_session();
            $ac_ingreso_egreso = 5;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;
        case 'delete_ingreso_egreso':
            validar_session();
            $id = $_GET['id'];
            $ac_ingreso_egreso = 6;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;
        case 'daralta':
            validar_session();
            $ac_ingreso_egreso = 7;
            require("controllers/ingreso_egreso/cIngresoEgreso.php");
            break;

        //--------------------------------------HISTORIA CLINICA-----------------------------------------------

        case 'vHistoriaClinica':
            validar_session();

            $acHxClinica = 1;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vModHxClinica':
            validar_session();

            $acHxClinica = 3;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'modHxClinica':
            validar_session();

            $acHxClinica = 4;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'deleteHxClinica':
            validar_session();

            $acHxClinica = 5;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vDetalleHxClinica':
            validar_session();

            $acHxClinica = 6;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vAddHxClinica':
            validar_session();

            $acHxClinica = 7;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'addHxClinica':
            validar_session();

            $acHxClinica = 8;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vModEvolucion':
            validar_session();

            $acHxClinica = 20;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        //--------------------------------------EVOLUCION E INTERCONSULTA--------------------------------------

        case 'vDetalleControl':
            validar_session();

            $acHxClinica = 9;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'deleteControl':
            validar_session();

            $acHxClinica = 10;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vAddSubsecuente':
            validar_session();

            $acHxClinica = 11;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'addSubsecuente':
            validar_session();
            $acHxClinica = 12;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vModSubsecuente':
            validar_session();

            $acHxClinica = 13;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'modSubsecuente':
            validar_session();

            $acHxClinica = 14;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vAddInterconsulta':
            validar_session();

            $acHxClinica = 15;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vDetalleInterconsulta':
            validar_session();

            $acHxClinica = 16;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vModInterconsulta':
            validar_session();

            $acHxClinica = 17;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vAddEvolucion':
            validar_session();

            $acHxClinica = 18;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vDetalleEvolucion':
            validar_session();

            $acHxClinica = 19;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");

            break;

        case 'vModEvolucion':
            validar_session();

            $acHxClinica = 20;

            require_once("controllers/historia_clinica/cHistoriaClinica.php");
            break;

        //--------------------------------------SIGNOS VITALES--------------------------------------

        case 'vGruposSignos':
            validar_session();

            $acSignos = 1;

            require_once("controllers/signos_vitales/cSignosVitales.php");

            break;

        case 'vAddGrupoSignos':
            validar_session();

            $acSignos = 2;

            require_once("controllers/signos_vitales/cSignosVitales.php");

            break;

        case 'vDetalleGrupoSignos':
            validar_session();

            $acSignos = 3;

            require_once("controllers/signos_vitales/cSignosVitales.php");

            break;

        case 'eliminarSignosVitales':
            validar_session();

            $acSignos = 4;

            require_once("controllers/signos_vitales/cSignosVitales.php");

            break;

        case 'vModGrupoSignos':
            validar_session();

            $acSignos = 5;

            require_once("controllers/signos_vitales/cSignosVitales.php");

            break;

        case 'eliminarGrupoSignos':
            validar_session();

            $acSignos = 6;

            require_once("controllers/signos_vitales/cSignosVitales.php");

            break;

        //-----------------------------------------------------------------------------------------------------

        //-----------------------------------------------------------------------------------------------------

        //---------------------------------------------------------------------------

        //-------------------------Pantallas-----------------------------



        //-------------------------------------------------------------------

        //--------------------EVALUACIONES DE CIRUGÍAS-----------------------

        case 'vEvaluacionCirugias':
            validar_session();

            $ac_eva_cirugias = 1;

            require("controllers/evaluacion_cirugias/cEvaluacion.php");

            break;

        //-------------------------------------------------------------------

        //----------------------Consultar Cirugías---------------------------

        case 'vConsultarCirugias':
            validar_session();

            $ac_consultar_cir = 1;

            require("controllers/consultar_cirugias/cConsultar.php");

            break;

        //-------------------------------------------------------------------

        //-------------------Listado General de Cirugías---------------------

        case 'vListadoGeneralCirugias':
            validar_session();

            $ac_listado_cir = 1;

            require("controllers/listado_cirugias/cListado_Cirugias.php");

            break;

        case 'vFormAddListadoCirugia':
            validar_session();

            $ac_listado_cir = 2;

            require("controllers/listado_cirugias/cListado_Cirugias.php");

            break;

        case 'insert_cirugia_lista':
            validar_session();

            $ac_listado_cir = 3;

            require("controllers/listado_cirugias/cListado_Cirugias.php");

            break;

        case 'vFormModListadoCirugia':
            validar_session();

            $ac_listado_cir = 4;

            $id = $_GET['id'];

            require("controllers/listado_cirugias/cListado_Cirugias.php");

            break;

        case 'update_cirugia_lista':
            validar_session();

            $ac_listado_cir = 5;

            require("controllers/listado_cirugias/cListado_Cirugias.php");

            break;

        case 'delete_cirugia_lista':
            validar_session();

            $ac_listado_cir = 6;

            $id = $_GET['id'];

            require("controllers/listado_cirugias/cListado_Cirugias.php");

            break;

        //-------------------------------------------------------------------

        //------------------------Especialidades-----------------------------

        case 'vEspecialidades':
            validar_session();

            $ac_especialidades = 1;

            require("controllers/especialidades/cEspecialidades.php");

            break;

        case 'vFormAddEspecialidad':
            validar_session();

            $ac_especialidades = 2;

            require("controllers/especialidades/cEspecialidades.php");

            break;

        case 'insert_especialidad':
            validar_session();

            $ac_especialidades = 3;

            require("controllers/especialidades/cEspecialidades.php");

            break;

        case 'vFormModEspecialidad':
            validar_session();

            $ac_especialidades = 4;

            $id = $_GET['id'];

            require("controllers/especialidades/cEspecialidades.php");

            break;

        case 'update_especialidad':
            validar_session();

            $ac_especialidades = 5;

            require("controllers/especialidades/cEspecialidades.php");

            break;

        case 'delete_especialidad':
            validar_session();

            $ac_especialidades = 6;

            $id = $_GET['id'];

            require("controllers/especialidades/cEspecialidades.php");

            break;

        //-------------------------------------------------------------------

        //---------------Tipos de Técnicos Institucionales-------------------

        case 'vTiposTecnicosIns':
            validar_session();

            $ac_tipos_tecnicos_ins = 1;

            require("controllers/tipos_tecnicos_ins/cTipos_Tecnicos_Ins.php");

            break;

        case 'vFormAddTiposTecnicos':
            validar_session();

            $ac_tipos_tecnicos_ins = 2;

            require("controllers/tipos_tecnicos_ins/cTipos_Tecnicos_Ins.php");

            break;

        case 'insert_tipos_tecnicos':
            validar_session();

            $ac_tipos_tecnicos_ins = 3;

            require("controllers/tipos_tecnicos_ins/cTipos_Tecnicos_Ins.php");

            break;

        case 'vFormModTiposTecnicos':
            validar_session();

            $ac_tipos_tecnicos_ins = 4;

            $id = $_GET['id'];

            require("controllers/tipos_tecnicos_ins/cTipos_Tecnicos_Ins.php");

            break;

        case 'update_tipos_tecnicos':
            validar_session();

            $ac_tipos_tecnicos_ins = 5;

            require("controllers/tipos_tecnicos_ins/cTipos_Tecnicos_Ins.php");

            break;

        case 'delete_tipos_tecnicos':
            validar_session();

            $ac_tipos_tecnicos_ins = 6;

            $id = $_GET['id'];

            require("controllers/tipos_tecnicos_ins/cTipos_Tecnicos_Ins.php");

            break;

        //-------------------------------------------------------------------

        //---------------Importar Pacientes de Obesity-----------------------

        case 'vImportarPacienteOB':
            validar_session();

            $ac_importar_pac = 1;

            require("controllers/importar_paciente/cImportar_Paciente.php");

            break;

        case 'insert_importar_paciente_ob':
            validar_session();

            $ac_importar_pac = 2;

            require("controllers/importar_paciente/cImportar_Paciente.php");

            break;

        //-------------------------------------------------------------------

        //-------------------Pacientes sin Expediente------------------------

        case 'vPacientes_sin_Exp':
            validar_session();

            $ac_pte_sin_exp = 1;

            require("controllers/pacientes_sin_exp/cPacientes_sin_Exp.php");

            break;

        case 'vFormAddPacienteSinExp':
            validar_session();

            $ac_pte_sin_exp = 2;

            require("controllers/pacientes_sin_exp/cPacientes_sin_Exp.php");

            break;

        case 'insert_add_pte_sin_exp':
            validar_session();

            $ac_pte_sin_exp = 3;

            require("controllers/pacientes_sin_exp/cPacientes_sin_Exp.php");

            break;

        case 'vFormModPacienteSinExp':
            validar_session();

            $ac_pte_sin_exp = 4;

            $pid = $_GET['pid'];

            require("controllers/pacientes_sin_exp/cPacientes_sin_Exp.php");

            break;

        case 'update_mod_pte_sin_exp':
            validar_session();

            $ac_pte_sin_exp = 5;

            require("controllers/pacientes_sin_exp/cPacientes_sin_Exp.php");

            break;

        case 'vExpediente_Pte_Sin_Exp':
            validar_session();

            $ac_pte_sin_exp = 6;

            $pid = $_GET['pid'];

            require("controllers/pacientes_sin_exp/cPacientes_sin_Exp.php");

            break;

        //-------------------------------------------------------------------

        //----------------Cargos No para PTE sin Expediente------------------

        case 'vCargosNo':
            validar_session();

            $ac_cargosno = 1;

            $pid = $_GET['pid'];

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'vFormAddGrupoCuenta':
            validar_session();

            $ac_cargosno = 2;

            $pid = $_GET['pid'];

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'insert_grupo_cuenta':
            validar_session();

            $ac_cargosno = 3;

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'vCargosPteSinExp':
            validar_session();

            $ac_cargosno = 4;

            $id = $_GET['id'];

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'vFormModGrupoCuenta':
            validar_session();

            $ac_cargosno = 5;

            $id = $_GET['id'];

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'update_grupo_cuenta':
            validar_session();

            $ac_cargosno = 6;

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'delete_cuenta_pte_sin_exp':
            validar_session();

            $ac_cargosno = 7;

            $id = $_GET['id'];

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'update_estado_cuenta':
            validar_session();

            $ac_cargosno = 11;

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'insert_desc_cuenta_cargosno':
            validar_session();

            $ac_cargosno = 13;

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'insert_abono_cuenta_cargosno':
            validar_session();

            $ac_cargosno = 16;

            require("controllers/cargosno/cCargosNo.php");

            break;

        case 'delete_abono_cargosno':
            validar_session();

            $ac_cargosno = 18;

            $pagoaborrar = $_GET['id'];

            require("controllers/cargosno/cCargosNo.php");

            break;

        //-------------------------------------------------------------------

        //--------------------------Habitaciones-----------------------------

        case 'vHabitaciones':
            validar_session();

            $ac_habitaciones = 1;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'vFormAddHabitacion':
            validar_session();

            $ac_habitaciones = 2;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'insert_habitacion':
            validar_session();

            $ac_habitaciones = 3;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'vFormModHabitacion':
            validar_session();

            $ac_habitaciones = 4;

            $id = $_GET['id'];

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'update_habitacion':
            validar_session();

            $ac_habitaciones = 5;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'delete_habitacion':
            validar_session();

            $ac_habitaciones = 6;

            $id = $_GET['id'];

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'vUbicacionesHabitaciones':
            validar_session();

            $ac_habitaciones = 7;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'vFormAddUbicacion':
            validar_session();

            $ac_habitaciones = 8;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'insert_ubicacion_habitacion':
            validar_session();

            $ac_habitaciones = 9;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'vFormModUbicacion':
            validar_session();

            $ac_habitaciones = 10;

            $id = $_GET['id'];

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'update_ubicacion_habitacion':
            validar_session();

            $ac_habitaciones = 11;

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        case 'delete_ubicacion_hab':
            validar_session();

            $ac_habitaciones = 12;

            $id = $_GET['id'];

            require("controllers/habitaciones/cHabitaciones.php");

            break;

        //-------------------------------------------------------------------

        //---------------------------Quirofanos------------------------------

        case 'vQuirofanos':
            validar_session();

            $ac_quirofanos = 1;

            require("controllers/quirofanos/cQuirofanos.php");

            break;

        case 'vFormAddQuirofano':
            validar_session();

            $ac_quirofanos = 2;

            require("controllers/quirofanos/cQuirofanos.php");

            break;

        case 'insert_quirofano':
            validar_session();

            $ac_quirofanos = 3;

            require("controllers/quirofanos/cQuirofanos.php");

            break;

        case 'vFormModQuirofano':
            validar_session();

            $ac_quirofanos = 4;

            $id = $_GET['id'];

            require("controllers/quirofanos/cQuirofanos.php");

            break;

        case 'update_quirofano':
            validar_session();

            $ac_quirofanos = 5;

            require("controllers/quirofanos/cQuirofanos.php");

            break;

        case 'delete_quirofano':
            validar_session();

            $ac_quirofanos = 6;

            $id = $_GET['id'];

            require("controllers/quirofanos/cQuirofanos.php");

            break;

        //-------------------------------------------------------------------

        //--------------------Precios de Procedimientos----------------------

        case 'vPreciosProcedimientos':
            validar_session();

            $ac_precios_proce = 1;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_tiempo_sala':
            validar_session();

            $ac_precios_proce = 3;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_dias_estancia':
            validar_session();

            $ac_precios_proce = 5;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_equipo_coagulacion':
            validar_session();

            $ac_precios_proce = 7;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_otro_equipo_requerido':
            validar_session();

            $ac_precios_proce = 9;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_tipo_anestesia':
            validar_session();

            $ac_precios_proce = 11;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_tipo_cirugia_abordaje':
            validar_session();

            $ac_precios_proce = 13;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_edad_paciente':
            validar_session();

            $ac_precios_proce = 15;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_enfermedad_padece':
            validar_session();

            $ac_precios_proce = 17;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'insert_area_utilizar':
            validar_session();

            $ac_precios_proce = 19;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_tiempo_sala':
            validar_session();

            $ac_precios_proce = 20;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_dias_estancia':
            validar_session();

            $ac_precios_proce = 21;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_equipo_coagulacion_requerido':
            validar_session();

            $ac_precios_proce = 22;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_otro_equipo_requerido':
            validar_session();

            $ac_precios_proce = 23;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_tipo_anestesia':
            validar_session();

            $ac_precios_proce = 24;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_tipo_cirugia_abordaje':
            validar_session();

            $ac_precios_proce = 25;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_edad_del_paciente':
            validar_session();

            $ac_precios_proce = 26;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_enfermedad_padece':
            validar_session();

            $ac_precios_proce = 27;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'delete_area_utilizar':
            validar_session();

            $ac_precios_proce = 28;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_tiempo_sala':
            validar_session();

            $ac_precios_proce = 30;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_dias_estancia':
            validar_session();

            $ac_precios_proce = 32;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_equipo_coagulacion':
            validar_session();

            $ac_precios_proce = 34;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_otro_equipo_requerido':
            validar_session();

            $ac_precios_proce = 36;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_tipo_anestesia':
            validar_session();

            $ac_precios_proce = 38;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_tipo_cirugia_abordaje':
            validar_session();

            $ac_precios_proce = 40;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_edad_paciente':
            validar_session();

            $ac_precios_proce = 42;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_enfermedades_padece':
            validar_session();

            $ac_precios_proce = 44;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        case 'update_area_utilizar':
            validar_session();

            $ac_precios_proce = 46;

            require("controllers/cotizar_procedimiento/cPrecios.php");

            break;

        //-------------------------------------------------------------------

        //-------------------------Pedir Cotización--------------------------

        case 'vTerminos':
            validar_session();

            $ac_pedir_cotizacion = 1;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vFormAddCotizacionHabitual':
            validar_session();

            $ac_pedir_cotizacion = 2;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'insert_cotizacion_habitual':
            validar_session();

            $ac_pedir_cotizacion = 3;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vListaMedicamentosIncluidos':
            validar_session();

            $ac_pedir_cotizacion = 4;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vFormAddCotizacionPaquete':
            validar_session();

            $ac_pedir_cotizacion = 8;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'insert_cotizacion_paquete':
            validar_session();

            $ac_pedir_cotizacion = 9;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'send_mail_med':
            validar_session();

            $ac_pedir_cotizacion = 17;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        //-------------------------------------------------------------------

        //-------------------Ver Solicitudes de Cotización-------------------

        case 'vVerSolicitudes':
            validar_session();

            $ac_pedir_cotizacion = 10;

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vVerCotizacion1':
            validar_session();

            $ac_pedir_cotizacion = 12;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vVerCotizacion2':
            validar_session();

            $ac_pedir_cotizacion = 13;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'delete_cotizacion':
            validar_session();

            $ac_pedir_cotizacion = 14;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'update_presupuesto_dado':
            validar_session();

            $ac_pedir_cotizacion = 16;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vModificarCotizacion':

            validar_session();

            $ac_pedir_cotizacion = 18;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vVerCotizacion2_Enf':
            validar_session();

            $ac_pedir_cotizacion = 19;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        case 'vVerCotizacion1_Enf':
            validar_session();

            $ac_pedir_cotizacion = 20;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cCotizacion.php");

            break;

        //-------------------------------------------------------------------

        //---------------------Paquetes Preestablecidos----------------------

        case 'vPaquetesPreestablecidos':
            validar_session();

            $ac_paquetes = 1;

            require("controllers/cotizar_procedimiento/cPaquetes.php");

            break;

        case 'vAddFormPaquetePreestablecido':
            validar_session();

            $ac_paquetes = 3;

            require("controllers/cotizar_procedimiento/cPaquetes.php");

            break;

        case 'insert_paquete_preestablecido_cirugia':
            validar_session();

            $ac_paquetes = 4;

            require("controllers/cotizar_procedimiento/cPaquetes.php");

            break;

        case 'delete_paquete_cirugia_pre':
            validar_session();

            $ac_paquetes = 5;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPaquetes.php");

            break;

        case 'vFormModPaquetePres':
            validar_session();

            $ac_paquetes = 8;

            $id = $_GET['id'];

            require("controllers/cotizar_procedimiento/cPaquetes.php");

            break;

        case 'update_paquete_preestablecido_cirugia':
            validar_session();

            $ac_paquetes = 9;

            require("controllers/cotizar_procedimiento/cPaquetes.php");

            break;

        //-------------------------------------------------------------------

        //--------------------------Configuración----------------------------

        case 'vConfiguracion':
            validar_session();

            $ac_configuracion = 1;

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'vListadoUsuarios':
            validar_session();

            $ac_configuracion = 2;

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'vFormAddUsuario':
            validar_session();

            $ac_configuracion = 3;

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'vFormModUsuario':
            validar_session();

            $ac_configuracion = 4;

            $id = $_GET['id'];

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'delete_user_system':
            validar_session();

            $ac_configuracion = 5;

            $id = $_GET['id'];

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'user_inactivo':
            validar_session();

            $ac_configuracion = 6;

            $id = $_GET['id'];

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'user_activo':
            validar_session();

            $ac_configuracion = 7;

            $id = $_GET['id'];

            require("controllers/configuracion/cConfiguracion.php");

            break;

        case 'vListadoUsuariosInactivos':
            validar_session();

            $ac_configuracion = 8;

            require("controllers/configuracion/cConfiguracion.php");

            break;

        //-------------------------------------------------------------------

        //---------------------Cargos Pacientes con CX-----------------------

        case 'vCargos':
            validar_session();

            $ac_cargos = 1;

            $pid = $_GET['pid'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'vFormAddGrupoCuentaPTE':
            validar_session();

            $ac_cargos = 2;

            $pid = $_GET['pid'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'insert_grupo_cuenta_pte':
            validar_session();

            $ac_cargos = 3;

            require("controllers/cargos/cCargos.php");

            break;

        case 'vCargosPteExp':
            validar_session();

            $ac_cargos = 4;

            $id = $_GET['id'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'vFormModGrupoCuentaPTE':
            validar_session();

            $ac_cargos = 5;

            $id = $_GET['id'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'update_grupo_cuenta_pte':
            validar_session();

            $ac_cargos = 6;

            require("controllers/cargos/cCargos.php");

            break;

        case 'delete_cuenta_pte_exp':
            validar_session();

            $ac_cargos = 7;

            $id = $_GET['id'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'update_estado_cuenta_exp':
            validar_session();

            $ac_cargos = 9;

            require("controllers/cargos/cCargos.php");

            break;

        case 'insert_desc_cuenta_cargos':
            validar_session();

            $ac_cargos = 13;

            require("controllers/cargos/cCargos.php");

            break;

        case 'insert_abono_cuenta_cargos':
            validar_session();

            $ac_cargos = 16;

            require("controllers/cargos/cCargos.php");

            break;

        case 'delete_abono_cargos':
            validar_session();

            $ac_cargos = 18;

            $pagoaborrar = $_GET['id'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'vRegistroHonorarios':
            validar_session();

            $ac_cargos = 19;

            $id = $_GET['id'];

            $pid = $_GET['pid'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'vFormAddHonorario':
            validar_session();

            $ac_cargos = 20;

            $id = $_GET['id'];

            $pid = $_GET['pid'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'insert_honorario_medico_cargos':
            validar_session();

            $ac_cargos = 21;

            require("controllers/cargos/cCargos.php");

            break;

        case 'delete_honorario_cargo':
            validar_session();

            $ac_cargos = 22;

            $id = $_GET['id'];

            $idcargo = $_GET['idcargo'];

            $pid = $_GET['pid'];

            require("controllers/cargos/cCargos.php");

            break;

        case 'vFormModHonorario':
            validar_session();
            $ac_cargos = 23;
            $id = $_GET['id'];
            require("controllers/cargos/cCargos.php");
            break;
        case 'modificar_honorario_cargo':
            validar_session();
            $ac_cargos = 24;
            require("controllers/cargos/cCargos.php");
            break;

        //-------------------------------------------------------------------

        //------------------------------Citas--------------------------------

        case 'vCitas':
            validar_session();

            $ac_citas = 1;

            $pid = $_GET['pid'];

            require("controllers/citas/cCitas.php");

            break;

        case 'vFormAddCita':
            validar_session();

            $ac_citas = 2;

            $pid = $_GET['pid'];

            require("controllers/citas/cCitas.php");

            break;

        case 'insert_cita_paciente':
            validar_session();

            $ac_citas = 3;

            require("controllers/citas/cCitas.php");

            break;

        case 'delete_cita_paciente':
            validar_session();

            $ac_citas = 4;

            $id = $_GET['event_id'];

            require("controllers/citas/cCitas.php");

            break;

        case 'vFormModCita':
            validar_session();

            $ac_citas = 5;

            $id = $_GET['event_id'];

            require("controllers/citas/cCitas.php");

            break;

        case 'update_cita_paciente':
            validar_session();

            $ac_citas = 6;

            require("controllers/citas/cCitas.php");

            break;

        case 'vHonorarioCita':
            validar_session();

            $ac_citas = 7;

            $id = $_GET['id'];

            $pid = $_GET['pid'];

            $event_id = $_GET['id_evento'];

            require("controllers/citas/cCitas.php");

            break;

        case 'vFormModHonorarioCita':
            validar_session();

            $ac_citas = 8;

            $id = $_GET['id'];

            $pid = $_GET['pid'];

            $idregistro = $_GET['idregistro'];

            $event_id = $_GET['id_evento'];

            require("controllers/citas/cCitas.php");

            break;

        case 'update_honorario_cita_paciente':
            validar_session();

            $ac_citas = 9;

            require("controllers/citas/cCitas.php");

            break;

        case 'insert_honorario_cita':
            validar_session();

            $ac_citas = 11;

            require("controllers/citas/cCitas.php");

            break;

        //-------------------------------------------------------------------

        //----------------------------Recetas--------------------------------

        case 'vRecetasExp':
            validar_session();

            $ac_recetas = 1;

            $pid = $_GET['pid'];

            require("controllers/recetas/cRecetas.php");

            break;

        case 'vFormAddRecetaPte':
            validar_session();

            $ac_recetas = 2;

            $pid = $_GET['pid'];

            require("controllers/recetas/cRecetas.php");

            break;

        case 'insert_receta_paciente':
            validar_session();

            $ac_recetas = 3;

            require("controllers/recetas/cRecetas.php");

            break;

        case 'vFormModRecetaPte':
            validar_session();

            $ac_recetas = 4;

            $id = $_GET['id'];

            require("controllers/recetas/cRecetas.php");

            break;

        case 'update_receta_paciente':
            validar_session();

            $ac_recetas = 5;

            require("controllers/recetas/cRecetas.php");

            break;

        case 'delete_receta_paciente':
            validar_session();

            $ac_recetas = 6;

            $id = $_GET['id'];

            require("controllers/recetas/cRecetas.php");

            break;

        //-------------------------------------------------------------------

        //--------------------Necesidades No Cubiertas-----------------------

        case 'vNecesidades':
            validar_session();

            $ac_necesidades = 1;

            $pid = $_GET['pid'];

            require("controllers/necesidades/cNecesidades.php");

            break;

        case 'vFormAddNecesidad':
            validar_session();

            $ac_necesidades = 2;

            $pid = $_GET['pid'];

            require("controllers/necesidades/cNecesidades.php");

            break;

        case 'insert_necesidad_paciente':
            validar_session();

            $ac_necesidades = 3;

            require("controllers/necesidades/cNecesidades.php");

            break;

        //-------------------------------------------------------------------

        //--------------------------Aseguradoras-----------------------------

        case 'vAseguradoras':
            validar_session();

            $ac_aseguradoras = 1;

            require("controllers/aseguradoras/cAseguradoras.php");

            break;

        case 'vFormAddAseguradora':
            validar_session();

            $ac_aseguradoras = 2;

            require("controllers/aseguradoras/cAseguradoras.php");

            break;

        case 'insert_aseguradora':
            validar_session();

            $ac_aseguradoras = 3;

            require("controllers/aseguradoras/cAseguradoras.php");

            break;

        case 'vFormModAseguradora':
            validar_session();

            $ac_aseguradoras = 4;

            $id = $_GET['id'];

            require("controllers/aseguradoras/cAseguradoras.php");

            break;

        case 'update_aseguradora':
            validar_session();

            $ac_aseguradoras = 5;

            require("controllers/aseguradoras/cAseguradoras.php");

            break;

        case 'delete_aseguradora':
            validar_session();

            $ac_aseguradoras = 6;

            $id = $_GET['id'];

            require("controllers/aseguradoras/cAseguradoras.php");

            break;

        //-------------------------------------------------------------------

        //---------------------Pantalla en Quirófano 1-----------------------

        case 'vQuirofano1':
            validar_session();

            $ac_quirofano1 = 1;

            require("controllers/quirofano1/cQuirofano.php");

            break;

        case 'update_screen_quirofano1':
            validar_session();

            $ac_quirofano1 = 4;

            require("controllers/quirofano1/cQuirofano.php");

            break;

        case 'update_datos_cirugia_quirofano1':
            validar_session();

            $ac_quirofano1 = 6;

            require("controllers/quirofano1/cQuirofano.php");

            break;

        case 'modstream1':
            validar_session();

            $ac_quirofano1 = 7;

            require("controllers/quirofano1/cQuirofano.php");

            break;

        //-------------------------------------------------------------------

        //---------------------Pantalla en Quirófano 2-----------------------

        case 'vQuirofano2':
            validar_session();

            $ac_quirofano2 = 1;

            require("controllers/quirofano2/cQuirofano.php");

            break;

        case 'update_screen_quirofano2':
            validar_session();

            $ac_quirofano2 = 4;

            require("controllers/quirofano2/cQuirofano.php");

            break;

        case 'update_datos_cirugia_quirofano2':
            validar_session();

            $ac_quirofano2 = 6;

            require("controllers/quirofano2/cQuirofano.php");

            break;

        case 'modstream2':
            validar_session();

            $ac_quirofano2 = 7;

            require("controllers/quirofano2/cQuirofano.php");

            break;

        //-------------------------------------------------------------------

        //-------------------Pantalla en Procedimientos----------------------

        case 'vProcedimientos':
            validar_session();

            $ac_procedimientos = 1;

            require("controllers/procedimientos/cProcedimientos.php");

            break;

        case 'update_screen_procedimientos':
            validar_session();

            $ac_procedimientos = 4;

            require("controllers/procedimientos/cProcedimientos.php");

            break;

        case 'update_datos_cirugia_procedimientos':
            validar_session();

            $ac_procedimientos = 6;

            require("controllers/procedimientos/cProcedimientos.php");

            break;

        case 'modstream3':
            validar_session();

            $ac_procedimientos = 7;

            require("controllers/procedimientos/cProcedimientos.php");

            break;

        //-------------------------------------------------------------------

        //---------------------Pantalla en Recepción-------------------------

        case 'vRecepcion':
            validar_session();

            $ac_recepcion = 1;

            require("controllers/recepcion/cRecepcion.php");

            break;

        case 'modstream4':
            validar_session();

            $ac_recepcion = 3;

            require("controllers/recepcion/cRecepcion.php");

            break;

        //-------------------------------------------------------------------

        //-----------------------Documentos de PTE---------------------------

        case 'vImgsDocs':
            validar_session();

            $ac_documentos = 1;

            require("controllers/documentos/cDocumentos.php");

            break;

        case 'vDocumentos':
            validar_session();

            $ac_documentos = 2;

            $pid = $_GET['pid'];

            require("controllers/documentos/cDocumentos.php");

            break;

        case 'delete_documento_pte':
            validar_session();

            $ac_documentos = 4;

            $id = $_GET['id'];

            require("controllers/documentos/cDocumentos.php");

            break;

        //-------------------------------------------------------------------

        //------------------------Imágenes de PTE----------------------------

        case 'vImagenes':
            validar_session();

            $ac_fotos = 1;

            require("controllers/fotos/cFotos.php");

            break;

        case 'delete_foto_pte':
            validar_session();

            $ac_fotos = 3;

            $id = $_GET['id'];

            require("controllers/fotos/cFotos.php");

            break;

        //-------------------------------------------------------------------

        //-----------------------Notas de Enfermería-------------------------

        case 'vNotas':
            validar_session();

            $ac_notas = 1;

            $pid = $_GET['pid'];

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'vFormAddGrupoNotas':
            validar_session();

            $ac_notas = 2;

            $pid = $_GET['pid'];

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'insert_grupo_notas_pte':

            $ac_notas = 3;

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'vGrupoNotas':
            validar_session();

            $ac_notas = 4;

            $proced = $_GET['proced'];

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'vFormModGrupoNotas':
            validar_session();

            $ac_notas = 5;

            $id = $_GET['id'];

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'update_grupo_notas_pte':
            validar_session();

            $ac_notas = 6;

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'delete_grupo_notas':
            validar_session();

            $ac_notas = 7;

            $id = $_GET['id'];

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'insert_notas_pte':
            validar_session();

            $ac_notas = 9;

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'update_notas_pte':
            validar_session();

            $ac_notas = 11;

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        case 'delete_nota_enf':
            validar_session();

            $ac_notas = 12;

            $id = $_GET['id'];

            require("controllers/notas_enfermeria/cNotas.php");

            break;

        //-------------------------------------------------------------------

        //------------------------Registro de Peso---------------------------

        case 'vPesoAltura':
            validar_session();

            $ac_reg_peso = 1;

            require("controllers/peso_altura/cPeso_altura.php");

            break;

        case 'insert_peso_altura':
            validar_session();

            $ac_reg_peso = 3;

            require("controllers/peso_altura/cPeso_altura.php");

            break;

        case 'delete_peso_altura':
            validar_session();

            $ac_reg_peso = 4;

            $id = $_GET['id'];

            $proced = $_GET['proced'];

            $pid = $_GET['pid'];

            require("controllers/peso_altura/cPeso_altura.php");

            break;

        //-------------------------------------------------------------------

        //----------------------Reportes Operatorios-------------------------

        case 'vReportes_Operatorios':
            validar_session();

            $ac_reporte_op = 1;

            $pid = $_GET['pid'];

            require("controllers/reportes_operatorios/cReportesO.php");

            break;

        case 'vFormAddReporteOperatorio':
            validar_session();

            $ac_reporte_op = 2;

            $pid = $_GET['pid'];

            require("controllers/reportes_operatorios/cReportesO.php");

            break;

        case 'vVerReporteOperatorio':
            validar_session();

            $ac_reporte_op = 3;

            $id = $_GET['id'];

            require("controllers/reportes_operatorios/cReportesO.php");

            break;

        case 'delete_reporte_operatorio':
            validar_session();

            $ac_reporte_op = 5;

            $id = $_GET['id'];

            require("controllers/reportes_operatorios/cReportesO.php");

            break;

        case 'vFormModReporteOperatorio':
            validar_session();

            $ac_reporte_op = 6;

            $id = $_GET['id'];

            require("controllers/reportes_operatorios/cReportesO.php");

            break;

        //-------------------------------------------------------------------

        //-----------------------Indicaciones Médicas------------------------

        case 'vIndicaciones':
            validar_session();

            $ac_indicaciones = 1;

            $pid = $_GET['pid'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vFormAddGrupoIndicaciones':
            validar_session();

            $ac_indicaciones = 2;

            $pid = $_GET['pid'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'insert_grupo_indicaciones':
            validar_session();

            $ac_indicaciones = 3;

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vFormModGrupoIndicaciones':
            validar_session();

            $ac_indicaciones = 4;

            $id = $_GET['id'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'update_grupo_indicaciones':
            validar_session();

            $ac_indicaciones = 5;

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vGrupoIndicaciones':
            validar_session();

            $ac_indicaciones = 6;

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vFormAddIndicaciones':
            validar_session();

            $ac_indicaciones = 7;

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vFormModIndicacion':
            validar_session();

            $ac_indicaciones = 8;

            $id = $_GET['id'];

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'update_indicacion':
            validar_session();

            $ac_indicaciones = 9;

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'delete_indicacion':
            validar_session();

            $ac_indicaciones = 10;

            $id = $_GET['id'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'asignar_indicaciones_conjuntas':
            validar_session();

            $ac_indicaciones = 12;

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vClonarGrupoIndicaciones':
            validar_session();

            $ac_indicaciones = 13;

            $pid = $_GET['pid'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vEditarIndicaciones':
            validar_session();

            // Obtener los datos enviados por POST
            $grupo = isset($_POST['grupo']) ? $_POST['grupo'] : null;
            $datos = isset($_POST['datos']) ? json_decode(urldecode($_POST['datos']), true) : [];

            if (!$grupo || empty($datos)) {
                // Mostrar un error si no hay datos válidos
                echo "No se recibieron datos para editar.";
                exit;
            }

            // Pasar datos al formulario
            require("controllers/indicaciones/cEditarIndicaciones.php");

            break;

        case 'delete_grupo_indicaciones_medicas':
            validar_session();

            $ac_indicaciones = 14;

            $id = $_GET['id'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'Indicacion_completada':
            validar_session();

            $ac_indicaciones = 15;

            $id = $_GET['id'];

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'Cumplimiento_indicaciones_medidas':
            validar_session();

            $ac_indicaciones = 16;

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'Cumplimiento_indicaciones_medicamentos':
            validar_session();

            $ac_indicaciones = 17;

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'Cumplimiento_indicaciones_laboratorio':
            validar_session();

            $ac_indicaciones = 18;

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'Cumplimiento_indicaciones_gabinete':
            validar_session();

            $ac_indicaciones = 19;

            $proced = $_GET['proced'];

            require("controllers/indicaciones/cIndicaciones.php");

            break;

        case 'vEditarIndicacionesConjuntas':
            validar_session();

            // Obtener los datos enviados por POST
            $grupo = isset($_POST['grupo']) ? $_POST['grupo'] : null;
            $datos = isset($_POST['datos']) ? json_decode(urldecode($_POST['datos']), true) : [];

            if (!$grupo || empty($datos)) {
                // Mostrar un error si no hay datos válidos
                echo "No se recibieron datos para editar.";
                exit;
            }

            // Pasar datos al formulario
            require("controllers/indicaciones/cEditarIndicacionesConjuntas.php");
            break;

        //-------------------------------------------------------------------

        //----------------------Indicaciones Conjuntas-----------------------

        case 'vIndicacionesConjuntas':
            validar_session();

            $ac_indicacionesAuto = 1;

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'vFormAddGrupoIndicacion':
            validar_session();

            $ac_indicacionesAuto = 2;

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'insert_grupo_indicaciones_conjuntas':
            validar_session();

            $ac_indicacionesAuto = 3;

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'delete_grupo_indicaciones_auto':
            validar_session();

            $ac_indicacionesAuto = 4;

            $id = $_GET['id'];

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'vFormModGrupoIndicacionesConjuntas':
            validar_session();

            $ac_indicacionesAuto = 5;

            $id = $_GET['id'];

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'update_grupo_indicaciones_conjuntas':
            validar_session();

            $ac_indicacionesAuto = 6;

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'vGrupoIndicaciondesConjuntas':
            validar_session();

            $ac_indicacionesAuto = 7;

            $id = $_GET['id'];

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'vFormAddIndicacionesCon':
            validar_session();

            $ac_indicacionesAuto = 8;

            $id = $_GET['id'];

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'delete_indicacion_conjunta':
            validar_session();

            $ac_indicacionesAuto = 9;

            $id = $_GET['id'];

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'vFormModIndicacionConjunta':
            validar_session();

            $ac_indicacionesAuto = 10;

            $id = $_GET['id'];

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'update_indicacion_conjunta':
            validar_session();

            $ac_indicacionesAuto = 11;

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        case 'update_cat_grupo_indicacion':
            validar_session();

            $ac_indicacionesAuto = 14;

            require("controllers/indicaciones_auto/cIndicacionesAuto.php");

            break;

        //-------------------------------------------------------------------

        //----------------------Exámenes de Laboratorio----------------------

        case 'vExamenes':
            validar_session();

            $ac_examenes = 1;

            $pid = $_GET['pid'];

            require("controllers/examenes/cExamenes.php");

            break;

        case 'vAddOrden':
            validar_session();

            $ac_examenes = 2;

            $pid = $_GET['pid'];

            require("controllers/examenes/cExamenes.php");

            break;

        case 'delete_orden_lab':
            validar_session();

            $ac_examenes = 5;

            $ordenid = $_GET['ordenid'];

            require("controllers/examenes/cExamenes.php");

            break;

        case 'vAddExamenes':
            validar_session();

            $ac_examenes = 6;

            $ordenid = $_GET['ordenid'];

            require("controllers/examenes/cExamenes.php");

            break;

        case 'insert_select_exams':
            validar_session();

            $ac_examenes = 8;

            require("controllers/examenes/cExamenes.php");

            break;

        case 'delete_resultados_lab':
            validar_session();

            $ac_examenes = 12;

            $id = $_GET['id'];

            $ordenid = $_GET['ordenid'];

            $pid = $_GET['pid'];

            require("controllers/examenes/cExamenes.php");

            break;

        case 'vModificarRespuestas':
            validar_session();
            $ac_examenes = 90;
            $ordenid = $_GET['ordenid'];
            $grupoid = $_GET['grupoid'];
            require("controllers/examenes/cExamenes.php");
            break;
        case 'update_respuestas_examenes':
            validar_session();
            $ac_examenes = 91;
            require("controllers/examenes/cExamenes.php");
            break;
        case 'borrar_examen_individual':
            validar_session();
            $ac_examenes = 92;
            $ordenid = $_GET['ordenid'];
            $examen = $_GET['examen'];
            require("controllers/examenes/cExamenes.php");
            break;


        //-------------------------------------------------------------------

        //-----------------------Exámenes de Gabinete------------------------

        case 'vGabineteExams':
            validar_session();

            $ac_exams_gabinete = 1;

            $pid = $_GET['pid'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'vFormAddEstudioGabinete':
            validar_session();

            $ac_exams_gabinete = 2;

            $pid = $_GET['pid'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'insert_estudio_gabinete':
            validar_session();

            $ac_exams_gabinete = 3;

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'delete_orden_gabinete':
            validar_session();

            $ac_exams_gabinete = 5;

            $ordenid = $_GET['ordenid'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'vFormModGabinete':
            validar_session();

            $ac_exams_gabinete = 7;

            $ordenid = $_GET['ordenid'];

            $pid = $_GET['pid'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'update_est_gabinete':
            validar_session();

            $ac_exams_gabinete = 8;

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'vVerFotosEstudiosGab':
            validar_session();

            $ac_exams_gabinete = 9;

            $ordenid = $_GET['ordenid'];

            $pid = $_GET['pid'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'vVerInfoEstudio':
            validar_session();

            $ac_exams_gabinete = 10;

            $estudioid = $_GET['id'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'delete_foto_est':
            validar_session();

            $ac_exams_gabinete = 11;

            $id = $_GET['id'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'vFormModGabinete2':
            validar_session();

            $ac_exams_gabinete = 12;

            $ordenid = $_GET['ordenid'];

            require("controllers/gabinete/cGabinete.php");

            break;

        case 'update_est_gabinete2':
            validar_session();

            $ac_exams_gabinete = 13;

            require("controllers/gabinete/cGabinete.php");

            break;

        //-------------------------------------------------------------------

        //------------------------PACIENTES PRIVADOS-------------------------
        case 'pte_privados':
            validar_session();

            $ac_pte_privado = 1;

            require("controllers/pte_privados/cPrivados.php");

            break;
        //-------------------------------------------------------------------

        case 'datosExp':
            validar_session();
            $acExp = 2;
            require('controllers/pacientes/cExpediente.php');
            break;

        case 'vImagenesGabinete':
            validar_session();
            $ac_exams_gabinete = 15;
            require("controllers/gabinete/cGabinete.php");
            break;
        case 'BorrarFotoGabinete':
            validar_session();
            $ac_exams_gabinete = 16;
            $ordenid = $_GET['ordenid'];
            $id = $_GET['id'];
            require("controllers/gabinete/cGabinete.php");
            break;

        case 'vFormPublicidad':
            $action_publicidad = 1;
            validar_session();
            require("controllers/publicidad/cPublicidad.php");
            break;
            // Código por defecto
            break;
        case 'vGestionPublicidad':
            $action_publicidad = 2;
            validar_session();
            require('controllers/publicidad/cPublicidad.php');
            break;
        case 'vFormModActivoPublicidad':
            $action_publicidad = 3;
            $id = $_GET['id'];
            validar_session();
            require('controllers/publicidad/cPublicidad.php');
            break;
        case 'vEliminarActivoPublicidad':
            $action_publicidad = 4;
            $id = $_GET['id'];
            validar_session();
            require('controllers/publicidad/cPublicidad.php');
            break;

        //Creación de códigos QR
        case 'vFormAddCreateQR':
            $action_cod_qr = 1;
            validar_session();
            require('controllers/create_qr/cCodigosQR.php');
            break;

        // -------- para la facturacion de los medicos -------- 
                case 'vFacturacionMedicos':             //index de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 1;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vServiciosFacturacionMedicos':    //servicios de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 2;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vProductosFacturacionMedicos':    //productos de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 3;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vEmisorFacturacionMedicos':       //emisor de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 4;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vModificarServicioMedicos':       //modificar servicio de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 5;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'EliminarServicioMedico':          //eliminar servicio de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 6;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'AgregarServicioMedico':           //agregar servicio de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 7;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'AgregarProductoMedico':           //agregar producto de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 8;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vModificarProductoMedicos':       //modificar producto de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 9;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'EliminarProductoMedico':          //eliminar producto de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 10;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'DesactivarProductoMedico':        //desactivar producto de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 11;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'ActivarProductoMedico':           //activar producto de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 12;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vAddEmisorMedicos':              //agregar emisor de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 13;
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vModificarEmisorMedicos':        //modificar emisor de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 14;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'EliminarEmisorMedicos':         //eliminar emisor de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 15;
                    $id = $_GET['id'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vCrearFacturaMedicos':        //crear factura de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 16;
                    // $pid = $_GET['pid'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'EditarFacturaMedicos':        //editar factura de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 17;
                    $factura = $_GET['factura'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vPagarFacturaMedicos':        //pagar factura de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 18;
                    $factura = $_GET['idfactura'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'EliminarFacturaMedicos':      //eliminar factura de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 19;
                    $factura = $_GET['idfactura'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vEditarFacturaMedicos':       //vista para editar factura de facturacion medicos
                    validar_session();
                    $action_facturacion_medicos = 21;
                    $id_factura = $_GET['idfactura'];
                    require('controllers/facturacion_medicos/cFacturacionMedicos.php');
                    break;
                case 'vClientesPrivadosMedicos':    //vista para clientes privados de facturacion medicos
                    validar_session();
            $action_facturacion_medicos = 22;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vAgregarClientesPrivadosMedicos': //vista para agregar clientes privados de facturacion medicos
            validar_session();
            $action_facturacion_medicos = 23;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'EliminarClientesPrivadosMedicos': //eliminar clientes privados de facturacion medicos
            validar_session();
            $action_facturacion_medicos = 24;
            $id = $_GET['id'];
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vModificarClientePrivado': //modificar clientes privados de facturacion medicos
            validar_session();
            $action_facturacion_medicos = 25;
            $id = $_GET['id'];
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vNotasCreditoMedicos':
            validar_session();
            $action_facturacion_medicos = 28;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vNotasDebitoMedicos':
            validar_session();
            $action_facturacion_medicos = 29;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vCredencialesMedicosAPI':
            validar_session();
            $action_facturacion_medicos = 30;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vAddCredencialesMedicos':
            validar_session();
            $action_facturacion_medicos = 31;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'AgregarCredencialesMedicos':
            validar_session();
            $action_facturacion_medicos = 32;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vModificarCredenciales':
            validar_session();
            $action_facturacion_medicos = 33;
            $id = $_GET['id'];
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'ModificarCredenciales':
            validar_session();
            $action_facturacion_medicos = 34;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'EliminarCredenciales':
            validar_session();
            $action_facturacion_medicos = 35;
            $id = $_GET['id'];
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vFacturasInvalidadasMedicos':
            validar_session();
            $action_facturacion_medicos = 36;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vReportesMedicos':
            validar_session();
            $action_facturacion_medicos = 37;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'vUsuariosFacturacion':
            validar_session();
            $action_facturacion_medicos = 38;
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        case 'ModificarAcceso':
            validar_session();
            $action_facturacion_medicos = 40;
            $id = $_POST['id_usuario'];
            $facturacion  = $_POST['facturacion'];
            require('controllers/facturacion_medicos/cFacturacionMedicos.php');
            break;
        //--------------------IMPORTAR PTE PRIVADO A INTERLAP-----------------------------
        case 'vImportarPTEPrivado':
            $action_imp_pte_priv = 1;
            validar_session();
            require('controllers/importar_pte_privado/cImportarPtePrivado.php');
            break;
        case 'insert_importar_pte_privado':
            validar_session();
            $action_imp_pte_priv = 2;
            require("controllers/importar_pte_privado/cImportarPtePrivado.php");
            break;
        //--------------------------------------------------------------------------------

        default:

            // Código por defecto

            break;

    }



//require('views/footer.php');

}

?>

 

    

    <script type="text/javascript" src="assets/js/ingreso_egreso/validar_addHoja.js"></script>

    <script type="text/javascript" src="assets/js/ingreso_egreso/validar_modHoja.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/borrarHistoria.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/validarExisteHx.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/borrarControl.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/calcularIMC.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/cargarDiagnosticoHx.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/cargarDiagnosticoHxMod.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/validar_subsecuente.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/agregarDiagnosticosHx.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/agregarDiagnosticosSubsecuente.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/cargarDatosIngreso.js"></script>

    <script type="text/javascript" src="assets/js/historia_clinica/agregarInterconsulta.js"></script>

    <script type="text/javascript" src="assets/js/signos_vitales/agregarGrupoSignos.js"></script>

    <script type="text/javascript" src="views/signos_vitales/addSigno.js"></script>



    <script type="text/javascript" src="assets/js/historia_clinica/validar_HxPrimera.js"></script>

</body>

</html>