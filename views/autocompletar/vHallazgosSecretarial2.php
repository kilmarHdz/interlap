<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

<script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

<script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>

<script type="text/javascript" src="./assets/js/autocompletar/eliminar_hallazgo.js"></script>

<div class="right_content">          

	<div align="center" class="tituloverde" >Vista General Hallazgos Operatorios</div>

    <div align="center"><a href="index.php?acc=vFormAddHallazgo" style="text-decoration:none;"><button class="new_btn_principal">Agregar Nuevo</button></a></div><br />

    <div style='color:#990000; font-size:15px;'><b>Creados por Médico:</b></div>

    <hr />

    <?php

        $contador = 1;

        $resultado1 = $obj->ObtenerHallazgos($conx, $user);

        echo <<<TABLA

            <table class="display" style="width: 100%; text-align: left;" align="center">

                <thead>

                    <tr>

                        <th width="10%">No.</th>

                        <th width="60%">Nombre</th>

                        <th width="30%">Especialidad</th>

                        <th width="10%">Creado por</th>

                        <th width="10%">Acciones</th>

                    </tr>

                </thead>

                <tbody>

        TABLA;

                    while ($datos1 = $resultado1->fetch_array()){

                        $esteid = $datos1['id_hallazgo'];

                        $especialidad = $datos1['nom_especialidad'];



                        echo "<tr>";

                            echo "<td>".$contador."</td>";

                            echo "<td>";

                                    echo $datos1['nombre'];

                            echo "</td>";

                            echo "<td>";

                                    echo <<<ESP

                                        <b><a href="index.php?acc=vDetalles_Hallazgos&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 300, objectHeight: 250 } )" />$especialidad</a></b>

                                    ESP;

                            echo "</td>";

                            echo "<td>";

                                    echo $datos1['creado_por'];

                            echo "</td>";

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerHallazgo&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 500, objectHeight: 250 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                                echo "<a href='index.php?acc=vFormModHallazgo&id=".$datos1['id_hallazgo']."'><img src='./assets/images/editmini.png'/></a>";

                            echo "</td>";

                        echo "</tr>";

                        

                        $contador++;

                    }// del while

        echo <<<TABLA

                </tbody>

            </table>

        TABLA;

    ?>

    <br />

    <div style='color:#990000; font-size:15px;'><b>Especialidad del Médico:</b></div>

    <hr />

    <?php

        $resultado3 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

        $contador2 = 1;

        echo <<<TABLA

            <table class="display" style="width: 100%; text-align: left;" align="center">

                <thead>

                    <tr>

                        <th width="10%">No.</th>

                        <th width="50%">Nombre</th>

                        <th width="50%">Especialidad</th>

                        <th width="10%">Acciones</th>

                    </tr>

                </thead>

                <tbody>

        TABLA;

                    while ($datos2 = $resultado3->fetch_array()) {

                        $id_especialidad = $datos2['id_especialidad'];

                    

                        $resultado5 = $obj->ObtenerHallazgosGeneralesCat($conx, $id_especialidad);

                        while ($datos3 = $resultado5->fetch_array()){

                            $esteid = $datos3['id_hallazgo'];

                            $especialidad = $datos3['nom_especialidad'];

                    

                            echo "<tr>";

                            echo "<td>".$contador2."</td>";

                            echo "<td>";

                                    echo $datos3['nombre'];

                            echo "</td>";

                            echo "<td>";

                                    echo <<<ESP

                                        <b>$especialidad</b>

                                    ESP;

                            echo "</td>";

                            /*echo "<td>";

                                    echo $datos3['creado_por'];

                            echo "</td>";*/

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerHallazgo&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 500, objectHeight: 250 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                                //echo "<a href='index.php?acc=vFormModHallazgo&id=".$datos3['id_hallazgo']."'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_hallazgo('".$contador2."','".$datos3['id_hallazgo']."')><img src='./assets/images/trash.png'/></a> ";

                            echo "</td>";

                        echo "</tr>";

                            

                            $contador2++;

                        }// del while

                    }

        echo <<<TABLA

                </tbody>

            </table>

        TABLA;

    ?>

    <br />

    <div style='color:#990000; font-size:15px;'><b>Generales:</b></div>

    <hr />

    <?php

        $contador4 = 1;

        $resultado4 = $obj->ObtenerHallazgosGenerales($conx);

        echo <<<TABLA

            <table class="display" style="width: 100%; text-align: left;" align="center">

                <thead>

                    <tr>

                        <th width="10%">No.</th>

                        <th width="50%">Nombre</th>

                        <th width="50%">Especialidad</th>

                        <th width="10%">Acciones</th>

                    </tr>

                </thead>

                <tbody>

        TABLA;

                    while ($datos4 = $resultado4->fetch_array()){

                        $esteid = $datos4['id_hallazgo'];

                        $especialidad = $datos4['nom_especialidad'];

                    

                            echo "<tr>";

                            echo "<td>".$contador4."</td>";

                            echo "<td>";

                                    echo $datos4['nombre'];

                            echo "</td>";

                            echo "<td>";

                                if ($datos4['categoria'] == "") {

                                    echo <<<ESP

                                        <b>TODOS</b>

                                    ESP;

                                }

                            echo "</td>";

                            /*echo "<td>";

                                    echo $datos4['creado_por'];

                            echo "</td>";*/

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerHallazgo&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 500, objectHeight: 250 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                                //echo "<a href='index.php?acc=vFormModHallazgo&id=".$datos4['id_hallazgo']."'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_hallazgo('".$contador4."','".$datos4['id_hallazgo']."')><img src='./assets/images/trash.png'/></a> ";

                            echo "</td>";

                        echo "</tr>";

                        

                        $contador4++;

                    }// del while

        echo <<<TABLA

                </tbody>

            </table>

        TABLA;

    ?>

    <br />

</div>