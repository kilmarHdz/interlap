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

<script type="text/javascript" src="./assets/js/autocompletar/eliminar_consentimiento.js"></script>

<div class="right_content">          

	<div align="center" class="tituloverde" >Vista General de Consentimientos</div>

    <div align="center"><a href="index.php?acc=vFormAddConsentimiento" style="text-decoration:none;"><button class="new_btn_principal">Agregar Nuevo</button></a></div><br />

    <div style='color:#990000; font-size:15px;'><b>Creadas por médicos:</b></div>

    <hr />

    <?php

        $contador = 1;

        $resultado2 = $obj->ObtenerConsentimientosMedicos($conx);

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

                    while ($datos = $resultado2->fetch_array()){

                        $esteid = $datos['id_consentimiento'];

                        $especialidad = $datos['nom_especialidad'];



                        echo "<tr>";

                            echo "<td>".$contador."</td>";

                            echo "<td>";

                                    echo $datos['nombre'];

                            echo "</td>";

                            echo "<td>";

                                    echo <<<ESP
                                        <b>$especialidad</b>
                                    ESP;

                            echo "</td>";

                            echo "<td>";

                                    echo $datos['creado_por'];

                            echo "</td>";

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerConsentimiento&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 600, objectHeight: 450 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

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

    <div style='color:#990000; font-size:15px;'><b>Generales:</b></div>

    <hr />

    <?php

        $contador2 = 1;

        $resultado4 = $obj->ObtenerConsentimientosAdmins($conx);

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

                    while ($datos3 = $resultado4->fetch_array()){

                        $esteid = $datos3['id_consentimiento'];

                        $especialidad = $datos3['nom_especialidad'];



                        echo "<tr>";

                            echo "<td>".$contador2."</td>";

                            echo "<td>";

                                    echo $datos3['nombre'];

                            echo "</td>";

                            echo "<td>";

                                    if ($datos3['especialidad'] !== "") {
                                        echo <<<ESP
                                            <b>$especialidad</b>
                                        ESP;
                                    }else {
                                        echo <<<ESP
                                            <b>TODOS</b>
                                        ESP;
                                    }

                            echo "</td>";

                            echo "<td>";

                                    echo $datos3['creado_por'];

                            echo "</td>";

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerConsentimiento&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 600, objectHeight: 450 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                            echo "</td>";

                        echo "</tr>";

                        

                        $contador2++;

                    }// del while

        echo <<<TABLA

                </tbody>

            </table>

        TABLA;

    ?>

    <br />

</div>