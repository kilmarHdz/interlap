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

    require_once("./models/cotizar_procedimiento/mCotizacion.php");



    $obj = new Cotizacion();

    switch ($ac_pedir_cotizacion) {

        case 1: //Ver Terminos y Condiciones para aceptar antes de realizar una cotización.

            $rol = $_SESSION["vsRol"];

            if($rol === 1 || $rol === 2 || $rol === 9 || $rol === 10 || $rol === 15){ //Roles Gerencial y Administrador.

                require("./views/cotizar_procedimiento/vTerminos_Admins.php");

            }else{ //Rol Enfermeria.

                require("./views/cotizar_procedimiento/vTerminos_NoAdmins.php");

            }

            break;

        case 2: //Formulario para Cotización Habitual de Cirugía.

            $rol = $_SESSION["vsRol"];
            $user = $_SESSION["vsUser"];
            $medico_asoc = $_SESSION["vsIdMedico"];

            if(($rol === 1 || $rol === 9 || $rol === 10) || ($rol == 2 && ($user == "jcruz" || $user == "jortega" || $user == "gfunes" || $user == "rurquilla"))){ //Rol Gerencial.

                require("./views/cotizar_procedimiento/vFormAddCotizacionHabitual.php");

            }else if($rol == 2 || $rol == 3 || $rol === 15){ //Rol Administrador y Enfermería.

                require("./views/cotizar_procedimiento/vFormAddCotizacionHabitual2.php");

            }else if($rol == 5 || $rol == 6){ //Rol Médico.

                require("./views/cotizar_procedimiento/vFormAddCotizacionHabitual3.php");

            }else if($rol == 11 && ($medico_asoc == 0 || $medico_asoc == "")){
                require("./views/cotizar_procedimiento/vFormAddCotizacionHabitual4.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $medico_asoc);
                while ($data = $resultado9->fetch_array()) {
                    $user = $data['login'];
                }
                
                $id_medico = $medico_asoc;

                require("./views/cotizar_procedimiento/vFormAddCotizacionHabitual5.php");
            }

            break;

        case 3: //Agregar la información del formulario Cotización Habitual de Cirugía en la Base de Datos.
            $cirugia = trim($_POST['cirugia_cot']);
            $tipo_cirugia = trim($_POST['tipo_cirugia_cot']);
            $paquete = trim($_POST['paquete_cot']);
            $tiempo = trim($_POST['tiempo_cot']);
            $dias = trim($_POST['dias_cot']);
            $anestesia = trim($_POST['anestesia_cot']);
            $edad = trim($_POST['edad_cot']);
            $info = trim($_POST['info_cot']);
            $nombre_medico = trim($_POST['medico_asignado']);

            $e1a = isset($_POST['e1']) ? $_POST['e1'] : '';
            $e2a = isset($_POST['e2']) ? $_POST['e2'] : '';
            $e3a = isset($_POST['e3']) ? $_POST['e3'] : '';
            $e4a = isset($_POST['e4']) ? $_POST['e4'] : '';
            $e5a = isset($_POST['e5']) ? $_POST['e5'] : '';
            $e6a = isset($_POST['e6']) ? $_POST['e6'] : '';
            $e7a = isset($_POST['e7']) ? $_POST['e7'] : '';

            $c1a = isset($_POST['c1']) ? $_POST['c1'] : '';
            $c2a = isset($_POST['c2']) ? $_POST['c2'] : '';
            $c3a = isset($_POST['c3']) ? $_POST['c3'] : '';
            $c4a = isset($_POST['c4']) ? $_POST['c4'] : '';

            $d1a = isset($_POST['d1']) ? $_POST['d1'] : '';
            $d2a = isset($_POST['d2']) ? $_POST['d2'] : '';
            $d3a = isset($_POST['d3']) ? $_POST['d3'] : '';
            $d4a = isset($_POST['d4']) ? $_POST['d4'] : '';
            $d5a = isset($_POST['d5']) ? $_POST['d5'] : '';

            $area = trim($_POST['area_cot']);

            $enfermedades = "$e1a - $e2a - $e3a - $e4a - $e5a - $e6a - $e7a";
            $equipo_coagulacion = "$c1a - $c2a - $c3a - $c4a";
            $otro_equipo = "$d1a - $d2a - $d3a - $d4a - $d5a";
            $cirugiafinal = $cirugia;

            function unresmas($queryfull){
                $estaquery = $queryfull;
                while($esteresultado = mysqli_fetch_array($estaquery)){
                    $resultado = $esteresultado[0];
                }

                return $resultado;
            }

            if($nombre_medico == "" || $nombre_medico == "Ninguno"){
                $medico = "Ninguno";
            }else{
                $resultado1 = $obj->ObtenerDatosMedico($conx, $nombre_medico);
                while ($datos1 = $resultado1->fetch_array()) {
                    $medico = $datos1['login'];
                }
            }

            date_default_timezone_set('America/El_Salvador');
            $hoy = date("Y-m-d");
            $hora = date("H:i:s");

            $esteusuario = $_SESSION['vsUser'];
            $agregado_por = $esteusuario;

            if($medico != "Ninguno"){
                $obj->IngresarCotizacionConMedico($conx, $cirugiafinal, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $enfermedades, $equipo_coagulacion, $otro_equipo, $area, $info, $hoy, $hora, $medico, $agregado_por);
            }else{
                $obj->IngresarCotizacionSinMedico($conx, $cirugiafinal, $tipo_cirugia, $paquete, $tiempo, $dias, $anestesia, $edad, $enfermedades, $equipo_coagulacion, $otro_equipo, $area, $info, $hoy, $hora, $esteusuario, $agregado_por);
            }

            $resultado2 = $obj->ObtenerUltimaCotizacionAgregada($conx);
            while ($datos = $resultado2->fetch_array()) {
                $insumos3 = $datos['id'];
                $tipo2 = $datos['tipo_cirugia'];
                $paquete2 = $datos['paquete'];
                $tiempo2 = $datos['tiempo'];
                $dias2 = $datos['dias'];
                $anestesia2 = $datos['anestesia'];
                $edad2 = $datos['edad'];
                $area2 = $datos['area_utilizar'];
            }

            $obj->ActualizarItemsCotizacion($conx, $insumos3);

            $resultado3 = $obj->ObtenerInsumos($conx, $insumos3);

            $buscar = "";

            while ($datos1 = $resultado3->fetch_array()) {

                $buscar = $buscar.$datos1['nombre']." - ";

            }



            $obj->ActualizarOtrosEnCotizacion($conx, $buscar, $insumos3);



            //---------------------------------------------------------------------------------------------------------------------------------



            //REALIZAR OPERACIONES PARA OBTENER EL RANGO DE PRECIO DE LA OPERACIÓN.



            //SI SE SELECCIONA EL PAQUETE ECONOMICO

            $suma1 = 0;

            $suma4 = 0;

            $suma7 = 0;

            if($paquete2 == "Economico"){

                //-----------------------------------------Tiempo en Sala---------------------------------------------

                $resultado4 = $obj->TiempoEnSalaEconomico($conx);

                while ($cotizar_tiempo1a = $resultado4->fetch_array()) {

                    $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                    $t_eco = $cotizar_tiempo1a['economico'];



                    if($tiempo2 == $t_eco_nom){

                        $suma1 = $suma1 + (double)$t_eco;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Días de Estancia--------------------------------------------

                $resultado5 = $obj->DiasDeEstanciaEconomico($conx);

                while ($cotizar_dias1a = $resultado5->fetch_array()) {

                    $d_dias_nom = $cotizar_dias1a['estancia'];

                    $d_dias = $cotizar_dias1a['economico'];



                    if($dias2 == $d_dias_nom){

                        $suma1 = $suma1 + (double)$d_dias;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //----------------------------------Equipo de Coagulación Requerido------------------------------------

                $valor_c1a = $c1a; $valor_c2a = $c2a; $valor_c3a = $c3a; $valor_c4a = $c4a;

                $coa_arreglo = array();

                $coa_arreglo[0] = $valor_c1a;

                $coa_arreglo[1] = $valor_c2a;

                $coa_arreglo[2] = $valor_c3a;

                $coa_arreglo[3] = $valor_c4a;

                $resultado6 = $obj->EquipoCoagulacion($conx);

                while ($cotizar_coagulacion1a = $resultado6->fetch_array()) {

                    $c_coa_nom = $cotizar_coagulacion1a['nombre'];

                    $c_coa = $cotizar_coagulacion1a['economico'];



                    for ($i=0; $i < count($coa_arreglo); $i++) { 

                        if($c_coa_nom == $coa_arreglo[$i]){

                            $suma1 = $suma1 + $c_coa;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //---------------------------------------Otro Equipo Requerido-----------------------------------------

                $valor_d1a = $d1a; $valor_d2a = $d2a; $valor_d3a = $d3a; $valor_d4a = $d4a; $valor_d5a = $d5a;

                $otro_arreglo = array();

                $otro_arreglo[0] = $valor_d1a;

                $otro_arreglo[1] = $valor_d2a;

                $otro_arreglo[2] = $valor_d3a;

                $otro_arreglo[3] = $valor_d4a;

                $otro_arreglo[4] = $valor_d5a;

                $resultado7 = $obj->OtroEquipo($conx);

                while ($cotizar_otroequipo1a = $resultado7->fetch_array()) {

                    $c_otro_nom = $cotizar_otroequipo1a['equipo'];

                    $c_otro = $cotizar_otroequipo1a['economico'];



                    for ($i=0; $i < count($otro_arreglo); $i++) { 

                        if($c_otro_nom == $otro_arreglo[$i]){

                            $suma1 = $suma1 + $c_otro;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Tipo de Anestesia-------------------------------------------

                $resultado8 = $obj->TipoDeAnestesia($conx);

                while ($cotizar_anestesia1a = $resultado8->fetch_array()) {

                    $a_anes_nom = $cotizar_anestesia1a['anestesia'];

                    $a_anes = $cotizar_anestesia1a['monto'];



                    $multi1 = 0;

                    if($anestesia2 == $a_anes_nom){

                        $multi1 = $suma1 * (double)$a_anes;

                        $suma4 = $suma4 + $multi1;

                    }

                }

                //------------------------------------------Tipo de Cirugía--------------------------------------------

                $resultado9 = $obj->TipoDeCirugia($conx);

                while ($cotizar_cirugia1a = $resultado9->fetch_array()) {

                    $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                    $c_ciru = $cotizar_cirugia1a['monto'];



                    if($tipo2 == $c_ciru_nom){

                        $suma4 = $suma4 + $c_ciru;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Edad del Paciente-------------------------------------------

                $resultado10 = $obj->EdadDelPaciente($conx, 1);

                while ($cotizar_edad1a = $resultado10->fetch_array()) {

                    $e_edad_nom = $cotizar_edad1a['edad'];

                    $e_edad = $cotizar_edad1a['monto'];



                    $multi_edad = 0;

                    if($edad2 <= $e_edad_nom){

                        $multi_edad = $suma4 * $e_edad;

                        $suma4 = $suma4 + $multi_edad;

                    }

                }



                $resultado11 = $obj->EdadDelPaciente($conx, 2);

                while ($cotizar_edad2a = $resultado11->fetch_array()) {

                    $e_edad_nom2 = $cotizar_edad2a['edad'];

                    $e_edad2 = $cotizar_edad2a['monto'];



                    $multi_edad2 = 0;

                    if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                        $multi_edad2 = $suma4 * $e_edad2;

                        $suma4 = $suma4 + $multi_edad2;

                    }

                }



                $resultado12 = $obj->EdadDelPaciente($conx, 3);

                while ($cotizar_edad3a = $resultado12->fetch_array()) {

                    $e_edad_nom3 = $cotizar_edad3a['edad'];

                    $e_edad3 = $cotizar_edad3a['monto'];



                    $multi_edad3 = 0;

                    if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                        $multi_edad3 = $suma4 * $e_edad3;

                        $suma4 = $suma4 + $multi_edad3;

                    }

                }



                $resultado13 = $obj->EdadDelPaciente($conx, 4);

                while ($cotizar_edad4a = $resultado13->fetch_array()) {

                    $e_edad_nom4 = $cotizar_edad4a['edad'];

                    $e_edad4 = $cotizar_edad4a['monto'];



                    $multi_edad4 = 0;

                    if($edad2 >= $e_edad_nom4){

                        $multi_edad4 = $suma4 * $e_edad4;

                        $suma4 = $suma4 + $multi_edad4;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //---------------------------------------------Enfermedades--------------------------------------------

                $valor_e1a = $e1a; $valor_e2a = $e2a; $valor_e3a = $e3a; $valor_e4a = $e4a; $valor_e5a = $e5a; $valor_e6a = $e6a; $valor_e7a = $e7a;

                $enfer_arreglo = array();

                $enfer_arreglo[0] = $valor_e1a;

                $enfer_arreglo[1] = $valor_e2a;

                $enfer_arreglo[2] = $valor_e3a;

                $enfer_arreglo[3] = $valor_e4a;

                $enfer_arreglo[4] = $valor_e5a;

                $enfer_arreglo[5] = $valor_e6a;

                $enfer_arreglo[6] = $valor_e7a;

                $resultado14 = $obj->Enfermedades($conx);

                while ($cotizar_enfermedad1a = $resultado14->fetch_array()) {

                    $e_enfer_nom = $cotizar_enfermedad1a['nombre'];

                    $e_enfer = $cotizar_enfermedad1a['monto'];



                    $multi_enfer = 0;

                    for ($i=0; $i < count($enfer_arreglo); $i++) { 

                        if($e_enfer_nom == $enfer_arreglo[$i]){

                            $multi_enfer = $suma4 * (double)$e_enfer;

                            $suma4 = $suma4 + $multi_enfer;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Área a Utilizar---------------------------------------------

                $resultado15 = $obj->AreaUtilizar($conx);

                while ($cotizar_area1a = $resultado15->fetch_array()) {

                    $c_area_nom = $cotizar_area1a['area'];

                    $c_area = $cotizar_area1a['monto'];



                    $multi_area = 0;

                    if($area2 == $c_area_nom){

                        $multi_area = $suma4 * $c_area;

                        $suma7 = $suma7 + $multi_area;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                $resultado16 = $obj->ObtenerInsumosDeCotizacion($conx, $insumos3);

                $total_insumos = 0;

                while ($datos_table = $resultado16->fetch_array()) {             

                    $precio = $datos_table['precio'];

                    $cantidad = $datos_table['cantidad'];

                    $subtotal = $precio * $cantidad;

                            

                    $total_insumos += $subtotal;

                }

                $suma7a = number_format($suma7,2,'.','');

                //--------------------------------------------------------------------------------------------------------

                $monto = $suma7a + $total_insumos;

                $monto_a = number_format($monto,2,'.','');

                //--------------------------------------------------------------------------------------------------------

                //Obtener el 10%

                $des10 = $monto_a * 0.1;

                //Restar el 10%

                $v1 = $monto_a - $des10;

                $v1a = number_format($v1,2,'.','');

                //--------------------------------------------------------------------------------------------------------

                //Obtener el 10%

                $sum10 = $monto_a * 0.1;

                //Sumar el 10%

                $v2 = $monto_a + $sum10;

                $v2a = number_format($v2,2,'.','');

                //--------------------------------------------------------------------------------------------------------

                if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                    $monto2 = "Costo por Determinar"." a ".$total_insumos;

                }else{

                    $monto2 = $v1a." a ".$v2a;

                }

                $obj->ActualizarMontoDeCotizacion($conx, $monto2, $insumos3);

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Mandar el Correo--------------------------------------------

                if($medico == "Ninguno"){

                    if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado17 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado17->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado18->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: El Presupuesto de su procedimiento, debe ser calculado por un ejecutivo de Atención al Médico, por favor ponerse en contacto al 2526-8100 o puede escribirnos al correo (gerencia@intercirugia.com).<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado17 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado17->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado18->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: Desde $v1a Hasta $v2a dólares de los Estados Unidos.<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                }else{

                    if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                        //$correo = "select * from medicos where login='$medico'";

                        $resultado17 = $obj->ObtenerDatosMedico2($conx, $medico);

                        //$correo2 = mysqli_query($conx,$correo);

                        $data = $resultado17->fetch_array();

                        $email_medico = $data['email'];

                        $nombre_medico = $data['nombre'];



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                //$prueba = mysqli_query($conx,"select * from cotizar_insumos where id_cotizar='$insumos3' and tipo in ('insumo','medicamento')");

                                $resultado18 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado18->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                //$prueba_a = mysqli_query($conx,"select * from cotizar_insumos where id_cotizar='$insumos3' and tipo in ('examen')");

                                $resultado19 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado19->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: El Presupuesto de su procedimiento, debe ser calculado por un ejecutivo de Atención al Médico, por favor ponerse en contacto al 2526-8100 o puede escribirnos al correo (gerencia@intercirugia.com).<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        //$to = $email_medico;

                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{

                        $resultado17 = $obj->ObtenerDatosMedico2($conx, $medico);

                        $data = $resultado17->fetch_array();

                        $email_medico = $data['email'];

                        $nombre_medico = $data['nombre'];



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado18->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado19 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado19->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: Desde $v1a Hasta $v2a dólares de los Estados Unidos.<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        //$to = $email_medico;

                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                }



                //-----------------------------------------------------------------------------------------------------

            }

            //FIN DEL PAQUETE ECONOMICO



            //---------------------------------------------------------------------------------------------------------------------------------



            //SI SE SELECCIONA EL PAQUETE ESTANDAR

            $suma2 = 0;

            $suma5 = 0;

            $suma8 = 0;

            if($paquete2 == "Estandar"){

                //-----------------------------------------Tiempo en Sala---------------------------------------------

                $resultado4 = $obj->TiempoEnSalaEstandar($conx);

                while ($cotizar_tiempo1a = $resultado4->fetch_array()) {

                    $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                    $t_eco = $cotizar_tiempo1a['estandar'];



                    if($tiempo2 == $t_eco_nom){

                        $suma2 = $suma2 + (double)$t_eco;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Días de Estancia--------------------------------------------

                $resultado5 = $obj->DiasDeEstanciaEstandar($conx);

                while ($cotizar_dias1a = $resultado5->fetch_array()) {

                    $d_dias_nom = $cotizar_dias1a['estancia'];

                    $d_dias = $cotizar_dias1a['estandar'];



                    if($dias2 == $d_dias_nom){

                        $suma2 = $suma2 + (double)$d_dias;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //----------------------------------Equipo de Coagulación Requerido------------------------------------

                $valor_c1a = $c1a; $valor_c2a = $c2a; $valor_c3a = $c3a; $valor_c4a = $c4a;

                $coa_arreglo = array();

                $coa_arreglo[0] = $valor_c1a;

                $coa_arreglo[1] = $valor_c2a;

                $coa_arreglo[2] = $valor_c3a;

                $coa_arreglo[3] = $valor_c4a;

                $resultado6 = $obj->EquipoCoagulacion($conx);

                while ($cotizar_coagulacion1a = $resultado6->fetch_array()) {

                    $c_coa_nom = $cotizar_coagulacion1a['nombre'];

                    $c_coa = $cotizar_coagulacion1a['estandar'];



                    for ($i=0; $i < count($coa_arreglo); $i++) { 

                        if($c_coa_nom == $coa_arreglo[$i]){

                            $suma2 = $suma2 + $c_coa;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //---------------------------------------Otro Equipo Requerido-----------------------------------------

                $valor_d1a = $d1a; $valor_d2a = $d2a; $valor_d3a = $d3a; $valor_d4a = $d4a; $valor_d5a = $d5a;

                $otro_arreglo = array();

                $otro_arreglo[0] = $valor_d1a;

                $otro_arreglo[1] = $valor_d2a;

                $otro_arreglo[2] = $valor_d3a;

                $otro_arreglo[3] = $valor_d4a;

                $otro_arreglo[4] = $valor_d5a;

                $resultado7 = $obj->OtroEquipo($conx);

                while ($cotizar_otroequipo1a = $resultado7->fetch_array()) {

                    $c_otro_nom = $cotizar_otroequipo1a['equipo'];

                    $c_otro = $cotizar_otroequipo1a['estandar'];



                    for ($i=0; $i < count($otro_arreglo); $i++) { 

                        if($c_otro_nom == $otro_arreglo[$i]){

                            $suma2 = $suma2 + $c_otro;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Tipo de Anestesia-------------------------------------------

                $resultado8 = $obj->TipoDeAnestesia($conx);

                while ($cotizar_anestesia1a = $resultado8->fetch_array()) {

                    $a_anes_nom = $cotizar_anestesia1a['anestesia'];

                    $a_anes = $cotizar_anestesia1a['monto'];



                    $multi1 = 0;

                    if($anestesia2 == $a_anes_nom){

                        $multi1 = $suma2 * (double)$a_anes;

                        $suma5 = $suma5 + $multi1;

                    }

                }

                //------------------------------------------Tipo de Cirugía--------------------------------------------

                $resultado9 = $obj->TipoDeCirugia($conx);

                while ($cotizar_cirugia1a = $resultado9->fetch_array()) {

                    $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                    $c_ciru = $cotizar_cirugia1a['monto'];



                    if($tipo2 == $c_ciru_nom){

                        $suma5 = $suma5 + $c_ciru;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Edad del Paciente-------------------------------------------

                $resultado10 = $obj->EdadDelPaciente($conx, 1);

                while ($cotizar_edad1a = $resultado10->fetch_array()) {

                    $e_edad_nom = $cotizar_edad1a['edad'];

                    $e_edad = $cotizar_edad1a['monto'];



                    $multi_edad = 0;

                    if($edad2 <= $e_edad_nom){

                        $multi_edad = $suma5 * $e_edad;

                        $suma5 = $suma5 + $multi_edad;

                    }

                }



                $resultado11 = $obj->EdadDelPaciente($conx, 2);

                while ($cotizar_edad2a = $resultado11->fetch_array()) {

                    $e_edad_nom2 = $cotizar_edad2a['edad'];

                    $e_edad2 = $cotizar_edad2a['monto'];



                    $multi_edad2 = 0;

                    if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                        $multi_edad2 = $suma5 * $e_edad2;

                        $suma5 = $suma5 + $multi_edad2;

                    }

                }



                $resultado12 = $obj->EdadDelPaciente($conx, 3);

                while ($cotizar_edad3a = $resultado12->fetch_array()) {

                    $e_edad_nom3 = $cotizar_edad3a['edad'];

                    $e_edad3 = $cotizar_edad3a['monto'];



                    $multi_edad3 = 0;

                    if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                        $multi_edad3 = ($suma5 * $e_edad3);

                        $suma5 = $suma5 + $multi_edad3;

                    }

                }



                $resultado13 = $obj->EdadDelPaciente($conx, 4);

                while ($cotizar_edad4a = $resultado13->fetch_array()) {

                    $e_edad_nom4 = $cotizar_edad4a['edad'];

                    $e_edad4 = $cotizar_edad4a['monto'];



                    $multi_edad4 = 0;

                    if($edad2 >= $e_edad_nom4){

                        $multi_edad4 = $suma5 * $e_edad4;

                        $suma5 = $suma5 + $multi_edad4;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //---------------------------------------------Enfermedades--------------------------------------------

                $valor_e1a = $e1a; $valor_e2a = $e2a; $valor_e3a = $e3a; $valor_e4a = $e4a; $valor_e5a = $e5a; $valor_e6a = $e6a; $valor_e7a = $e7a;

                $enfer_arreglo = array();

                $enfer_arreglo[0] = $valor_e1a;

                $enfer_arreglo[1] = $valor_e2a;

                $enfer_arreglo[2] = $valor_e3a;

                $enfer_arreglo[3] = $valor_e4a;

                $enfer_arreglo[4] = $valor_e5a;

                $enfer_arreglo[5] = $valor_e6a;

                $enfer_arreglo[6] = $valor_e7a;

                $resultado14 = $obj->Enfermedades($conx);

                while ($cotizar_enfermedad1a = $resultado14->fetch_array()) {

                    $e_enfer_nom = $cotizar_enfermedad1a['nombre'];

                    $e_enfer = $cotizar_enfermedad1a['monto'];



                    $multi_enfer = 0;

                    for ($i=0; $i < count($enfer_arreglo); $i++) { 

                        if($e_enfer_nom == $enfer_arreglo[$i]){

                            $multi_enfer = $suma5 * (double)$e_enfer;

                            $suma5 = $suma5 + $multi_enfer;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Área a Utilizar---------------------------------------------

                $resultado15 = $obj->AreaUtilizar($conx);

                while ($cotizar_area1a = $resultado15->fetch_array()) {

                    $c_area_nom = $cotizar_area1a['area'];

                    $c_area = $cotizar_area1a['monto'];



                    $multi_area = 0;

                    if($area2 == $c_area_nom){

                        $multi_area = $suma5 * $c_area;

                        $suma8 = $suma8 + $multi_area;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------------------------------------------------------------------

                $resultado16 = $obj->ObtenerInsumosDeCotizacion($conx, $insumos3);

                $total_insumos = 0;

                while ($datos_table = $resultado16->fetch_array()) {             

                    $precio = $datos_table['precio'];

                    $cantidad = $datos_table['cantidad'];

                    $subtotal = $precio * $cantidad;

                            

                    $total_insumos += $subtotal;

                }

                $suma8a = number_format($suma8,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                $monto = $suma8a + $total_insumos;

                $monto_b = number_format($monto,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                //Obtener el 10%.

                $des10b = $monto_b * 0.1;

                //Restar el 10%

                $v3 = $monto_b - $des10b;

                $v3a = number_format($v3,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                //Obtener el 10%.

                $sum10b = $monto_b * 0.1;

                //Sumar el 10%.

                $v4 = $monto_b + $sum10b;

                $v4a = number_format($v4,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                    $monto2 = "Costo por Determinar"." a ".$total_insumos;

                }else{

                    $monto2 = $v3a." a ".$v4a;

                }

                $obj->ActualizarMontoDeCotizacion($conx, $monto2, $insumos3);

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Mandar el Correo--------------------------------------------

                if($medico == "Ninguno"){

                    if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado17 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado17->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado18->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: El Presupuesto de su procedimiento, debe ser calculado por un ejecutivo de Atención al Médico, por favor ponerse en contacto al 2526-8100 o puede escribirnos al correo (gerencia@intercirugia.com).<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado17 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado17->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado18->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: Desde $v3a Hasta $v4a dólares de los Estados Unidos.<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                }else{

                    if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                        $resultado17 = $obj->ObtenerDatosMedico2($conx, $medico);

                        $data = $resultado17->fetch_array();

                        $email_medico = $data['email'];

                        $nombre_medico = $data['nombre'];



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado18->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado19 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado19->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: El Presupuesto de su procedimiento, debe ser calculado por un ejecutivo de Atención al Médico, por favor ponerse en contacto al 2526-8100 o puede escribirnos al correo (gerencia@intercirugia.com).<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        //$to = $email_medico;

                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{

                        $resultado17 = $obj->ObtenerDatosMedico2($conx, $medico);

                        $data = $resultado17->fetch_array();

                        $email_medico = $data['email'];

                        $nombre_medico = $data['nombre'];



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado18->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado19 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado19->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: Desde $v3a Hasta $v4a dólares de los Estados Unidos.<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        //$to = $email_medico;

                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                }

                //-----------------------------------------------------------------------------------------------------

            }

            //FIN DEL PAQUETE ESTANDAR



            //---------------------------------------------------------------------------------------------------------------------------------



            //SI SE SELECCIONA EL PAQUETE PREMIUM

            $suma3 = 0;

            $suma6 = 0;

            $suma9 = 0;

            if($paquete2 == "Premium"){

                //-----------------------------------------Tiempo en Sala---------------------------------------------

                $resultado4 = $obj->TiempoEnSalaVip($conx);

                while ($cotizar_tiempo1a = $resultado4->fetch_array()) {

                    $t_eco_nom = $cotizar_tiempo1a['tiempo'];

                    $t_eco = $cotizar_tiempo1a['premium'];



                    if($tiempo2 == $t_eco_nom){

                        $suma3 = $suma3 + (double)$t_eco;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Días de Estancia--------------------------------------------

                $resultado5 = $obj->DiasDeEstanciaVip($conx);

                while ($cotizar_dias1a = $resultado5->fetch_array()) {

                    $d_dias_nom = $cotizar_dias1a['estancia'];

                    $d_dias = $cotizar_dias1a['premium'];



                    if($dias2 == $d_dias_nom){

                        $suma3 = $suma3 + (double)$d_dias;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //----------------------------------Equipo de Coagulación Requerido------------------------------------

                $valor_c1a = $c1a; $valor_c2a = $c2a; $valor_c3a = $c3a; $valor_c4a = $c4a;

                $coa_arreglo = array();

                $coa_arreglo[0] = $valor_c1a;

                $coa_arreglo[1] = $valor_c2a;

                $coa_arreglo[2] = $valor_c3a;

                $coa_arreglo[3] = $valor_c4a;

                $resultado6 = $obj->EquipoCoagulacion($conx);

                while ($cotizar_coagulacion1a = $resultado6->fetch_array()) {

                    $c_coa_nom = $cotizar_coagulacion1a['nombre'];

                    $c_coa = $cotizar_coagulacion1a['premium'];



                    for ($i=0; $i < count($coa_arreglo); $i++) { 

                        if($c_coa_nom == $coa_arreglo[$i]){

                            $suma3 = $suma3 + $c_coa;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //---------------------------------------Otro Equipo Requerido-----------------------------------------

                $valor_d1a = $d1a; $valor_d2a = $d2a; $valor_d3a = $d3a; $valor_d4a = $d4a; $valor_d5a = $d5a;

                $otro_arreglo = array();

                $otro_arreglo[0] = $valor_d1a;

                $otro_arreglo[1] = $valor_d2a;

                $otro_arreglo[2] = $valor_d3a;

                $otro_arreglo[3] = $valor_d4a;

                $otro_arreglo[4] = $valor_d5a;

                $resultado7 = $obj->OtroEquipo($conx);

                while ($cotizar_otroequipo1a = $resultado7->fetch_array()) {

                    $c_otro_nom = $cotizar_otroequipo1a['equipo'];

                    $c_otro = $cotizar_otroequipo1a['premium'];



                    for ($i=0; $i < count($otro_arreglo); $i++) { 

                        if($c_otro_nom == $otro_arreglo[$i]){

                            $suma3 = $suma3 + $c_otro;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Tipo de Anestesia-------------------------------------------

                $resultado8 = $obj->TipoDeAnestesia($conx);

                while ($cotizar_anestesia1a = $resultado8->fetch_array()) {

                    $a_anes_nom = $cotizar_anestesia1a['anestesia'];

                    $a_anes = $cotizar_anestesia1a['monto'];



                    $multi1 = 0;

                    if($anestesia2 == $a_anes_nom){

                        $multi1 = $suma3 * (double)$a_anes;

                        $suma6 = $suma6 + $multi1;

                    }

                }

                //------------------------------------------Tipo de Cirugía--------------------------------------------

                $resultado9 = $obj->TipoDeCirugia($conx);

                while ($cotizar_cirugia1a = $resultado9->fetch_array()) {

                    $c_ciru_nom = $cotizar_cirugia1a['tipo'];

                    $c_ciru = $cotizar_cirugia1a['monto'];



                    if($tipo2 == $c_ciru_nom){

                        $suma6 = $suma6 + $c_ciru;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Edad del Paciente-------------------------------------------

                $resultado10 = $obj->EdadDelPaciente($conx, 1);

                while ($cotizar_edad1a = $resultado10->fetch_array()) {

                    $e_edad_nom = $cotizar_edad1a['edad'];

                    $e_edad = $cotizar_edad1a['monto'];



                    $multi_edad = 0;

                    if($edad2 <= $e_edad_nom){

                        $multi_edad = $suma6 * $e_edad;

                        $suma6 = $suma6 + $multi_edad;

                    }

                }



                $resultado11 = $obj->EdadDelPaciente($conx, 2);

                while ($cotizar_edad2a = $resultado11->fetch_array()) {

                    $e_edad_nom2 = $cotizar_edad2a['edad'];

                    $e_edad2 = $cotizar_edad2a['monto'];



                    $multi_edad2 = 0;

                    if($edad2 >= 61 && $edad2 <= $e_edad_nom2){

                        $multi_edad2 = $suma6 * $e_edad2;

                        $suma6 = $suma6 + $multi_edad2;

                    }

                }



                $resultado12 = $obj->EdadDelPaciente($conx, 3);

                while ($cotizar_edad3a = $resultado12->fetch_array()) {

                    $e_edad_nom3 = $cotizar_edad3a['edad'];

                    $e_edad3 = $cotizar_edad3a['monto'];



                    $multi_edad3 = 0;

                    if($edad2 >= 71 && $edad2 <= $e_edad_nom3){

                        $multi_edad3 = $suma6 * $e_edad3;

                        $suma6 = $suma6 + $multi_edad3;

                    }

                }



                $resultado13 = $obj->EdadDelPaciente($conx, 4);

                while ($cotizar_edad4a = $resultado13->fetch_array()) {

                    $e_edad_nom4 = $cotizar_edad4a['edad'];

                    $e_edad4 = $cotizar_edad4a['monto'];



                    $multi_edad4 = 0;

                    if($edad2 >= $e_edad_nom4){

                        $multi_edad4 = $suma6 * $e_edad4;

                        $suma6 = $suma6 + $multi_edad4;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //---------------------------------------------Enfermedades--------------------------------------------

                $valor_e1a = $e1a; $valor_e2a = $e2a; $valor_e3a = $e3a; $valor_e4a = $e4a; $valor_e5a = $e5a; $valor_e6a = $e6a; $valor_e7a = $e7a;

                $enfer_arreglo = array();

                $enfer_arreglo[0] = $valor_e1a;

                $enfer_arreglo[1] = $valor_e2a;

                $enfer_arreglo[2] = $valor_e3a;

                $enfer_arreglo[3] = $valor_e4a;

                $enfer_arreglo[4] = $valor_e5a;

                $enfer_arreglo[5] = $valor_e6a;

                $enfer_arreglo[6] = $valor_e7a;

                $resultado14 = $obj->Enfermedades($conx);

                while ($cotizar_enfermedad1a = $resultado14->fetch_array()) {

                    $e_enfer_nom = $cotizar_enfermedad1a['nombre'];

                    $e_enfer = $cotizar_enfermedad1a['monto'];



                    $multi_enfer = 0;

                    for ($i=0; $i < count($enfer_arreglo); $i++) { 

                        if($e_enfer_nom == $enfer_arreglo[$i]){

                            $multi_enfer = $suma6 * (double)$e_enfer;

                            $suma6 = $suma6 + $multi_enfer;

                        }

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Área a Utilizar---------------------------------------------

                $resultado15 = $obj->AreaUtilizar($conx);

                while ($cotizar_area1a = $resultado15->fetch_array()) {

                    $c_area_nom = $cotizar_area1a['area'];

                    $c_area = $cotizar_area1a['monto'];



                    $multi_area = 0;

                    if($area2 == $c_area_nom){

                        $multi_area = $suma6 * $c_area;

                        $suma9 = $suma9 + $multi_area;

                    }

                }

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------------------------------------------------------------------

                $resultado16 = $obj->ObtenerInsumosDeCotizacion($conx, $insumos3);

                $total_insumos = 0;

                while ($datos_table = $resultado16->fetch_array()) {             

                    $precio = $datos_table['precio'];

                    $cantidad = $datos_table['cantidad'];

                    $subtotal = $precio * $cantidad;

                            

                    $total_insumos += $subtotal;

                }

                $suma9a = number_format($suma9,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                $monto = $suma9a + $total_insumos;

                $monto_c = number_format($monto,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                //Obtener el 10%.

                $des10c = $monto_c * 0.1;

                //Restar el 10%.

                $v5 = $monto_c - $des10c;

                $v5a = number_format($v5,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                //Obtener el 10%.

                $sum10c = $monto_c * 0.1;

                //Sumar el 10%.

                $v6 = $monto_c + $sum10c;

                $v6a = number_format($v6,2,'.','');

                //-----------------------------------------------------------------------------------------------------

                if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                    $monto2 = "Costo por Determinar"." a ".$total_insumos;

                }else{

                    $monto2 = $v5a." a ".$v6a;

                }

                $obj->ActualizarMontoDeCotizacion($conx, $monto2, $insumos3);

                //-----------------------------------------------------------------------------------------------------

                //-----------------------------------------Mandar el Correo--------------------------------------------

                if($medico == "Ninguno"){

                    if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado17 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado17->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado18->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: El Presupuesto de su procedimiento, debe ser calculado por un ejecutivo de Atención al Médico, por favor ponerse en contacto al 2526-8100 o puede escribirnos al correo (gerencia@intercirugia.com).<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado17 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado17->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado18->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: Desde $v5a Hasta $v6a dólares de los Estados Unidos.<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                }else{

                    if(($tiempo2 == "Mas de 8 horas") || ($dias2 == "Mas de 5 dias") || ($tiempo2 == "Mas de 8 horas" && $dias2 == "Mas de 5 dias")){

                        $resultado17 = $obj->ObtenerDatosMedico2($conx, $medico);

                        $data = $resultado17->fetch_array();

                        $email_medico = $data['email'];

                        $nombre_medico = $data['nombre'];



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado18->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado19 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado19->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: El Presupuesto de su procedimiento, debe ser calculado por un ejecutivo de Atención al Médico, por favor ponerse en contacto al 2526-8100 o puede escribirnos al correo (gerencia@intercirugia.com).<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        //$to = $email_medico;

                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{

                        $resultado17 = $obj->ObtenerDatosMedico2($conx, $medico);

                        $data = $resultado17->fetch_array();

                        $email_medico = $data['email'];

                        $nombre_medico = $data['nombre'];



                        $otros2 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Antibioticos, Medicamentos o Insumos especiales requeridos

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado18 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $insumos3);

                                while ($datos_table = $resultado18->fetch_array()) { 

                        $otros2 = $otros2.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio = $datos_table['precio'];

                                    $cantidad = $datos_table['cantidad'];

                                    $id_insumo = $datos_table['id'];

                                    $nom_insumo = $datos_table['nombre'];

                                    $idinsumo = $datos_table['codigo'];

                                    $total = $precio * $cantidad;



                        $otros2 = $otros2.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros2 = $otros2.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;

                        //-----------------------------------------------------------------------------------------------------



                        $otros3 = <<<TABLA

                        <font face='arial'>

                            <table style='border: solid 1px #0387d1; width: 600px;'>

                                <tr>

                                    <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                        Hemoderivados y Exámenes

                                    </th>

                                </tr>

                                <tr>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                                    <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                                </tr>

                        TABLA;

                                $resultado19 = $obj->ObtenerExamenesCotizacion($conx, $insumos3);

                                while ($datos_table_a = $resultado19->fetch_array()) { 

                        $otros3 = $otros3.<<<TABLA2

                                <tr>

                        TABLA2;

                                    $precio_a = $datos_table_a['precio'];

                                    $cantidad_a = $datos_table_a['cantidad'];

                                    $id_insumo_a = $datos_table_a['id'];

                                    $nom_insumo_a = $datos_table_a['nombre'];

                                    $idinsumo_a = $datos_table_a['codigo'];

                                    $total_a = $precio_a * $cantidad_a;



                        $otros3 = $otros3.<<<TABLA3

                                    <td style='background-color:#95d8fb;'>$cantidad_a</td>

                                    <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                                    <td style='background-color:#95d8fb;'>$nom_insumo_a</td>



                                </tr>

                        TABLA3;		

                                }

                        $otros3 = $otros3.<<<TABLA4

                            </table>

                        </font>

                        TABLA4;



                        $mensaje = <<<MEN

                        <font face='arial'>

                        Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                        Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                        Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                        Nombre de la Cirugia: $cirugia<br />

                        Codigo de Solicitud: $insumos3<br />

                        Presupuesto Estimado: Desde $v5a Hasta $v6a dólares de los Estados Unidos.<br />

                        Tipo de Servicio: $paquete<br />

                        Área a Utilizar: $area<br />

                        Duración de Procedimiento: $tiempo<br />

                        Dias de estancia hospitalaria: $dias<br />

                        Tipo de Anestesia: $anestesia<br />

                        Abordaje: $tipo_cirugia<br />

                        Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                        Otro Equipo Requerido: $otro_equipo<br />

                        Edad del paciente: $edad años<br />

                        Enfermedades que padece: $enfermedades<br />

                        Agregar informacion: $info<br /><br />

                        Medicamentos e Insumos Especiales requeridos:<br />

                        <div align='center'>

                                $otros2

                        </div>

                        <br /><br />

                        Hemoderivados y Exámenes:<br />

                        <div align='center'>

                                $otros3

                        </div>

                        <br /><br />

                        <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                        costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                        procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                        que sean detallados en la solicitud.</p><br />



                        <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                        gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                        Reiteramos nuestros agradecimientos por su confianza.<br />

                        </font>

                        MEN;



                        //$to = $email_medico;

                        $to = "gerencia@intercirugia.com";

                        $cc = "gerencia@intercirugia.com";

                        //$to = "portillojorge@gmail.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                }

                //-----------------------------------------------------------------------------------------------------

            }

            //FIN DEL PAQUETE PREMIUM



            echo "<script>"."Swal.fire({

                icon: 'success',

                title: 'Cotización Habitual de Cirugía agregada exitosamente.',

                text: '',

                confirmButtonText: 'Aceptar',

                allowOutsideClick: false,

                allowEscapeKey: false,

                allowEnterKey: false,

                stopKeydownPropagation: false,

                showConfirmButton: false,

                html: '<br><a href='+'index.php?acc=vTerminos'+'>ACEPTAR</a>',

            })"."</script>";

            break;

        case 4: //Ver Lista de Medicamentos e Insumos incluidos en la cotización.

            require("./views/cotizar_procedimiento/vMedicamentosInsumosIncluidos.php");

            break;

        case 8: //Ver formulario para agregar una cotización con paquete preestablecido.

            $rol = $_SESSION["vsRol"];

            

            if($rol === 1 || $rol === 2 || $rol == 3 || $rol === 9 || $rol === 10 || $rol === 15){ //Roles Gerencial, Administrador y Enfermería.

                require("./views/cotizar_procedimiento/vFormAddCotizacionPaquete.php");

            }else{ //Rol Enfermeria.

                require("./views/cotizar_procedimiento/vFormAddCotizacionPaquete2.php");

            }

            break;

        case 9: //Guardar cotización de paquete preestablecido.
            $especialidad = trim($_POST['especialidad_paquete']);
            $cirugia = trim($_POST['cirugia_paquete']);
            $nombre_medico = trim($_POST['medico_asignado']);

            function unresmas($queryfull){
                $estaquery = $queryfull;
                while($esteresultado = mysqli_fetch_array($estaquery)){
                    $resultado = $esteresultado[0];
                }

                return $resultado;
            }

            $cirugiafinal = $cirugia;

            date_default_timezone_set('America/El_Salvador');
            $hoy = date("Y-m-d");
            $hora = date("H:i:s");

            $esteusuario = $_SESSION['vsUser'];
            $agregado_por = $esteusuario;

            $query = "";

            if($nombre_medico == "" || $nombre_medico == "Ninguno"){
                $medico = "Ninguno";
            }else{
                $resultado1 = $obj->ObtenerDatosMedico($conx, $nombre_medico);
                while ($datos1 = $resultado1->fetch_array()) {
                    $medico = $datos1['login'];
                }
            }

            $preestablecidos = "select * from paquetes_preestablecidos";
            $preestablecidos2 = mysqli_query($conx,$preestablecidos);
            while($info = mysqli_fetch_array($preestablecidos2)){
                $id_pre = $info['id'];
                $esp = $info['especialidad'];
                $cir = $info['cirugia'];
                $abordaje = $info['abordaje'];
                $tiempo = $info['tiempo'];
                $dias = $info['dias'];
                $anestesia = $info['anestesia'];
                $medicamentos = $info['medicamentos'];
                $insumos = $info['insumos'];
                $equipos = $info['equipos'];
                $servicios = $info['servicios'];
                $examenes = $info['examenes'];
                $alimentos = $info['alimentos'];
                $precio = $info['precio'];
                $condiciones = $info['condiciones'];

                if($esp == $especialidad && $cir == $cirugia){
                    if($medico == "Ninguno"){
                        $otros = $medicamentos." - ".$insumos." - ".$equipos." - ".$servicios." - ".$examenes." - ".$alimentos;

                        $agregar = "insert into cotizar (especialidad,cirugia,tipo_cirugia,paquete,tiempo,dias,anestesia,edad,otros,info,fecha,hora,usuario,enfermedades,equipo_coagulacion,otro_equipo,area_utilizar,monto,agregado_por) values ('$especialidad','$cirugia','$abordaje','Economico','$tiempo','$dias','$anestesia','','$otros','$condiciones','$hoy','$hora','$esteusuario','','','','Quirofano','$precio','$agregado_por')";
                        $query = mysqli_query($conx,$agregar) or die ("No se pudo");

                        $insumos = "select * from cotizar where id = (select MAX(id) from cotizar)";
                        $insumos2 = mysqli_query($conx,$insumos);
                        while ($datos = mysqli_fetch_array($insumos2)) {
                            $insumos3 = $datos['id'];
                        }

                        $estemedico = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre, ''),  NULLIF(apellido, '')) as nombremedico from usuarios where login='$esteusuario'"),0);

                        $email_usu = unresmas(mysqli_query($conx,"select email from usuarios where login='$esteusuario'"),0);

                        $mensaje = <<<MEN
                            <font face='arial'>

                            Estimado <b>Dr./Dra. $estemedico</b><br /><br />

                            Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                            Hemos enviado esta respuesta automática desde nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                            Nombre de la Cirugia: $cirugia<br />

                            Codigo de Solicitud: $insumos3<br />

                            Presupuesto Estimado: $precio dólares de los Estados Unidos.<br />

                            Tipo de Servicio: ECONOMICO PREESTABLECIDO<br />

                            Duración de Procedimiento: $tiempo<br />

                            Dias de estancia hospitalaria: $dias<br />

                            Tipo de Anestesia: $anestesia<br />

                            Abordaje: $abordaje<br />

                            Condiciones: $condiciones<br />

                            <br /><br />



                            <p>Tenga en cuenta que este presupuesto esta sujeto ESTRICTAMENTE a utilizar únicamente los medicamentos, insumos, equipos médicos detallados que puede revisar en el sistema, en el menú de la izquierda, en el apartado de Cotizar Procedimiento/Ver Solicitudes.</p>

                            <br />



                            <a href='https://www.intercirugia.com/sistema/cotizar/index.php'>Ir a Solicitudes.</a>

                            

                            <br />

                            <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                            costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                            procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                            que sean detallados en la solicitud.</p><br />



                            <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                            gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                            Reiteramos nuestros agradecimientos por su confianza en el equipo de INTERLAP.<br />

                            </font>

                        MEN;



                        $to = $email_usu.", ";

                        $to .= $email_usu;

                        $cc = "gerencia@intercirugia.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }else{
                        $otros = $medicamentos." - ".$insumos." - ".$equipos." - ".$servicios." - ".$examenes." - ".$alimentos;

                        $agregar = "insert into cotizar (especialidad,cirugia,tipo_cirugia,paquete,tiempo,dias,anestesia,edad,otros,info,fecha,hora,usuario,enfermedades,equipo_coagulacion,otro_equipo,area_utilizar,monto,agregado_por) values ('$especialidad','$cirugia','$abordaje','Economico','$tiempo','$dias','$anestesia','','$otros','$condiciones','$hoy','$hora','$medico','','','','Quirofano','$precio','$agregado_por')";
                        $query = mysqli_query($conx,$agregar) or die ("No se pudo");

                        $insumos = "select * from cotizar where id = (select MAX(id) from cotizar)";
                        $insumos2 = mysqli_query($conx,$insumos);
                        while ($datos = mysqli_fetch_array($insumos2)) {
                            $insumos3 = $datos['id'];
                        }

                        $correo = "select * from medicos where login='$medico'";
                        $correo2 = mysqli_query($conx,$correo);
                        $data = mysqli_fetch_array($correo2);
                        $email_medico = $data['email'];
                        $nombre_medico = $data['nombre'];

                        $mensaje = <<<MEN
                            <font face='arial'>

                            Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                            Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                            Hemos enviado esta respuesta automática desde nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                            Nombre de la Cirugia: $cirugia<br />

                            Codigo de Solicitud: $insumos3<br />

                            Presupuesto Estimado: $precio dólares de los Estados Unidos.<br />

                            Tipo de Servicio: ECONOMICO PREESTABLECIDO<br />

                            Duración de Procedimiento: $tiempo<br />

                            Dias de estancia hospitalaria: $dias<br />

                            Tipo de Anestesia: $anestesia<br />

                            Abordaje: $abordaje<br />

                            Condiciones: $condiciones<br />

                            <br /><br />



                            <p>Tenga en cuneta que este presupuesto esta sujeto ESTRICTAMENTE a utilizar únicamente los medicamentos, insumos, equipos médicos detallados que puede revisar en el sistema, en el apartado de Cotizar Procedimiento/Ver Solicitudes.</p>

                            <br />

                            



                            <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                            costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                            procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                            que sean detallados en la solicitud.</p><br />



                            <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                            gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                            Reiteramos nuestros agradecimientos por su confianza en el equipo de INTERLAP.<br />

                            </font>

                        MEN;



                        $to = $email_medico;

                        $cc = "gerencia@intercirugia.com";

                        $subject = "Solicitud de Cotizacion enviada";

                        $from = "Interlap <webmaster@intercirugia.com>";

                        $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

                    }

                    

                    echo "<script>"."Swal.fire({

                        icon: 'success',

                        title: 'Cotización Paquete Preestablecido agregada exitosamente.',

                        text: '',

                        confirmButtonText: 'Aceptar',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        allowEnterKey: false,

                        stopKeydownPropagation: false,

                        showConfirmButton: false,

                        html: '<br><a href='+'index.php?acc=vListadoCotizaciones'+'>ACEPTAR</a>',

                    })"."</script>";

                }

            }



            if($query == false){

                echo "<div class='mensajeerrorr'><b>La Cirugía elegida no posee un Paquete Preestablecido.</b></div>";

            }

            break;

        case 10: //Ver Solicitudes de Cotización.

            require("./views/cotizar_procedimiento/vVerSolicitudes.php");

            break;

        case 11: //Ver Solicitudes de Cotización.
            $rol = $_SESSION["vsRol"];
            $user = $_SESSION["vsUser"];
            $medico_asoc = $_SESSION["vsIdMedico"];

            require("./views/cotizar_procedimiento/vListadoCotizaciones.php");
            break;

        case 12: //Ver Detalles de Cotización sin Especialidad.

            require("./views/cotizar_procedimiento/vVerCotizacion1.php");

            break;

        case 13: //Ver Detalles de Cotización con Especialidad.

            require("./views/cotizar_procedimiento/vVerCotizacion2.php");

            break;

        case 14: //Eliminar Cotización.

            $id = $_GET['id'];

            $id = (int)($id);



            $obj->EliminarCotizacion($conx, $id);



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vVerSolicitudes";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 15: //Formulario para Modificar Monto de Cotización.

            require("./views/cotizar_procedimiento/vFormModMonto.php");

            break;

        case 16: //Modificar Monto de Cotización.

            $id = trim($_POST['id']);

            $id = (int)($id);



            $monto = $_POST['monto_presupuesto_dado'];



            mysqli_query($conx,"update cotizar set monto='$monto' where id='$id'");



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vVerSolicitudes";

                </script>

            REDIRECT;

            echo $redirect;

            break;

        case 17: //Enviar un correo con la cotización al médico.

            $id = $_GET['id'];

            $id = (int)($id);



            //Traer la información de la cotización para hacer el contenido del mail y luego enviarlo al médico.

            $resultado1 = $obj->ObtenerDetallesCotizacionID($conx, $id);

            while ($datos = $resultado1->fetch_array()) {

                $id_cotizacion = $datos['id'];

                $cirugia = $datos['cirugia'];

                $tipo_cirugia = $datos['tipo_cirugia'];

                $paquete = $datos['paquete'];

                $tiempo = $datos['tiempo'];

                $dias = $datos['dias'];

                $anestesia = $datos['anestesia'];

                $edad = $datos['edad'];

                $otro_equipo = $datos['otros'];

                $equipo_coagulacion = $datos['equipo_coagulacion'];

                $area = $datos['area_utilizar'];

                $enfermedades = $datos['enfermedades'];

                $info = $datos['info'];

                $usuario = $datos['usuario'];

                $monto = $datos['monto'];

            }



            $resultado2 = $obj->ObtenerDatosMedico2($conx, $usuario);

            $data = $resultado2->fetch_array();

            $email_medico = $data['email'];

            $nombre_medico = $data['nombre'];



            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------

            $otros2 = <<<TABLA

                <font face='arial'>

                    <table style='border: solid 1px #0387d1; width: 600px;'>

                        <tr>

                            <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                Antibioticos, Medicamentos o Insumos especiales requeridos

                            </th>

                        </tr>

                        <tr>

                            <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                            <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                            <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                        </tr>

            TABLA;

                        $resultado3 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $id_cotizacion);

                        while ($datos_table = $resultado3->fetch_array()) { 

            $otros2 = $otros2.<<<TABLA2

                        <tr>

            TABLA2;

                        $precio = $datos_table['precio'];

                        $cantidad = $datos_table['cantidad'];

                        $id_insumo = $datos_table['id'];

                        $nom_insumo = $datos_table['nombre'];

                        $idinsumo = $datos_table['codigo'];

                        $total = $precio * $cantidad;



            $otros2 = $otros2.<<<TABLA3

                            <td style='background-color:#95d8fb;'>$cantidad</td>

                            <td style='background-color:#95d8fb;'>$idinsumo</td>

                            <td style='background-color:#95d8fb;'>$nom_insumo</td>



                        </tr>

            TABLA3;		

                        }

            $otros2 = $otros2.<<<TABLA4

                    </table>

                </font>

            TABLA4;

            //-----------------------------------------------------------------------------------------------------



            $otros3 = <<<TABLA

                <font face='arial'>

                    <table style='border: solid 1px #0387d1; width: 600px;'>

                        <tr>

                            <th colspan='3' style='color: #ffffff; font-size:14px; background-color:#0176b5;'>

                                Hemoderivados y Exámenes

                            </th>

                        </tr>

                        <tr>

                            <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Cant</td>

                            <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Código</td>

                            <td style='color: #ffffff; font-size:14px; background-color:#0176b5;'>Nombre</td>

                        </tr>

            TABLA;

                        $resultado4 = $obj->ObtenerExamenesCotizacion($conx, $id_cotizacion);

                        while ($datos_table_a = $resultado4->fetch_array()) { 

            $otros3 = $otros3.<<<TABLA2

                        <tr>

            TABLA2;

                        $precio_a = $datos_table_a['precio'];

                        $cantidad_a = $datos_table_a['cantidad'];

                        $id_insumo_a = $datos_table_a['id'];

                        $nom_insumo_a = $datos_table_a['nombre'];

                        $idinsumo_a = $datos_table_a['codigo'];

                        $total_a = $precio_a * $cantidad_a;



            $otros3 = $otros3.<<<TABLA3

                            <td style='background-color:#95d8fb;'>$cantidad_a</td>

                            <td style='background-color:#95d8fb;'>$idinsumo_a</td>

                            <td style='background-color:#95d8fb;'>$nom_insumo_a</td>

                        </tr>

            TABLA3;		

                    }

            $otros3 = $otros3.<<<TABLA4

                    </table>

                </font>

            TABLA4;



            $mensaje = <<<MEN

                <font face='arial'>

                    Estimado <b>Dr./Dra. $nombre_medico</b><br /><br />

                    Agradecemos la confianza en nuestro equipo de trabajo, será un honor darle la mejor atención médica a su paciente, con la calidad y calidez humana que nos caracteriza.<br />

                    Hemos hecho un cálculo automático en nuestro sistema sobre los costos estimados de su cirugía, y lo detallamos a continuación.<br /><br />

                    Nombre de la Cirugia: $cirugia<br />

                    Codigo de Solicitud: $id_cotizacion<br />

                    Presupuesto Estimado: Desde $monto dólares de los Estados Unidos.<br />

                    Tipo de Servicio: $paquete<br />

                    Área a Utilizar: $area<br />

                    Duración de Procedimiento: $tiempo<br />

                    Dias de estancia hospitalaria: $dias<br />

                    Tipo de Anestesia: $anestesia<br />

                    Abordaje: $tipo_cirugia<br />

                    Equipo de Electrocirugía Requerido: $equipo_coagulacion<br />

                    Otro Equipo Requerido: $otro_equipo<br />

                    Edad del paciente: $edad años<br />

                    Enfermedades que padece: $enfermedades<br />

                    Agregar informacion: $info<br /><br />

                    Medicamentos e Insumos Especiales requeridos:<br />

                    <div align='center'>

                            $otros2

                    </div>

                    <br /><br />

                    Hemoderivados y Exámenes:<br />

                    <div align='center'>

                            $otros3

                    </div>

                    <br /><br />

                    <p>Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El

                    costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por

                    procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos

                    que sean detallados en la solicitud.</p><br />



                    <p>Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la

                    gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p><br />



                    Reiteramos nuestros agradecimientos por su confianza.<br />

                </font>

            MEN;



            $to = $email_medico;

            $cc = "gerencia@intercirugia.com";

            $subject = "Solicitud de Cotizacion enviada";

            $from = "Interlap <webmaster@intercirugia.com>";

            $mailsend = mail("$to","$subject","$mensaje","From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");

            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------------



            $obj->ActualizarEnvioMailMedico($conx, $id_cotizacion);



            $redirect = <<<REDIRECT

                <script type="text/javascript" language="javascript">

                    top.location.href="index.php?acc=vVerSolicitudes";

                </script>

            REDIRECT;

            echo $redirect;

            break;
            
        case 18: //Abrir formulario para modificar la cotización.
            $id = $_GET['id'];
            $user = $_SESSION['vsUser'];

            $resultado1 = $obj->ObtenerDetallesCotizacionID($conx, $id);
            $rescheck = $obj->CantObtenerDetallesCotizacionID($conx, $id);

            while($data = $resultado1->fetch_array()){
                $id_cotizar = $data['id'];
                $especialidad = $data['especialidad'];
                $cirugia = $data['cirugia'];
                $paquete = $data['paquete'];
                $tiempo = $data['tiempo'];
                $dias = $data['dias'];
                $anestesia = $data['anestesia'];
                $edad = $data['edad'];
                $enfermedades = $data['enfermedades'];
                $otros = $data['otros'];
                $info = $data['info'];
                $fecha = $data['fecha'];
                $usuario = $data['usuario'];
                $abordaje = $data['tipo_cirugia'];
                $otro_equipo = $data['otro_equipo'];
                $equipo_coagulacion = $data['equipo_coagulacion'];
                $area_utilizar = $data['area_utilizar'];
            }

            require("./views/cotizar_procedimiento/vFormModCotizacion.php");
            break;
            
        case 19: //Ver Detalles de Cotización con Especialidad para Enfermería.
            require("./views/cotizar_procedimiento/vVerCotizacion2_Enf.php");
            break;

        case 20: //Ver Detalles de Cotización sin Especialidad para Enfermería.
            require("./views/cotizar_procedimiento/vVerCotizacion1_Enf.php");
            break;

        default:

            # code...

            break;

    }

?>