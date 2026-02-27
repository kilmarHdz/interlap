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
    <title>INTERLAP | Hallazgos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

    <script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>

    <script type="text/javascript" src="./assets/js/autocompletar/eliminar_hallazgo.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Vista General Hallazgos Operatorios</h2>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vFormAddHallazgo" class="btn-primary">Agregar Nuevo</a>
            </div>
            <div align='center' class='form-title'><b>Creados por Médico</b></div>
            <?php

            $contador = 1;

            $resultado1 = $obj->ObtenerHallazgos($conx, $user);

            ?>
            <div class="contenidotable">
                <?php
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

                while ($datos1 = $resultado1->fetch_array()) {

                    $esteid = $datos1['id_hallazgo'];

                    $especialidad = $datos1['nom_especialidad'];

                    $creadoPor = $datos1['creado_por'];
                    $consulta_medicos = $obj->ObtenerMedicoID($conx, $creadoPor);
                    while($medicoos = $consulta_medicos->fetch_array()){
                        $medicoimp = $medicoos['nombre'];
                        $medicoimp2 = explode(" ", $medicoimp);
                    }
                    echo "<tr>";

                    echo "<td class='no'>" . $contador . "</td>";

                    echo "<td>";

                    echo $datos1['nombre'];

                    echo "</td>";

                    echo "<td>";

                    echo <<<ESP

                <b><a href="index.php?acc=vDetalles_Hallazgos&id=$esteid" 
                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 230 })"/>$especialidad</a></b>

            ESP;

                    echo "</td>";

                    echo "<td>";

                    echo "Dr. $medicoimp2[0] $medicoimp2[2]";

                    echo "</td>";

                    echo "<td>";

                    echo <<<VER

                <a href="index.php?acc=vVerHallazgo&id=$esteid"
                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 230 })"/><img src='./assets/images/search.png'/></a>

            VER;

                    echo "<a href='index.php?acc=vFormModHallazgo&id=" . $datos1['id_hallazgo'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_hallazgo('" . $contador . "','" . $datos1['id_hallazgo'] . "')><img src='./assets/images/trash.png'/></a> ";

                    echo "</td>";

                    echo "</tr>";



                    $contador++;
                } // del while

                echo <<<TABLA

                    </tbody>

                </table>

            TABLA;
                ?>
            </div>
            <?php

            ?>
            <div align='center' class='form-title'><b>Especialidad del Médico</b></div>
            <?php

            $resultado3 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

            $contador2 = 1;

            echo <<<TABLA

                        <table class="crud">

                            <thead>

                                <tr>

                                    <th class='no'>No.</th>

                                    <th>Nombre</th>

                                    <th>Especialidad</th>

                                    <th>Acciones</th>

                                </tr>

                            </thead>

                            <tbody>

                TABLA;

            while ($datos2 = $resultado3->fetch_array()) {

                $id_especialidad = $datos2['id_especialidad'];



                $resultado5 = $obj->ObtenerHallazgosGeneralesCat($conx, $id_especialidad);

                while ($datos3 = $resultado5->fetch_array()) {

                    $esteid = $datos3['id_hallazgo'];

                    $especialidad = $datos3['nom_especialidad'];



                    echo "<tr>";

                    echo "<td class='no'>" . $contador2 . "</td>";

                    echo "<td>";

                    echo $datos3['nombre'];

                    echo "</td>";

                    echo "<td >";

                    echo <<<ESP

                                            <b>$especialidad</b>

                                        ESP;

                    echo "</td>";

                    /*echo "<td>";

                                        echo $datos3['creado_por'];

                                echo "</td>";*/

                    echo "<td>";

                    echo <<<VER

                                        <a href="index.php?acc=vVerHallazgo&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 330 })"/><img src='./assets/images/search.png'/></a>

                                    VER;

                    //echo "<a href='index.php?acc=vFormModHallazgo&id=".$datos3['id_hallazgo']."'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_hallazgo('".$contador2."','".$datos3['id_hallazgo']."')><img src='./assets/images/trash.png'/></a> ";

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
            <div align='center' class='form-title'><b>Generales</b></div>
            <?php

            $contador4 = 1;

            $resultado4 = $obj->ObtenerHallazgosGenerales($conx);

            echo <<<TABLA

                    <table class='crud'>

                        <thead>

                            <tr>

                                <th class='no'>No.</th>

                                <th>Nombre</th>

                                <th>Especialidad</th>

                                <th>Acciones</th>

                            </tr>

                        </thead>

                        <tbody>

                TABLA;

            while ($datos4 = $resultado4->fetch_array()) {

                $esteid = $datos4['id_hallazgo'];

                $especialidad = $datos4['nom_especialidad'];



                echo "<tr>";

                echo "<td class='no'>" . $contador4 . "</td>";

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

                                        <a href="index.php?acc=vVerHallazgo&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 330 })"/><img src='./assets/images/search.png'/></a>

                                    VER;

                //echo "<a href='index.php?acc=vFormModHallazgo&id=".$datos4['id_hallazgo']."'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_hallazgo('".$contador4."','".$datos4['id_hallazgo']."')><img src='./assets/images/trash.png'/></a> ";

                echo "</td>";

                echo "</tr>";



                $contador4++;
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