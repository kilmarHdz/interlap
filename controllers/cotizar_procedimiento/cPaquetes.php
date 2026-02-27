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

    require_once("./models/cotizar_procedimiento/mPaquetes.php");



    $obj = new Paquetes();

    switch ($ac_paquetes) {

        case 1: //Ver Paquetes de Cirugía Preestablecidos.

            $user = $_SESSION["vsUser"];
            $rol = $_SESSION["vsRol"];
            $resultado1 = $obj->PaquetesPreestablecidosAll($conx);

            if($rol === 1 || $rol === 9){
                require("./views/cotizar_procedimiento/vListadoPaquetes.php");
            }else if($rol === 2 || $rol === 3 || $rol === 15){
                require("./views/cotizar_procedimiento/vListadoPaquetes2.php");
            }

            break;

        case 2: //Formulario para Cotización Habitual de Cirugía.

            require("./views/cotizar_procedimiento/vVerPaquete.php");

            break;

        case 3: //Vista del formulario para agregar un nuevo paquete de cirugía preestablecido.

            require("./views/cotizar_procedimiento/vAddFormPaquetePreestablecido.php");

            break;

        case 4: //Agregar información del formulario como nuevo paquete preestablecido.

            $especialidad = trim($_POST['especialidad_paquete_pre']);

            $cirugia = trim($_POST['cirugia_paquete_pre']);

            $tiempo = trim($_POST['tiempo_paquete_pre']);

            $dias = trim($_POST['dias_paquete_pre']);

            $anestesia = trim($_POST['anestesia_paquete_pre']);

            $tipo_cirugia = trim($_POST['tipo_cirugia_paquete_pre']);



            $total_meds = trim($_POST['total_meds']);

            $total_insumos = trim($_POST['total_insumos']);

            $total_equipos = trim($_POST['total_equipos']);

            $total_servicios = trim($_POST['total_servicios']);

            $total_examenes = trim($_POST['total_examenes']);

            $total_alimentos = trim($_POST['total_alimentos']);

            $precio_paquete = trim($_POST['precio_paquete_pre']);

            $condiciones = trim($_POST['condiciones_paquete_pre']);



            $cirugiafinal = $cirugia;



            $hoy = date("Y-m-d");

            $hora = date("H:i");



            $esteusuario = $_SESSION['vsUser'];



            $obj->IngresarPaquetePreestablecido($conx, $especialidad, $cirugiafinal, $tipo_cirugia, $tiempo, $dias, $anestesia, $total_meds, $total_insumos, $total_equipos, $total_servicios, $total_examenes, $total_alimentos, $precio_paquete, $condiciones);



            $resultado1 = $obj->UltimoPaquetePreestablecido($conx);

            while ($datos = $resultado1->fetch_array()) {

                $id_paquete = $datos['id'];

            }



            $obj->ActualizarItemsPaquetePreestablecido($conx, $id_paquete);



            //--------------------------------------------------MEDICAMENTOS-------------------------------------------------------

            $buscar3 = "";

            $resultado2 = $obj->ObtenerMedicamentosPaquetePreestablecido($conx, $id_paquete);

            while ($datos1 = $resultado2->fetch_array()) {

                $buscar3 = $buscar3.$datos1['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //-----------------------------------------------------INSUMOS---------------------------------------------------------

            $buscar3a = "";

            $resultado3 = $obj->ObtenerInsumosPaquetePreestablecido($conx, $id_paquete);

            while ($datos1a = $resultado3->fetch_array()) {

                $buscar3a = $buscar3a.$datos1a['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //-----------------------------------------------------EQUIPOS---------------------------------------------------------

            $buscar3b = "";

            $resultado4 = $obj->ObtenerEquiposPaquetePreestablecido($conx, $id_paquete);

            while ($datos1b = $resultado4->fetch_array()) {

                $buscar3b = $buscar3b.$datos1b['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //----------------------------------------------------SERVICIOS--------------------------------------------------------

            $buscar3c = "";

            $resultado5 = $obj->ObtenerServiciosPaquetePreestablecido($conx, $id_paquete);

            while ($datos1c = $resultado5->fetch_array()) {

                $buscar3c = $buscar3c.$datos1c['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //----------------------------------------------------EXÁMENES---------------------------------------------------------

            $buscar3d = "";

            $resultado6 = $obj->ObtenerExamenesPaquetePreestablecido($conx, $id_paquete);

            while ($datos1d = $resultado6->fetch_array()) {

                $buscar3d = $buscar3d.$datos1d['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //----------------------------------------------------ALIMENTOS--------------------------------------------------------

            $buscar3e = "";

            $resultado7 = $obj->ObtenerAlimentosPaquetePreestablecido($conx, $id_paquete);

            while ($datos1e = $resultado7->fetch_array()) {

                $buscar3e = $buscar3e.$datos1e['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            try {

                $obj->ActualizarGrupoItemsPaquetePreestablecido($conx, $buscar3, $buscar3a, $buscar3b, $buscar3c, $buscar3d, $buscar3e, $id_paquete);

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Paquete Preestablecido agregado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vPaquetesPreestablecidos'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al agregar el Paquete Preestablecido.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vPaquetesPreestablecidos'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        case 5: //Borrar Paquete Preestablecido.

            $id = $_GET['id'];

            $id = (int)($id);



            try {

                mysqli_query($conx,"delete from paquetes_preestablecidos where id='$id'");

                mysqli_query($conx,"delete from med_ins_preestablecidos where id_cirugia='$id'");

    

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPaquetesPreestablecidos";

                    </script>

                REDIRECT;

                echo $redirect;

            } catch (Exception $e) {

                $redirect = <<<REDIRECT

                    <script type="text/javascript" language="javascript">

                        top.location.href="index.php?acc=vPaquetesPreestablecidos";

                    </script>

                REDIRECT;

                echo $redirect;



                $e->getMessage();

            }

            break;

        case 6: //Vista de detalles del paquete preestablecido para descargar como pdf.

            require("./views/cotizar_procedimiento/vPaquete_PDF.php");

            break;

        case 7: //Vista de detalles del paquete preestablecido para descargar como pdf.

            require("./views/cotizar_procedimiento/vPaquete_PDF_Enfermeria.php");

            break;

        case 8: //Vista del formulario para modificar un paquete de cirugía preestablecido.

            $resultado1 = $obj->PaquetePreestablecidoID($conx, $id);

            $resdatos = $obj->CantPaquetePreestablecidoID($conx, $id);



            while($data1 = $resultado1->fetch_array()){

                $especialidad = $data1['especialidad'];

                $cirugia = $data1['cirugia'];

                $abordaje = $data1['abordaje'];

                $tiempo = $data1['tiempo'];

                $dias = $data1['dias'];

                $anestesia = $data1['anestesia'];

                $total_meds = $data1['total_meds'];

                $total_ins = $data1['total_ins'];

                $total_equi = $data1['total_equi'];

                $total_ser = $data1['total_ser'];

                $total_exa = $data1['total_exa'];

                $total_ali = $data1['total_ali'];

                $precio = $data1['precio'];

                $condiciones = $data1['condiciones'];

            }



            $estaesp = array("Cirugia General", "Ginecologia", "Cirugia Bariatrica", "Coloproctologia", "Urologia", "Ortopedia", "Neurocirugia", "Cirugia Plastica", "ORL", "Otra Especialidad");

            $time = array("", "30 min", "1 hora", "1 hora 30 min", "2 horas", "3 horas", "4 horas", "5 horas", "6 horas", "7 horas", "8 horas");

            $est = array("", "Ambulatorio", "1 dia", "2 dias", "3 dias", "4 dias", "5 dias", "6 dias", "7 dias");

            $anes = array("", "Anestesia local", "Raquidea", "Epidural", "General intravenosa", "General con gas", "Otro tipo");

            $abor = array("", "Abierta", "Laparoscopica Basica", "Laparoscopica Avanzada", "Artroscopia", "Endoscopica Urologia/ORL");



            require("./views/cotizar_procedimiento/vFormModPaquetePres.php");

            break;

        case 9: //Actualizar paquete preestablecido.

            $id = trim($_POST['id_paquete_pre']);

            $especialidad = trim($_POST['especialidad_paquete_mod']);

            $cirugia = trim($_POST['cirugia_paquete_mod']);

            $tiempo = trim($_POST['tiempo_paquete_mod']);

            $dias = trim($_POST['dias_paquete_mod']);

            $anestesia = trim($_POST['anestesia_paquete_mod']);

            $tipo_cirugia = trim($_POST['tipo_cirugia_paquete_mod']);



            $total_meds = trim($_POST['total_meds']);

            $total_insumos = trim($_POST['total_insumos']);

            $total_equipos = trim($_POST['total_equipos']);

            $total_servicios = trim($_POST['total_servicios']);

            $total_examenes = trim($_POST['total_examenes']);

            $total_alimentos = trim($_POST['total_alimentos']);

            $precio_paquete = trim($_POST['precio_paquete_mod']);

            $condiciones = trim($_POST['condiciones_paquete_mod']);



            $cirugiafinal = $cirugia;



            $hoy = date("Y-m-d");

            $hora = date("H:i");



            $esteusuario = $_SESSION['vsUser'];



            $obj->ActualizarPaquetePreestablecidoID($conx, $especialidad, $cirugia, $tipo_cirugia, $tiempo, $dias, $anestesia, $total_meds, $total_insumos, $total_equipos, $total_servicios, $total_examenes, $total_alimentos, $precio_paquete, $condiciones, $id);





            //--------------------------------------------------MEDICAMENTOS-------------------------------------------------------

            $buscar3 = "";

            $resultado2 = $obj->ObtenerMedicamentosPaquetePreestablecido($conx, $id);

            while ($datos1 = $resultado2->fetch_array()) {

                $buscar3 = $buscar3.$datos1['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //-----------------------------------------------------INSUMOS---------------------------------------------------------

            $buscar3a = "";

            $resultado3 = $obj->ObtenerInsumosPaquetePreestablecido($conx, $id);

            while ($datos1a = $resultado3->fetch_array()) {

                $buscar3a = $buscar3a.$datos1a['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //-----------------------------------------------------EQUIPOS---------------------------------------------------------

            $buscar3b = "";

            $resultado4 = $obj->ObtenerEquiposPaquetePreestablecido($conx, $id);

            while ($datos1b = $resultado4->fetch_array()) {

                $buscar3b = $buscar3b.$datos1b['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //----------------------------------------------------SERVICIOS--------------------------------------------------------

            $buscar3c = "";

            $resultado5 = $obj->ObtenerServiciosPaquetePreestablecido($conx, $id);

            while ($datos1c = $resultado5->fetch_array()) {

                $buscar3c = $buscar3c.$datos1c['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //----------------------------------------------------EXÁMENES---------------------------------------------------------

            $buscar3d = "";

            $resultado6 = $obj->ObtenerExamenesPaquetePreestablecido($conx, $id);

            while ($datos1d = $resultado6->fetch_array()) {

                $buscar3d = $buscar3d.$datos1d['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            //----------------------------------------------------ALIMENTOS--------------------------------------------------------

            $buscar3e = "";

            $resultado7 = $obj->ObtenerAlimentosPaquetePreestablecido($conx, $id);

            while ($datos1e = $resultado7->fetch_array()) {

                $buscar3e = $buscar3e.$datos1e['nombre']." - ";

            }

            //---------------------------------------------------------------------------------------------------------------------



            try {

                $obj->ActualizarGrupoItemsPaquetePreestablecido($conx, $buscar3, $buscar3a, $buscar3b, $buscar3c, $buscar3d, $buscar3e, $id);

                

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Paquete Preestablecido modificado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vPaquetesPreestablecidos'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al modificar el Paquete Preestablecido.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vPaquetesPreestablecidos'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;
            
        case 10: //Vista de detalles del paquete preestablecido para descargar como pdf v2.

            require("./views/cotizar_procedimiento/vPaquete_PDF2.php");

            break;

        default:

            # code...

            break;

    }

?>