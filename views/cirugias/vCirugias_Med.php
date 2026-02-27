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
    <link rel="stylesheet" href="assets/css/general.css">
    <link rel="stylesheet" href="assets/css/cirugias/new_cirugiasIndex.css">

</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <h2 class="form-title">Vista General de Pacientes por No. de Expediente</h2>
            <div align='center'><b>Ordenadas desde la más nueva</b></div>
            <?php

            $resgetcuestionarios = $obj->ObtenerCantidadCirugiasMed($conx, $user);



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
            <?php
            echo "<b>Buscar:</b>";
            echo <<<ENCABEZADO

                 <table class="crud">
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
                        </tr>
                    </thead>
                    <tbody>

            ENCABEZADO;
            $resultado = $obj->ObtenerAllCirugiasMed($conx, $user, $RegistrosAEmpezar, $RegistrosAMostrar);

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
                $asesor = $datos['asesor'];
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



                if ($pid != 0) {

                    echo <<<printestee

                        <td align="center" style="color:#000;" class="establa col-accion">
                            <a href="index.php?acc=vVerCirugias1&id=$id" 
                            onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })"/>
                                <img src="./assets/images/search.png" border="0">
                            </a>
                        </td>

                    printestee;
                } else {

                    echo <<<printestee

                        <td align="center" style="color:#000;" class="establa col-accion">
                        <a href="index.php?acc=vVerCirugias2&id=$id" 
                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })" />
                        <img src="./assets/images/search.png" border="0"></a></td>

                    printestee;
                }



                if ($pid != 0) {

                    echo <<<printestee

                        <td align="center" style="color:#000;" class="establa">

                            <a href='index.php?acc=exp&pid=$pid' target='_blank'>$nombrepaciente</a><br />

                        </td>

                    printestee;
                } else {

                    echo <<<printestee

                        <td align="center" style="color:#000;" class="establa">

                            $nombrepaciente<br />

                        </td>

                    printestee;
                }



                echo <<<printestee

                    <td align="center" class="establa col-pais">$paispaciente</td>

                printestee;
                if ($nombre_especifico != "") {
                    echo <<<SURGERY
                        <td align="center" style="color:#000;" class="establa">$nombre_especifico<br /><span style="color:#990000;">$mostrarquirofano</span></td>
                    SURGERY;
                } else {
                    echo <<<SURGERY
                        <td align="center" style="color:#000;" class="establa">$tipodecirugia<br /><span style="color:#990000;">$mostrarquirofano</span></td>
                    SURGERY;
                }
                //para mostrar solo dr. nombre y apellido
                //cirujano principal
                $mediconame = $obj->NombreCirujano($conx, $estemedico);
                foreach ($mediconame as $mediconame2) {
                    $nombremed = $mediconame2['nombre'];
                }
                $estemedico2 = explode(" ", $nombremed);

                //primer ayudante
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
                }else {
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


                echo <<<printestee

                    <td align="center" style="color:#000;" class="establa">$fechayabuena <br /><b>$desde Hrs.</b> </td>

                    <td align="center" class="establa">Dr. $estemedico2[0] $estemedico2[2]</td>

                    <td align="center" class="establa col-1er">$pruebaprimero</td>

                    <td align="center" class="establa col-2o">$prueba</td>

                    <td align="center" class="establa col-anest">$prueba3</td>

                    <td align="center" class="establa col-enf">$prueba2</td>

                printestee;



                echo "</tr>";
            } //del while



            echo "</tbody></table>";

            echo "<br />";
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
        </div>
    </div>

    <script type='text/javascript' src='./assets/js/cirugias/filtrardirectorio.js'></script>
    <script>
        // Función para abrir un iframe responsivo con highslide
        function openResponsiveHighslide(element, options) {
            // Calcular tamaño basado en la ventana actual
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;

            // Ajustar el tamaño a porcentajes de la pantalla
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            // Abrir el iframe con los nuevos valores
            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height
            });
        }
    </script>
</body>

</html>