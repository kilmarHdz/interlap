<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('cirujano', $_POST)){

        $cirujano = trim($_POST['cirujano']);

        $desde = trim($_POST['desde']);

        $hasta = trim($_POST['hasta']);



        if($desde == ""){

            echo "<div class='mensajeerror'>Fecha de inicio es obligatoria</div>";

            exit();

        }



        if($hasta == ""){

            echo "<div class='mensajeerror'>Fecha de finalizacion es obligatoria</div>";

            exit();

        }



        if($desde > $hasta){

            echo "<div class='mensajeerror'>Fecha DESDE no puede ser mayor que fecha HASTA</div>";

            exit();

        }



        if($cirujano == ""){

            $quienes = "TODOS";

            $condicion = "";



            $consulta = mysqli_query($conx, "(SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM cirugias WHERE (fechacirugia between '$desde' and '$hasta') $condicion) UNION (SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM programacion WHERE (fechacirugia between '$desde' and '$hasta') $condicion) ORDER BY fechacirugia ASC");

        }else{

            $quienes = $cirujano;

            $condicion = "and cirujanoprincipal='$cirujano'";



            $consulta = mysqli_query($conx, "(SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM cirugias WHERE (fechacirugia between '$desde' and '$hasta') $condicion) UNION (SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM programacion WHERE (fechacirugia between '$desde' and '$hasta') $condicion) ORDER BY fechacirugia ASC");

        }



        $mostrarfechadesde = fechanice($desde);

        $mostrarfechahasta = fechanice($hasta);



        $resconsulta = mysqli_num_rows($consulta);



        if($resconsulta < 1){

            echo "<b>No hay resultados para este criterio.</b>";

        }else{

            function is_odd($number){

                return $number & 1;

            }



            if($quienes != "TODOS"){

                $cirujano_nom = unresmas(mysqli_query($conx,"select nombre from medicos where login = '$quienes'"),0);

            }else{

                $cirujano_nom = "TODOS";

            }



            echo <<<CRITERIO

                <div align="center">

                    <span style="color:#990000"><b>CRITERIO DE BÚSQUEDA</b></span><br />

                    <span class="textoazul"><b>Cirujano:</b></span> $cirujano_nom - <span class="textoazul"><b>Período:</b></span> $mostrarfechadesde <b>Hasta</b> $mostrarfechahasta<br /><br />

                </div>

                <div style="color:#990000" align="center"><b>MOSTRANDO $resconsulta RESULTADOS</b></div><br />

            CRITERIO;



            echo <<<ESTEFORM

                <div align="center">

                    <form method='post' action='./views/consultar_cirugias/vImprimirConsultaCirugias.php' target='_blank'>

                        <input type='hidden' name='cirujano' value='$cirujano'>

                        <input type='hidden' name='desde' value='$desde'>

                        <input type='hidden' name='hasta' value='$hasta'>



                        <input type='submit' value='Exportar a Excel'>

                    </form>

                </div><br />

            ESTEFORM;



            echo <<<ENCABEZADO

                <table cellpadding="0" cellspacing="0" class="tablefixedd viewinfo" width="940">

                    <tr>

                        <td width="40"><div align="center" class="textoazul"><b>No.</b></div></td>

                        <td width="100"><div align="center" class="textoazul"><b>Fecha</b></div></td>

                        <td width="250"><div align="center" class="textoazul"><b>Cliente</b></div></td>

                        <td width="300"><div align="center" class="textoazul"><b>Cirugía</b></div></td>

                        <td width="250"><div align="center" class="textoazul"><b>Cirujano</b></div></td>

                    </tr>

            ENCABEZADO;



            $contador = 1;

            while ($data = mysqli_fetch_array($consulta)) {

                $estepid = $data['pid'];

                $estafecha = fechanice($data['fechacirugia']);

                $estacirugia = $data['tipodecirugia'];

                $estecirujano = $data['cirujanoprincipal'];

                $estetipo = $data['tipopersona'];

                $estepaciente = $data['paciente'];



                if($estetipo == "p"){

                    $nombrepaciente = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre1, ''),  NULLIF(nombre2, ''),  NULLIF(apellido1, ''),  NULLIF(apellido2, '')) as nombreclientee from pacientes where pid='$estepid'"),0);

                    $mostrartipo = "Paciente";

                }else{

                    $nombrepaciente = $estepaciente;

                    $mostrartipo = "No Paciente";

                }



                $estasubcat = unresmas(mysqli_query($conx,"select subcat from subcat where id in (select subcat from listadocirugias where nombre='$estacirugia')"),0);



                $nombre_cirujano = unresmas(mysqli_query($conx,"select nombre from medicos where login = '$estecirujano'"),0);



                echo <<<ESTALINEA

                    <tr>

                        <td align="center">$contador</td>

                        <td class="establa" align="center">$estafecha</td>

                        <td class="establa" align="center">$nombrepaciente<br /><span style='color: #990000;'>$mostrartipo</span></td>

                        <td class="establa">$estacirugia</td>

                        <td class="establa" align="center">Dr. $nombre_cirujano</td>

                    </tr>

                ESTALINEA;



                $contador++;

            }



            echo "</table>";

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>