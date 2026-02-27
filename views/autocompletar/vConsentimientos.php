<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Consetimientos Medicos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

    <script type='text/javascript' src='./assets/js/autocompletar/dataTableConfig_auto.js'></script>

    <script type="text/javascript" src="./assets/js/autocompletar/eliminar_consentimiento.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Vista General de Consentimientos</h2>
            </div>
            <div class='action-buttons'>
                <a href="index.php?acc=vFormAddConsentimiento" class="btn-primary">Agregar Nuevo</a>
            </div>
            <div align='center' class="form-title"><b>Creados por Médico</b></div>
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
            $contador = 1;

            $resultado2 = $obj->ObtenerConsentimientosMedicos($conx);
            ?>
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
                    <?php
                    while ($datos = $resultado2->fetch_array()) {

                        $esteid = $datos['id_consentimiento'];

                        $especialidad = $datos['nom_especialidad'];

                        $creado_por = $datos['creado_por'];
                        $medico = $obj->obtenerusuarios($conx, $creado_por);
                        while($datosmedico = $medico->fetch_array()){
                            $nombreCompleto = $datosmedico['nombre'];
                        }

                        echo "<tr>";

                        echo "<td class='no'>" . $contador . "</td>";

                        echo "<td>";

                        echo $datos['nombre'];

                        echo "</td>";

                        echo "<td>";

                        echo <<<ESP

                            <b><a href="index.php?acc=vDetalles_Consentimiento&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 400, minHeight: 330 })" />$especialidad</a></b>

                        ESP;

                        echo "</td>";

                        echo "<td>";

                        echo obtenerNombreApellido($nombreCompleto);

                        echo "</td>";

                        echo "<td>";

                        echo <<<VER

                                    <a href="index.php?acc=vVerConsentimiento&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 600, objectHeight: 450 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                        echo "<a href='index.php?acc=vFormModConsentimiento&id=" . $datos['id_consentimiento'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_consentimiento('" . $contador . "','" . $datos['id_consentimiento'] . "')><img src='./assets/images/trash.png'/></a> ";

                        echo "</td>";

                        echo "</tr>";



                        $contador++;
                    }
                    ?>
                </tbody>
            </table>
            <div align='center' class="form-title"><b>Generales</b></div>
            <?php
            $contador2 = 1;

            $resultado4 = $obj->ObtenerConsentimientosAdmins($conx);
            ?>
            <table class="crud">
                <thead>
                    <tr>
                        <th class="no">No.</th>
                        <th>Nombre</th>
                        <th>Especialidad</th>
                        <th>Creado por</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($datos3 = $resultado4->fetch_array()) {

                        $esteid = $datos3['id_consentimiento'];

                        $especialidad = $datos3['nom_especialidad'];
                        $creado_por2 = $datos3['creado_por'];
                        $medico2 = $obj->obtenerusuarios($conx, $creado_por2);
                        $nombreCompleto2 = '';
                        while($datosmedico2 = $medico2->fetch_array()){
                            $nombreCompleto2 = $datosmedico2['nombre'];
                            if(empty($nombreCompleto2)){
                                $nombreCompleto2 = '';
                            }
                        }


                        echo "<tr>";

                        echo "<td class='no'>" . $contador2 . "</td>";

                        echo "<td>";

                        echo $datos3['nombre'];

                        echo "</td>";

                        echo "<td>";

                        if ($datos3['especialidad'] !== "") {

                            echo <<<ESP

                                            <b><a href="index.php?acc=vDetalles_Consentimiento&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 400, minHeight: 330 })" />$especialidad</a></b>

                                        ESP;
                        } else {

                            echo <<<ESP

                                <b><a href="index.php?acc=vDetalles_Consentimiento&id=$esteid" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 400, minHeight: 330 })" />TODOS</a></b>

                            ESP;
                        }

                        echo "</td>";

                        echo "<td>";

                        echo obtenerNombreApellido($nombreCompleto2);

                        echo "</td>";

                        echo "<td>";

                        echo <<<VER

                                    <a href="index.php?acc=vVerConsentimiento&id=$esteid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 600, objectHeight: 450 } )" /><img src='./assets/images/search.png'/></a>

                                VER;

                        echo "<a href='index.php?acc=vFormModConsentimiento&id=" . $datos3['id_consentimiento'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_consentimiento('" . $contador2 . "','" . $datos3['id_consentimiento'] . "')><img src='./assets/images/trash.png'/></a> ";

                        echo "</td>";

                        echo "</tr>";



                        $contador2++;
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
</body>

</html>