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
    <title>INTERLAP | Evaluacion de Cirugias</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

    <script type='text/javascript' src='./assets/js/evaluacion_cirugias/dataTableConfig_eva.js'></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">EVALUACION DE PROCEDIMIENTOS</h2>
                <span class="form-label">Ordenada desde las mas nuevas</span>
            </div>
            <div class="contenidotableesta">
                <table class="crud display">
                    <thead>
                        <tr>
                            <th class="no">ID</th>

                            <th>Paciente</th>

                            <th>Cirugía</th>

                            <th>Fecha Cirugía</th>

                            <th>Acciones</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        function obtenerNombreApellido($nombreCompleto)
                        {
                            $partes = explode(" ", trim($nombreCompleto));
                            if (empty($partes)) {
                                return "";
                            }
                            $nombre = $partes[0];
                            $apellido = isset($partes[1]) ? $partes[1] : "";
                            if (count($partes) >= 3) {
                                $apellido = $partes[2];
                            }
                            if (empty($apellido) && isset($partes[1])) {
                                $apellido = $partes[1];
                            }
                            return "$nombre $apellido";
                        }
                        $resultado1 = $obj->ObtenerEvaluacionesCirugia($conx);

                        while ($datos1 = $resultado1->fetch_array()) {

                            $cirugia = $datos1['cirugia'];



                            $resultado2 = $obj->ObtenerCirugias($conx, $cirugia);

                            while ($datos2 = $resultado2->fetch_array()) {

                                $pid = $datos2['pid'];

                                $fechacirugia = $datos2['fechacirugia'];

                                $tipodecirugia = $datos2['tipodecirugia'];
                            }



                            //$mostrarfechacirugia = fechanice($fechacirugia);



                            $resultado3 = $obj->ObtenerPacientes($conx, $pid);

                            while ($datos3 = $resultado3->fetch_array()) {

                                $nombrepaciente = $datos3['nombre1'] . " " . $datos3['nombre2'] . " " . $datos3['apellido1'] . " " . $datos3['apellido2'];
                            }



                            echo "<tr>";

                            echo "<td class='no'>" . $cirugia . "</td>";

                            echo "<td>";

                            echo obtenerNombreApellido($nombrepaciente);

                            echo "</td>";

                            echo "<td>";

                            echo $tipodecirugia;

                            echo "</td>";

                            echo "<td>";

                            echo $fechacirugia;

                            echo "</td>";

                            echo "<td>";

                            echo <<<VER
                                <form method="post" action="views/evaluacion_cirugias/vEvaluacionPDF.php" target="_blank">
                                    <input type="hidden" name="id" id="id" value="$cirugia">
                                    <a href="index.php?acc=vVerEvaluacion&id=$cirugia" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 800, minHeight: 550 })" />
                                        <img src='./assets/images/search.png'/>
                                    </a>
                                    <input type="image" src="./assets/images/pdfmini.png" width="20px" height="20px" value="GENERAR PDF">
                                </form>
                            VER;

                            echo "</td>";

                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <script>
            function openResponsiveHighslide(element, options) {
                const screenWidth = window.innerWidth;
                const screenHeight = window.innerHeight;
                const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
                const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

                return hs.htmlExpand(element, {
                    objectType: options.objectType || 'iframe',
                    width: width,
                    height: height
                });
            }
        </script>
    </div>
</body>

</html>