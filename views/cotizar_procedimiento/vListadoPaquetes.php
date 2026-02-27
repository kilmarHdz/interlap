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
    <title>INTERLAP | Listado de paquetes</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/medicos/medicosnew.css">
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type='text/javascript' src='./assets/js/cotizar_procedimiento/dataTableConfig_pres.js'></script>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/borrar_paquete_preestablecido.js"></script>

</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Paquetes Preestablecidos</div>
            <div class="action-buttons">
                <a href="index.php?acc=vAddFormPaquetePreestablecido" class="btn-primary">
                    Agregar
                </a>
            </div>
            <div class="contenedortable">
                <table class="crud_paquetes table display">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cirugía</th>
                            <th>Especialidad</th>
                            <th>Presupuesto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $contador = 1;
                        while ($datos1 = $resultado1->fetch_array()) {
                            $id = $datos1['id'];
                            $cirugia = $datos1['cirugia'];
                            $especialidad = $datos1['especialidad'];
                            $precio = $datos1['precio'];
                            echo "<tr>";
                            echo "<td>" . $contador . "</td>";
                            echo "<td>";
                            echo $cirugia;
                            echo "</td>";
                            echo "<td>";
                            echo $especialidad;
                            echo "</td>";
                            echo "<td>";
                            echo 'US$' . $precio;
                            echo "</td>";
                            echo "<td>";

                            echo <<<ACC

                                <a href="index.php?acc=vVerPaquetes&id=$id" 
                                onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 800, minHeight: 550 })" 
                                style="text-decoration:none;"/><img src="./assets/images/search.png" border="0"></a>

                            ACC;

                            if ($user == 'admin' || $user == 'drarias' || $user == 'gerencia' || $user == 'aarias') {

                                echo <<<ACC

                                    <a href="javascript:void(0)" onclick="window.open('index.php?acc=vPaquetePDF&id=$id', 'impordlab',  'width=800,height=550,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/pdfmini.png' width="15px" height="15px" border='0'/></a>

                                    <a href="javascript:void(0)" onclick="window.open('index.php?acc=vPaquetePDF_Enfermeria&id=$id', 'impordlab',  'width=800,height=550,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/proced_enfermeria.png' width="15px" height="15px" border='0'/></a>

                                    <a href="javascript:void(0)" onclick="window.open('index.php?acc=vPaquetePDF2&id=$id', 'impordlab',  'width=800,height=550,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/pdf2.png' width="15px" height="15px" border='0'/></a>

                                ACC;

                                echo "<a href='index.php?acc=vFormModPaquetePres&id=" . $datos1['id'] . "'><img src='./assets/images/editmini.png'/></a> <a href='javascript:void(0);' onclick=borrar_paquete_preestablecido('" . $contador . "','" . $id . "')><img src='./assets/images/trash.png'/></a> ";
                            }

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