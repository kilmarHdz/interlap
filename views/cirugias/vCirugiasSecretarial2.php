<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

<script type='text/javascript' src='./assets/js/cirugias/highslide.js'></script>

<div class="right_content">

    <div align="center"><span class="textoverdepeq" style="font-size:15px;"><b>Listado General de Cirugías INTERLAP</b></span><br />

    Ordenadas desde la más nueva

    </div><br />

        <?php

            $resgetcuestionarios = $obj->ObtenerCantidadCirugiasMed($conx, $user);



            $RegistrosAMostrar = 100;



            if(isset($_GET['pag']) && $_GET['pag'] != "" && $_GET['pag'] != 0 && is_numeric($_GET['pag'])){

                $numberofpagee = (int)($_GET['pag']);

                $RegistrosAEmpezar = ($numberofpagee-1)*$RegistrosAMostrar;

                $PagAct = trim($numberofpagee);

            }else{

                $numberofpagee = 1;

                $RegistrosAEmpezar=0;

                $PagAct=1;

            }

        

            //******--------determinar las páginas---------******//

        

            $NroRegistros= $resgetcuestionarios;

            $PagAnt=$PagAct-1;

            $PagSig=$PagAct+1;

            $PagUlt=$NroRegistros/$RegistrosAMostrar;

        

            //verificamos residuo para ver si llevará decimales

            $Res=$NroRegistros%$RegistrosAMostrar;

        

            // si hay residuo usamos funcion floor para que me

            // devuelva la parte entera, SIN REDONDEAR, y le sumamos

            // una unidad para obtener la ultima pagina

            if($Res>0) $PagUlt=floor($PagUlt)+1;

            //desplazamiento

            //------------------------------------------------------------------------

        

                // How many adjacent pages should be shown on each side?

                $adjacents = 2;

                $lpm1 = $PagUlt - 1;						//last page minus 1

                

                /* 

                    Now we apply our rules and draw the pagination object. 

                    We're actually saving the code to a variable in case we want to draw it more than once.

                */

                $pagination = "";

                if($PagUlt > 1)

                {	

                    $pagination .= "<div class=\"pagination\" align='center'>";

                    

                    if($PagAct == '1'){

                        $pagination.= "<span class=\"disabled\">Primera</span>";

                    }else{

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=1'>Primera</a>";

                    }

                    

                    //previous button

                    if ($PagAct > 1) 

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagAnt'><</a>";

                    else

                        $pagination.= "<span class=\"disabled\"><</span>";	

                    

                    //pages	

                    if ($PagUlt < 7 + ($adjacents * 2))	//not enough pages to bother breaking it up

                    {	

                        for ($counterf = 1; $counterf <= $PagUlt; $counterf++)

                        {

                            if ($counterf == $PagAct)

                                $pagination.= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                        }

                    }

                    elseif($PagUlt > 5 + ($adjacents * 2))	//enough pages to hide some

                    {

                        //close to beginning; only hide later pages

                        if($PagAct < 1 + ($adjacents * 2))		

                        {

                            for ($counterf = 1; $counterf < 4 + ($adjacents * 2); $counterf++)

                            {

                                if ($counterf == $PagAct)

                                    $pagination.= "<span class=\"current\">$counterf</span>";

                                else

                                    $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                            }

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";		

                        }

                        //in middle; hide some front and some back

                        elseif($PagUlt - ($adjacents * 2) > $PagAct && $PagAct > ($adjacents * 2))

                        {

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            for ($counterf = $PagAct - $adjacents; $counterf <= $PagAct + $adjacents; $counterf++)

                            {

                                if ($counterf == $PagAct)

                                    $pagination.= "<span class=\"current\">$counterf</span>";

                                else

                                    $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                            }

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";		

                        }

                        //close to end; only hide early pages

                        else

                        {

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            for ($counterf = $PagUlt - (2 + ($adjacents * 2)); $counterf <= $PagUlt; $counterf++)

                            {

                                if ($counterf == $PagAct)

                                    $pagination.= "<span class=\"current\">$counterf</span>";

                                else

                                    $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                            }

                        }

                    }

                    

                    //next button

                    if ($PagAct < $counterf - 1){ 

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagSig'>></a>";

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>Ultima</a>";

                    }else{

                        $pagination.= "<span class=\"disabled\">></span>";

                        $pagination.= "<span class=\"disabled\">Ultima</span>";

                    }

                    

                    $pagination.= "</div>\n";		

                }

        

            echo $pagination;

                

            //------------------------------------------------------------------------



            echo "<br /><br /><br />";



            //Contenido de la VISTA.

            echo "<b>Buscar:</b>";

            echo <<<ENCABEZADO

                <table cellpadding='0' cellspacing='0' width='694' class='filterable'><tr><td>

                    <table width="694" cellpadding="0" cellspacing="0" class='tablefixedd viewinfo'>

                        <tr>

                            <td width="1" style="color:#000;">&nbsp;</td>



                            <td width="65"><div align="center" class="textoazul"><b>Acción</b></div></td>

                            <td width="110"><div align="center" class="textoazul"><b>Paciente</b></div></td>

                            <td width="30"><div align="center" class="textoazul"><b>País</b></div></td>

                            <td width="145"><div align="center" class="textoazul"><b>Cirugía</b></div></td>

                            <td width="90"><div align="center" class="textoazul"><b>Fecha</b></div></td>

                            <td width="53"><div align="center" class="textoazul"><b>Cirujano</b></div></td>

                            <td width="50"><div align="center" class="textoazul"><b>1er.</b></div></td>

                            <td width="50"><div align="center" class="textoazul"><b>2o.</b></div></td>

                            <td width="50"><div align="center" class="textoazul"><b>Anest.</b></div></td>

                            <td width="50"><div align="center" class="textoazul"><b>Enf.</b></div></td>

                        </tr>

            ENCABEZADO;



                        $resultado = $obj->ObtenerAllCirugiasMed($conx, $user, $RegistrosAEmpezar, $RegistrosAMostrar);

                        while($datos = $resultado->fetch_array()){

                            $id = $datos['id'];

                            $pid = $datos['pid'];

                        

                            if($pid != 0){

                                $resultado2 = $obj->ObtenerNombrePaciente($conx, $pid);

                                while($datos2 = $resultado2->fetch_array()){

                                    $nombrepaciente = $datos2['nombre1']." ".$datos2['apellido1'];

                                    $paispaciente = substr($datos2['pais'],0,2);

                                }

                            }else{

                                $resultado3 = $obj->ObtenerNombrePaciente2($conx, $id);

                                while($datos3 = $resultado3->fetch_array()){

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

                        

                            if($quirofano == ""){

                                $mostrarquirofano = "";

                            }else{

                                $mostrarquirofano = "Quirófano: $quirofano";

                            }

                        

                            if($pid != 0){

                                echo "<tr>";

                            }else{

                                echo "<tr style='background-color:#eaeaea;'>";

                            }

                        

                            echo <<<printestee

                                <td align="center" style="border:0px;">&nbsp;</td>

                            printestee;



                            if($pid != 0){

                                echo <<<printestee

                                    <td align="center" style="color:#000;" class="establa"><a href="index.php?acc=vVerCirugias1&id=$id" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 480 } )" /><img src="./assets/images/search.png" border="0"></a></td>

                                printestee;

                            }else{

                                echo <<<printestee

                                    <td align="center" style="color:#000;" class="establa"><a href="index.php?acc=vVerCirugias2&id=$id" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 480 } )" /><img src="./assets/images/search.png" border="0"></a>  </td>

                                printestee;

                            }

                        

                            if($pid != 0){

                                echo <<<printestee

                                <td align="center" style="color:#000;" class="establa">

                                    <a href='index.php?acc=exp&pid=$pid' target='_blank'>$nombrepaciente</a><br />

                                </td>

                                printestee;

                            }else{

                                echo <<<printestee

                                    <td align="center" style="color:#000;" class="establa">

                                        $nombrepaciente<br />

                                    </td>

                                printestee;

                            }

                        

                            echo <<<printestee

                                <td align="center" class="establa">$paispaciente</td>

                            printestee;
                                if($nombre_especifico != ""){
                                    echo <<<SURGERY
                                        <td align="center" style="color:#000;" class="establa">$nombre_especifico<br /><span style="color:#990000;">$mostrarquirofano</span></td>
                                    SURGERY;
                                }else{
                                    echo <<<SURGERY
                                        <td align="center" style="color:#000;" class="establa">$tipodecirugia<br /><span style="color:#990000;">$mostrarquirofano</span></td>
                                    SURGERY;
                                }
                            echo <<<printestee

                                <td align="center" style="color:#000;" class="establa">$fechayabuena <br /><b>$desde Hrs.</b> </td>

                                <td align="center" class="establa">$estemedico</td>

                                <td align="center" class="establa">$esteprimero</td>

                                <td align="center" class="establa">$estesegundo</td>

                                <td align="center" class="establa">$esteanestesiologo</td>

                                <td align="center" class="establa">$esteenfermera</td>

                            printestee;

                        

                            echo "</tr>";

                        }//del while



                    echo "</table>";

                echo "</td></tr></table>";

                echo "<br />";



            //desplazamiento



            //------------------------------------------------------------------------



                // How many adjacent pages should be shown on each side?

                $adjacents = 2;

                

                $lpm1 = $PagUlt - 1;						//last page minus 1

                

                /* 

                    Now we apply our rules and draw the pagination object. 

                    We're actually saving the code to a variable in case we want to draw it more than once.

                */

                $pagination = "";

                if($PagUlt > 1)

                {	

                    $pagination .= "<div class=\"pagination\" align='center'>";

                    

                    if($PagAct == '1'){

                    $pagination.= "<span class=\"disabled\">Primera</span>";

                    }else{

                    $pagination.= "<a href='index.php?acc=vCirugias&pag=1'>Primera</a>";

                    }

                    

                    //previous button

                    if ($PagAct > 1) 

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagAnt'><</a>";

                    else

                        $pagination.= "<span class=\"disabled\"><</span>";	

                    

                    //pages	

                    if ($PagUlt < 7 + ($adjacents * 2))	//not enough pages to bother breaking it up

                    {	

                        for ($counterf = 1; $counterf <= $PagUlt; $counterf++)

                        {

                            if ($counterf == $PagAct)

                                $pagination.= "<span class=\"current\">$counterf</span>";

                            else

                                $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                        }

                    }

                    elseif($PagUlt > 5 + ($adjacents * 2))	//enough pages to hide some

                    {

                        //close to beginning; only hide later pages

                        if($PagAct < 1 + ($adjacents * 2))		

                        {

                            for ($counterf = 1; $counterf < 4 + ($adjacents * 2); $counterf++)

                            {

                                if ($counterf == $PagAct)

                                    $pagination.= "<span class=\"current\">$counterf</span>";

                                else

                                    $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                            }

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";		

                        }

                        //in middle; hide some front and some back

                        elseif($PagUlt - ($adjacents * 2) > $PagAct && $PagAct > ($adjacents * 2))

                        {

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            for ($counterf = $PagAct - $adjacents; $counterf <= $PagAct + $adjacents; $counterf++)

                            {

                                if ($counterf == $PagAct)

                                    $pagination.= "<span class=\"current\">$counterf</span>";

                                else

                                    $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                            }

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$lpm1'>$lpm1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>$PagUlt</a>";		

                        }

                        //close to end; only hide early pages

                        else

                        {

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=1'>1</a>";

                            $pagination.= "<a href='index.php?acc=vCirugias&pag=2'>2</a>";

                            $pagination.= "<font color='#000099'><b>...</b></font>";

                            for ($counterf = $PagUlt - (2 + ($adjacents * 2)); $counterf <= $PagUlt; $counterf++)

                            {

                                if ($counterf == $PagAct)

                                    $pagination.= "<span class=\"current\">$counterf</span>";

                                else

                                    $pagination.= "<a href='index.php?acc=vCirugias&pag=$counterf'>$counterf</a>";					

                            }

                        }

                    }

                    

                    //next button

                    if ($PagAct < $counterf - 1){ 

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagSig'>></a>";

                        $pagination.= "<a href='index.php?acc=vCirugias&pag=$PagUlt'>Ultima</a>";

                    }else{

                        $pagination.= "<span class=\"disabled\">></span>";

                        $pagination.= "<span class=\"disabled\">Ultima</span>";

                    }

                    

                    $pagination.= "</div>\n";		

                }



            echo $pagination;

        ?>

<br /><br />

</div>

<script type='text/javascript' src='./assets/js/cirugias/filtrardirectorio.js'></script>