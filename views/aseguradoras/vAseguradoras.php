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
    <title>INTERLAP | Aseguradoras</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type='text/javascript' src='./assets/js/habitaciones/dataTableConfig_esp.js'></script>
    <script type="text/javascript" src="./assets/js/aseguradoras/borrar_aseguradora.js"></script>
    <link rel="stylesheet" href="assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div align='center'>
                <h2 class="form-title">Aseguradoras</h2>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vFormAddAseguradora" class="btn-primary">Agregar</a>
            </div>
            <div class="contenidotableesta">
                <table class="crud display">
                    <thead>
                        <tr>
                            <th>N°</th>

                            <th>Nombre</th>

                            <th>Contacto</th>

                            <th>Tel. Hábiles</th>

                            <th>Tel. No Hábiles</th>

                            <th>Email</th>

                            <th>Acc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        while ($datos1 = $resultado1->fetch_array()) {

                            $id = $datos1['id'];

                            $nombre = $datos1['nombre_aseguradora'];

                            $contacto = $datos1['nombre_contacto'];

                            $tel_habiles = $datos1['telefono_habiles'];

                            $tel_nohabiles = $datos1['telefono_nohabiles'];

                            $email = $datos1['email'];



                            echo "<tr>";

                            echo "<td>" . $contador . "</td>";

                            echo "<td>";

                            echo $nombre;

                            echo "</td>";

                            echo "<td>";

                            echo $contacto;

                            echo "</td>";

                            echo "<td>";

                            echo $tel_habiles;

                            echo "</td>";

                            echo "<td>";

                            echo $tel_nohabiles;

                            echo "</td>";

                            echo "<td>";

                            echo $email;

                            echo "</td>";

                            echo "<td>";

                            echo <<<VER
                
                                <a href="index.php?acc=vVerAseguradora&id=$id" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 500, minHeight: 400 })" /><img src='./assets/images/search.png'/></a>
                
                            VER;

                            echo "<a href='index.php?acc=vFormModAseguradora&id=" . $datos1['id'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_aseguradora('" . $contador . "','" . $datos1['id'] . "')><img src='./assets/images/trash.png'/></a> ";

                            echo "</td>";

                            echo "</tr>";



                            $contador++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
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