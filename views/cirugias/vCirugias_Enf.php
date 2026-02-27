<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Cirugias</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/cirugias/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/cirugias/borrar.js"></script>
    <link rel="stylesheet" href="assets/css/general.css">
    <link rel="stylesheet" href="assets/css/cirugias/new_cirugiasIndex.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <h2 class="form-title">Vista General de Pacientes por No. de Expediente</h2>
                <div align='center'><b>Ordenadas desde la más nueva</b></div>
            </div>
            <!-- paginacion -->
            <?php

            $resgetcuestionarios = $obj->ObtenerCantidadCirugiasMed2($conx, $user);



            $RegistrosAMostrar = 100;



            if (isset($_GET['pag']) && $_GET['pag'] != "" && $_GET['pag'] != 0 && is_numeric($_GET['pag'])) {

                $numberofpagee = (int)($_GET['pag']);

                $RegistrosAEmpezar = ($numberofpagee - 1) * $RegistrosAMostrar;

                $PagAct = trim($numberofpagee);
            } else {

                $numberofpagee = 1;

                $RegistrosAEmpezar = 0;

                $PagAct = 1;
            }



            //******--------determinar las páginas---------******//



            $NroRegistros = $resgetcuestionarios;

            $PagAnt = $PagAct - 1;

            $PagSig = $PagAct + 1;

            $PagUlt = $NroRegistros / $RegistrosAMostrar;



            //verificamos residuo para ver si llevará decimales

            $Res = $NroRegistros % $RegistrosAMostrar;



            // si hay residuo usamos funcion floor para que me

            // devuelva la parte entera, SIN REDONDEAR, y le sumamos

            // una unidad para obtener la ultima pagina

            if ($Res > 0) $PagUlt = floor($PagUlt) + 1;

            //desplazamiento

            //------------------------------------------------------------------------



            // How many adjacent pages should be shown on each side?

            $adjacents = 2;

            $lpm1 = $PagUlt - 1;                        //last page minus 1



            /* 
                    
                                        Now we apply our rules and draw the pagination object. 
                    
                                        We're actually saving the code to a variable in case we want to draw it more than once.
                    
                                    */

            $pagination = "";

            if ($PagUlt > 1) {

                $pagination .= "<div class=\"pagination\" align='center'>";



                if ($PagAct == '1') {

                    $pagination .= "<span class=\"disabled\">Primera</span>";
                } else {

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=1'>Primera</a>";
                }



                //previous button

                if ($PagAct > 1)

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagAnt'><</a>";

                else

                    $pagination .= "<span class=\"disabled\"><</span>";



                //pages	

                if ($PagUlt < 7 + ($adjacents * 2))    //not enough pages to bother breaking it up

                {

                    for ($counterf = 1; $counterf <= $PagUlt; $counterf++) {

                        if ($counterf == $PagAct)

                            $pagination .= "<span class=\"current\">$counterf</span>";

                        else

                            $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                    }
                } elseif ($PagUlt > 5 + ($adjacents * 2))    //enough pages to hide some

                {

                    //close to beginning; only hide later pages

                    if ($PagAct < 1 + ($adjacents * 2)) {

                        for ($counterf = 1; $counterf < 4 + ($adjacents * 2); $counterf++) {

                            if ($counterf == $PagAct)

                                $pagination .= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                        }

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";
                    }

                    //in middle; hide some front and some back

                    elseif ($PagUlt - ($adjacents * 2) > $PagAct && $PagAct > ($adjacents * 2)) {

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        for ($counterf = $PagAct - $adjacents; $counterf <= $PagAct + $adjacents; $counterf++) {

                            if ($counterf == $PagAct)

                                $pagination .= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                        }

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";
                    }

                    //close to end; only hide early pages

                    else {

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        for ($counterf = $PagUlt - (2 + ($adjacents * 2)); $counterf <= $PagUlt; $counterf++) {

                            if ($counterf == $PagAct)

                                $pagination .= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                        }
                    }
                }



                //next button

                if ($PagAct < $counterf - 1) {

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagSig'>></a>";

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>Ultima</a>";
                } else {

                    $pagination .= "<span class=\"disabled\">></span>";

                    $pagination .= "<span class=\"disabled\">Ultima</span>";
                }



                $pagination .= "</div>\n";
            }



            echo $pagination;
            ?>
            <!-- tabla -->
            <?php
            echo "<b>Buscar:</b>";
            echo <<<ENCABEZADO
                 <div class='contenidotabla2'><table class="crud">
                    <thead>
                        <tr>
                            <th class="col-accion">Acción</th>
                            <th class="patient-col">Paciente</th>
                            <th class="col-pais">País</th>
                            <th class="surgery-col">Cirugía</th>
                            <th class="date-col">Fecha</th>
                            <th class="staff-col">Cirujano</th>
                            <th class="col-1er">1er.</th>
                            <th class="col-2o">2o.</th>
                            <th class="col-anest">Anest.</th>
                            <th class="col-enf">Enf.</th>
                            <th class="col-enf">Cir.</th>
                        </tr>
                    </thead>
                    <tbody>
            ENCABEZADO;
            $resultado = $obj->ObtenerAllCirugias($conx, $RegistrosAEmpezar, $RegistrosAMostrar);
            while ($datos = $resultado->fetch_array()) {
                $id = $datos['id'];
                $pid = $datos['pid'];

                if ($pid != 0) {
                    $resultado2 = $obj->ObtenerNombrePaciente($conx, $pid);
                    while ($datos2 = $resultado2->fetch_array()) {
                        $nombrepaciente = $datos2['nombre1'] . " " . $datos2['apellido1'];
                        $paispaciente = substr($datos2['pais'], 0, 2);
                    }
                } else {
                    $resultado3 = $obj->ObtenerNombrePaciente2($conx, $id);
                    while ($datos3 = $resultado3->fetch_array()) {
                        $nombrepaciente = $datos3['paciente'];
                    }
                    $paispaciente = "";
                }

                $fechacirugia = $datos['fechacirugia'];
                $tipodecirugia = $datos['tipodecirugia'];
                $nombre_especifico = $datos['nombre_especifico'];
                $fechayabuena = date('d-m-Y', strtotime($fechacirugia));

                $estemedico = $datos['cirujanoprincipal'];
                $esteprimero = $datos['primerayudante'];
                $estesegundo = $datos['segundoayudante'];
                $esteanestesiologo = $datos['anestesiologo'];
                $esteenfermera = $datos['enfermera'];
                $estecirculante = $datos['circulante'];
                $asesor = $datos['asesor'];

                $nameAsesor = $obj->nombreAsesor($conx, $asesor);
                if (empty($nameAsesor)) {
                    $nombre_asesor = '';
                    $apellido_asesor = '';
                } else {

                    $primerElemento = reset($nameAsesor);

                    $nombre_asesor = isset($primerElemento['nombre']) ? $primerElemento['nombre'] : '';
                    $apellido_asesor = isset($primerElemento['apellido']) ? $primerElemento['apellido'] : '';
                }

                $nombrefinalasesor = trim($nombre_asesor . ' ' . $apellido_asesor);

                $desde = $datos['desde'];
                $quirofano = $datos['quirofano'];
                if ($quirofano == "") {
                    $mostrarquirofano = "";
                } else {
                    $mostrarquirofano = "Quirófano: $quirofano";
                }

                if ($pid != 0) {
                    echo "<tr>";
                } else {
                    echo "<tr style='background-color:#eaeaea;'>";
                }
                $cotizacion1 = $obj->ObtenerDetallesCirugiaCheck($conx, $id);
                $cotizacion2 = $obj->ObtenerDetallesCirugiaCheckProgram($conx, $id);
                if ($pid != 0) {
                    echo <<<printestee
                        <td class='col-accion'>
                            <a href="index.php?acc=vVerCirugias1&id=$id" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 480 } )" />
                                <img src="./assets/images/search.png" border="0"></a> <a href='javascript:void(0);' onclick=borrar('$id','c')>
                                <img src='./assets/images/trash.png'/></a> <a href='index.php?acc=vModCirugiaConExp&id=$id'>
                                <img src='./assets/images/editmini.png'/>
                            </a>
                        </td>
                    printestee;
                } else {
                    echo <<<printestee
                        <td class='col-accion'>
                            <a href="index.php?acc=vVerCirugias2&id=$id" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 480 } )" />
                                <img src="./assets/images/search.png" border="0"></a>  <a href='javascript:void(0);' onclick=borrar('$id','s')>
                                <img src='./assets/images/trash.png'/></a> <a href='index.php?acc=vModProgramacion&id=$id'>
                                <img src='./assets/images/editmini.png'/>
                            </a>
                        </td>
                    printestee;
                }
                if ($pid != 0) {

                    echo <<<printestee
                    <td>
                        <a href='index.php?acc=exp&pid=$pid' target='_blank'>$nombrepaciente
                    printestee;
                    if ($cotizacion1 != 0) {
                        echo "<img src='./assets/images/okk.png' width='10px' height='10px' />";
                    } else {
                        echo "<img src='./assets/images/user_logout.png' width='10px' height='10px' />";
                    }
                    // echo <<<printestee

                    //     </a><span style='color:#990000;'>obtenerNombreApellido($$nombrefinalasesor)</span>

                    // </td>
                    // printestee;

                    $finalhoysi = explode(" ", $nombrefinalasesor);
                    $conteo = count($finalhoysi);
                    if ($conteo >= 3) {
                        $nombre = "$finalhoysi[0] $finalhoysi[2]";
                    } else if ($conteo == 2) {
                        $nombre = "$finalhoysi[0] $finalhoysi[1]";
                    } else {
                        $nombre = $finalhoysi[0];
                    }
                    echo "</a><span><br>$nombre</span></td>";
                } else {
                    echo <<<printestee
                        <td>
                            $nombrepaciente
                    printestee;
                    if ($cotizacion2 != 0) {
                        echo "<img src='./assets/images/okk.png' width='10px' height='10px' />";
                    } else {
                        echo "<img src='./assets/images/user_logout.png' width='10px' height='10px' />";
                    }
                    echo <<<printestee
                            <br />
                        </td>
                    printestee;
                }
                echo <<<printestee
                    <td align="center" class="col-pais">$paispaciente</td>
                printestee;
                if ($nombre_especifico != "") {
                    echo <<<SURGERY
                        <td>$nombre_especifico<br /><span style="color:#990000;">$mostrarquirofano</span></td>
                    SURGERY;
                } else {
                    echo <<<SURGERY
                        <td>$tipodecirugia<br /><span style="color:#990000;">$mostrarquirofano</span></td>
                    SURGERY;
                }
                $nombremed = null;
                $mediconame = $obj->NombreCirujano($conx, $estemedico);
                foreach ($mediconame as $mediconame2) {
                    $nombremed = $mediconame2['nombre'];
                }

                if (!empty($mediconame)) {
                    $imprimir_medico = explode(" ", $nombremed);
                    $nombre_mostrar_medico = "";
                    if (isset($imprimir_medico[0])) {
                        $nombre_mostrar_medico .= $imprimir_medico[0];
                    }
                    if (isset($imprimir_medico[2])) {
                        $nombre_mostrar_medico .= " " . $imprimir_medico[2];
                    }
                    $medico = !empty($nombre_mostrar_medico) ?  $nombre_mostrar_medico : "";
                } else {
                    $nombre_mostrar_medico = "";
                    $medico = "";
                }
                //primer ayudante
                $nombreprimer = null;
                $primeroname = $obj->NombreCirujano($conx, $esteprimero);
                foreach ($primeroname as $primeroname2) {
                    $nombreprimer = $primeroname2['nombre'];
                }
                // $nombreprimer2 = explode(" ", $nombreprimer);
                if (!empty($primeroname)) {
                    $imprimir_primero = explode(" ", $nombreprimer);

                    $nombre_mostrar = "";
                    if (isset($imprimir_primero[0])) {
                        $nombre_mostrar .= $imprimir_primero[0];
                    }
                    if (isset($imprimir_primero[2])) {
                        $nombre_mostrar .= " " . $imprimir_primero[2];
                    }
                    $pruebaprimero =  !empty($nombre_mostrar) ? "Dr. " . $nombre_mostrar : "";
                } else {
                    $nombre_mostrar = "";
                    $prueba_primero = "";
                }
                //segundo ayudante
                $segundoname = $obj->selectMedico($conx, $estesegundo);

                if (!empty($segundoname)) {
                    $imprimir_segundo = explode(" ", $segundoname);

                    $nombre_mostrar = "";
                    if (isset($imprimir_segundo[0])) {
                        $nombre_mostrar .= $imprimir_segundo[0];
                    }
                    if (isset($imprimir_segundo[2])) {
                        $nombre_mostrar .= " " . $imprimir_segundo[2];
                    }
                    $prueba =  !empty($nombre_mostrar) ? "Dr. " . $nombre_mostrar : "";
                } else {
                    $nombre_mostrar = "";
                    $prueba = "";
                }
                //anestesiologo
                $anestesio = $obj->selectMedico($conx, $esteanestesiologo);

                if (!empty($anestesio)) {
                    $imprimir_antestesiologo = explode(" ", $anestesio);

                    $nombre_mostrar = "";
                    if (isset($imprimir_antestesiologo[0])) {
                        $nombre_mostrar .= $imprimir_antestesiologo[0];
                    }
                    if (isset($imprimir_antestesiologo[2])) {
                        $nombre_mostrar .= " " . $imprimir_antestesiologo[2];
                    }
                    $prueba3 =  !empty($nombre_mostrar) ? "Dr. " . $nombre_mostrar : "";
                } else {
                    $nombre_mostrar = "";
                    $prueba3 = "";
                }

                //enfermera
                $enff = $obj->selectMedico($conx, $esteenfermera);

                if (!empty($enff)) {
                    $imprimir_enfermera = explode(" ", $enff);

                    $nombre_mostrar = "";
                    if (isset($imprimir_enfermera[0])) {
                        $nombre_mostrar .= $imprimir_enfermera[0];
                    }
                    if (isset($imprimir_enfermera[2])) {
                        $nombre_mostrar .= " " . $imprimir_enfermera[2];
                    }
                    $prueba2 =  !empty($nombre_mostrar) ? "Enf. " . $nombre_mostrar : "";
                } else {
                    $nombre_mostrar = "";
                    $prueba2 = "";
                }

                //circulante
                $enffcir = $obj->selectMedico($conx, $estecirculante);

                if (!empty($enffcir)) {
                    $imprimir_enfermera2 = explode(" ", $enffcir);

                    $nombre_mostrar2 = "";
                    if (isset($imprimir_enfermera2[0])) {
                        $nombre_mostrar2 .= $imprimir_enfermera2[0];
                    }
                    if (isset($imprimir_enfermera2[2])) {
                        $nombre_mostrar2 .= " " . $imprimir_enfermera2[2];
                    }
                    $prueba22 =  !empty($nombre_mostrar2) ? "Enf. " . $nombre_mostrar2 : "";
                } else {
                    $nombre_mostrar2 = "";
                    $prueba22 = "";
                }

                echo <<<printestee
                    <td>$fechayabuena <br /><b>$desde Hrs.</b> </td>
                    <td align='center' class='estatabla'>Dr. $medico</td>
                    <td align='center' class='establa col-1er'>$pruebaprimero</td>
                    <td align='center' class='establa col-2o'>$prueba</td>
                    <td align='center' class='establa col-anest'>$prueba3</td>
                    <td align='center' class='establa col-enf'>$prueba2</td>
                    <td align='center' class='establa col-enf'>$prueba22</td>
                printestee;
                echo "</tr>";
            } //fin while
            echo "</tbody></table></div>";
            ?>
            <!-- paginacion -->
            <?php
            //------------------------------------------------------------------------



            // How many adjacent pages should be shown on each side?

            $adjacents = 2;



            $lpm1 = $PagUlt - 1;                        //last page minus 1



            /* 

                        Now we apply our rules and draw the pagination object. 

                        We're actually saving the code to a variable in case we want to draw it more than once.

                    */

            $pagination = "";

            if ($PagUlt > 1) {

                $pagination .= "<div class=\"pagination\" align='center'>";



                if ($PagAct == '1') {

                    $pagination .= "<span class=\"disabled\">Primera</span>";
                } else {

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=1'>Primera</a>";
                }



                //previous button

                if ($PagAct > 1)

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagAnt'><</a>";

                else

                    $pagination .= "<span class=\"disabled\"><</span>";



                //pages	

                if ($PagUlt < 7 + ($adjacents * 2))    //not enough pages to bother breaking it up

                {

                    for ($counterf = 1; $counterf <= $PagUlt; $counterf++) {

                        if ($counterf == $PagAct)

                            $pagination .= "<span class=\"current\">$counterf</span>";

                        else

                            $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                    }
                } elseif ($PagUlt > 5 + ($adjacents * 2))    //enough pages to hide some

                {

                    //close to beginning; only hide later pages

                    if ($PagAct < 1 + ($adjacents * 2)) {

                        for ($counterf = 1; $counterf < 4 + ($adjacents * 2); $counterf++) {

                            if ($counterf == $PagAct)

                                $pagination .= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                        }

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";
                    }

                    //in middle; hide some front and some back

                    elseif ($PagUlt - ($adjacents * 2) > $PagAct && $PagAct > ($adjacents * 2)) {

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        for ($counterf = $PagAct - $adjacents; $counterf <= $PagAct + $adjacents; $counterf++) {

                            if ($counterf == $PagAct)

                                $pagination .= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                        }

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";
                    }

                    //close to end; only hide early pages

                    else {

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                        $pagination .= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                        $pagination .= "<font color='#000099'><b>...</b></font>";

                        for ($counterf = $PagUlt - (2 + ($adjacents * 2)); $counterf <= $PagUlt; $counterf++) {

                            if ($counterf == $PagAct)

                                $pagination .= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination .= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";
                        }
                    }
                }



                //next button

                if ($PagAct < $counterf - 1) {

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagSig'>></a>";

                    $pagination .= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>Ultima</a>";
                } else {

                    $pagination .= "<span class=\"disabled\">></span>";

                    $pagination .= "<span class=\"disabled\">Ultima</span>";
                }



                $pagination .= "</div>\n";
            }



            echo $pagination;
            ?>
        </div>
    </div>
    <script type='text/javascript' src='./assets/js/cirugias/filtrardirectorio.js'></script>
</body>

</html>