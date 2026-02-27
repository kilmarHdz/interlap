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
    <title>INTERLAP | Reporte Operatorios</title>
    <script type="text/javascript" src="./assets/js/reportes_operatorios/reportes_operatorios.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/reportes_operatorios/reportenew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "<div class='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a><br></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                        $fechanac = $info['fechanac'];
                    }

                    $edad = calcage($fechanac);

                    if ($edad == 0) {
                        $mostraredad = "Menos de 1 año";
                    } else {
                        if ($edad < 0) {
                            $mostraredad = "No def.";
                        } else {
                            $mostraredad = $edad . " Años";
                        }
                    }
                    echo "<div align='center' class='form-title'>Vista General Reportes Operatorios - Cirugía <b>" . $nombre1 . " " . $nombre2 . " " . $apellido1 . " " . $apellido2 . "</b> - " . $mostraredad . "</div>";
            ?>
                    <div class="action-buttons">
                        <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                        <a href='index.php?acc=vFormAddReporteOperatorio&pid=<?php echo $pid ?>' class="btn-secondary">AGREGAR REPORTE OP.</a>
                    </div>
                    <?php
                    if ($ressubsecuentes == 0) {
                        echo "<div class='form-title'>No hay Reportes Operatorios para este paciente.</div>";
                    } else {
                        echo "<div class='form-title'><b>Mostrando " . $ressubsecuentes . " Reportes Operatorios - Cirugía</b><br> Ordenados desde el más nuevo</div>";
                    ?>
                        <div class="contenedortable">
                            <table class="crud">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Operacion Practicada</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($estesubsec = $resultado2->fetch_array()) {
                                        $id = $estesubsec['id'];
                                        $fecha = fechaok($estesubsec['fecha_reporte']);
                                        $fecha2 = $estesubsec['fecha_reporte'];
                                        $fecha2_un_dia_antes = date('Y-m-d', strtotime($fecha2 . ' -1 day'));
                                        $esteuser = $estesubsec['usuario'];
                                        $id_cirugia = $estesubsec['id_cirugia'];
                                        $datos_cirugia = $obj->ObtenerDatosCirugia($conx, $id_cirugia);
                                        $tipodecirugia = null;

                                        if ($datos_cirugia && $datos_cirugia->num_rows > 0) {
                                            while ($fila = $datos_cirugia->fetch_array()) {
                                                $tipodecirugia = $fila['tipodecirugia'];
                                            }
                                        }

                                        if (empty($tipodecirugia) || empty($id_cirugia)) {
                                            $sql = "SELECT tipodecirugia 
                                            FROM cirugias 
                                            WHERE pid= '$pid' AND fechacirugia BETWEEN '$fecha2_un_dia_antes' AND '$fecha2'
                                            ORDER BY id DESC 
                                            LIMIT 1";
                                            $rescirugia = mysqli_query($conx, $sql);

                                            if ($rescirugia && $fila2 = $rescirugia->fetch_array()) {
                                                $tipodecirugia = $fila2['tipodecirugia'];
                                            } else {
                                                $tipodecirugia = "-";
                                            }
                                        }

                                        // echo "fecha 2: " . $fecha2 . " - fecha 2 un dia antes: " . $fecha2_un_dia_antes . "<br>";
                                        echo "<tr>";
                                        echo "<td>$id</td>";
                                        echo "<td>Reporte del $fecha</td>";
                                        echo "<td>$tipodecirugia</td>";
                                        echo "<td>";
                                        if ($rol == 1 || $rol == 2) {
                                            echo <<<ESTOSENLACES
                                                <a href="index.php?acc=vVerReporteOperatorio&id=$id&id_cirugia=$id_cirugia"><img src="./assets/images/search.png" border="0"></a>
                                                <a href='index.php?acc=vFormModReporteOperatorio&id=$id&id_cirugia=$id_cirugia'><img src="./assets/images/editmini.png" border="0"></a>
                                                <a href='#' onclick=borrar_reporte_operatorio('$id')><img src='./assets/images/trash.png'/></a>
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirReporteO&id=$id&id_cirugia=$id_cirugia', 'impresterepcirugiaa',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/printmini.png' border='0'/></a>
                                            ESTOSENLACES;
                                        } else if ($rol == 5) {
                                            echo <<<ESTOSENLACES
                                                <a href="index.php?acc=vVerReporteOperatorio&id=$id"><img src="./assets/images/search.png" border="0"></a>
                                                <a href='index.php?acc=vFormModReporteOperatorio&id=$id'><img src="./assets/images/editmini.png" border="0"></a>
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirReporteO&id=$id&id_cirugia=$id_cirugia', 'impresterepcirugiaa',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/printmini.png' border='0'/></a>
                                            ESTOSENLACES;
                                        } else if ($user == "smunos" || $user == "ycampos") {
                                            echo <<<ESTOSENLACES
                                                <a href="index.php?acc=vVerReporteOperatorio&id=$id"><img src="./assets/images/search.png" border="0"></a>
                                                <a href='index.php?acc=vFormModReporteOperatorio&id=$id'><img src="./assets/images/editmini.png" border="0"></a>
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirReporteO&id=$id&id_cirugia=$id_cirugia', 'impresterepcirugiaa',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/printmini.png' border='0'/></a>
                                            ESTOSENLACES;
                                        } else {
                                            echo <<<ESTOSENLACES
                                                <a href="index.php?acc=vVerReporteOperatorio&id=$id"><img src="./assets/images/search.png" border="0"></a> 
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirReporteO&id=$id&id_cirugia=$id_cirugia', 'impresterepcirugiaa',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/printmini.png' border='0'/></a>
                                            ESTOSENLACES;
                                        }
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
            <?php
                    }
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>