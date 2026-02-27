<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>

<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

<script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

<script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>

<script type="text/javascript" src="./assets/js/indicaciones_auto/borrar_indicaciones_auto.js"></script>

<div class="right_content">          

	<div align="center" class="tituloverde" >Vista General Indicaciones Conjuntas</div>

    <!--<div align="center"><a href="index.php?acc=vFormAddGrupoIndicacion" style="text-decoration:none;"><button class="new_btn_principal">Agregar Nueva</button></a></div>--><br />

    <div style='color:#990000; font-size:15px;'><b>Creados por médicos:</b></div>

    <hr />

    <?php

        $contador = 1;

        $resultado2 = $obj->ObtenerIndicacionesMedicos($conx);

        echo <<<TABLA

            <table class="display" style="width: 100%; text-align: left;" align="center">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th>Nombre</th>

                        <th>Especialidad</th>

                        <th>Creado por</th>

                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

        TABLA;

                    while ($datos = $resultado2->fetch_array()){

                        $esteid = $datos['id_indicacion'];

                        $especialidad = $datos['nom_especialidad'];

                        $nombre = $datos['nombre'];

                        $creado_por = $datos['creado_por'];



                        echo "<tr>";

                            echo "<td>".$contador."</td>";

                            echo "<td>";

                                echo <<<ESP
                                    $nombre
                                ESP;

                            echo "</td>";

                            echo "<td>";

                                    echo <<<ESP

                                        <b>$especialidad</b>

                                    ESP;

                            echo "</td>";

                            echo "<td>";

                                    echo $creado_por;

                            echo "</td>";

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerGrupoIndicaciones&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 560 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                            echo "</td>";

                        echo "</tr>";



                        $contador++;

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

        $contador2 = 1;

        $resultado4 = $obj->ObtenerIndicacionesAdmins($conx);

        echo <<<TABLA

            <table class="display" style="width: 100%; text-align: left;" align="center">

                <thead>

                    <tr>

                        <th>No.</th>

                        <th >Nombre</th>

                        <th>Especialidad</th>

                        <th>Creado por</th>

                        <th>Acciones</th>

                    </tr>

                </thead>

                <tbody>

        TABLA;

                    while ($datos3 = $resultado4->fetch_array()){

                        $esteid = $datos3['id_indicacion'];

                        $especialidad = $datos3['nom_especialidad'];

                        $nombre = $datos3['nombre'];

                        $creado_por = $datos3['creado_por'];



                        echo "<tr>";

                            echo "<td>".$contador2."</td>";

                            echo "<td>";

                                echo <<<ESP
                                    $nombre
                                ESP;

                            echo "</td>";

                            echo "<td>";

                                    if ($datos3['categoria'] !== "") {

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

                                    echo $creado_por;

                            echo "</td>";

                            echo "<td>";

                                echo <<<VER

                                    <a href="index.php?acc=vVerGrupoIndicaciones&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 560 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                            echo "</td>";

                        echo "</tr>";



                        $contador2++;

                    }

        echo <<<TABLA

                </tbody>

            </table>

        TABLA;

    ?>

    <br />

</div>