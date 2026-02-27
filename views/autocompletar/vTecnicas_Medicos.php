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
    <title>INTERLAP | Tecnicas Medicos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

    <script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>

    <script type="text/javascript" src="./assets/js/autocompletar/eliminar_tecnica.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Vista General Técnicas Quirúrgicas</h2>
            </div>
            <div class='action-buttons'><a href="index.php?acc=vFormAddTecnicas" class="btn-primary">Agregar Nuevo</a></div>
            <div align='center' class="form-title"><b>Creados por Médico</b></div>
            <?php

            $contador = 1;

            $resultado2 = $obj->ObtenerTecnicas($conx, $user);

            echo <<<TABLA

                    <table class="crud">

                        <thead>

                            <tr>

                                <th class='no'>No.</th>

                                <th>Nombre</th>

                                <th>Especialidad</th>

                                <th>Creado por</th>

                                <th>Acciones</th>

                            </tr>

                        </thead>

                        <tbody>

                TABLA;

            while ($datos = $resultado2->fetch_array()) {

                $esteid = $datos['id_tecnicas'];

                $especialidad = $datos['nom_especialidad'];



                echo "<tr>";

                echo "<td class='no'>" . $contador . "</td>";

                echo "<td>";

                echo $datos['nombre'];

                echo "</td>";

                echo "<td >";

                echo <<<ESP

                    <b><a href="index.php?acc=vDetalles_Tecnicas&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 300 })"/>$especialidad</a></b>

                ESP;

                echo "</td>";

                echo "<td>";

                echo $datos['creado_por'];

                echo "</td>";

                echo "<td>";

                echo <<<VER

                                        <a href="index.php?acc=vVerTecnica&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 230 })"/><img src='./assets/images/search.png'/></a>

                                    VER;

                echo "<a href='index.php?acc=vFormModTecnica&id=" . $datos['id_tecnicas'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_tecnicaQ('" . $contador . "','" . $datos['id_tecnicas'] . "')><img src='./assets/images/trash.png'/></a> ";

                echo "</td>";

                echo "</tr>";



                $contador++;
            } // del while

            echo <<<TABLA

                        </tbody>

                    </table>

                TABLA;

            ?>
            <div align='center' class="form-title"><b>Especialidad del Médico</b></div>
            <?php

            $resultado3 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

            $contador2 = 1;

            echo <<<TABLA

                    <table class="crud">

                        <thead>

                            <tr>

                                <th class='no'>No.</th>

                                <th >Nombre</th>

                                <th >Especialidad</th>

                                <th >Acciones</th>

                            </tr>

                        </thead>

                        <tbody>

                TABLA;

            while ($datos2 = $resultado3->fetch_array()) {

                $id_especialidad = $datos2['id_especialidad'];



                $resultado5 = $obj->ObtenerTecnicasGeneralesCat($conx, $id_especialidad);

                while ($datos3 = $resultado5->fetch_array()) {

                    $esteid = $datos3['id_tecnicas'];

                    $especialidad = $datos3['nom_especialidad'];



                    echo "<tr>";

                    echo "<td class='no'> " . $contador2 . "</td>";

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

                                        <a href="index.php?acc=vVerTecnica&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 330 })"/><img src='./assets/images/search.png'/></a>

                                    VER;

                    //echo "<a href='index.php?acc=vFormModTecnica&id=".$datos3['id_tecnicas']."'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_tecnicaQ('".$contador2."','".$datos3['id_tecnicas']."')><img src='./assets/images/trash.png'/></a> ";

                    echo "</td>";

                    echo "</tr>";



                    $contador2++;
                } // del while

            }

            echo <<<TABLA

                        </tbody>

                    </table>

                TABLA;

            ?>
            <div align='center' class="form-title"><b>Generales</b></div>
            <?php

            $contador2 = 1;

            $resultado4 = $obj->ObtenerTecnicasGenerales($conx);

            echo <<<TABLA

                    <table class="crud" >

                        <thead>

                            <tr>

                                <th class='no'>No.</th>

                                <th >Nombre</th>

                                <th >Especialidad</th>

                                <th >Acciones</th>

                            </tr>

                        </thead>

                        <tbody>

                TABLA;

            while ($datos3 = $resultado4->fetch_array()) {

                $esteid = $datos3['id_tecnicas'];

                $especialidad = $datos3['nom_especialidad'];



                echo "<tr>";

                echo "<td class='no'>" . $contador2 . "</td>";

                echo "<td>";

                echo $datos3['nombre'];

                echo "</td>";

                echo "<td>";

                if ($datos3['categoria'] == "") {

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

                                        <a href="index.php?acc=vVerTecnica&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 330 })"/><img src='./assets/images/search.png'/></a>

                                    VER;

                //echo "<a href='index.php?acc=vFormModTecnica&id=".$datos3['id_tecnicas']."'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_tecnicaQ('".$contador2."','".$datos3['id_tecnicas']."')><img src='./assets/images/trash.png'/></a> ";

                echo "</td>";

                echo "</tr>";



                $contador2++;
            } // del while

            echo <<<TABLA

                        </tbody>

                    </table>

                TABLA;

            ?>
        </div>
    </div>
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