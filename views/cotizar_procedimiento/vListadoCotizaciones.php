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
    <title>INTERLAP | Ver Solicitudes</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/solinew.css">
    <script type='text/javascript' src='./assets/js/cotizar_procedimiento/dataTableConfig_auto.js'></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/borrar_cotizacion.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/enviar_mail_med.js"></script>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>SOLICITUDES DE COTIZACIÓN</span>
                </div>
            </div>
            <div class="contenidotodo">
                <?php
                if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10) {

                    function fechanice($fecha)
                    {
                        list($a, $m, $d) = explode("-", $fecha);
                        $fecha = $d . "-" . $m . "-" . $a;
                        return $fecha;
                    }
                    $resultado = $obj->ObtenerCotizacionesAll($conx);
                ?>
                    <table class="crud table display">
                        <thead>
                            <tr>
                                <th>ID</th>

                                <th>Fecha</th>

                                <!-- <th>Solicitante</th> -->

                                <th>Cirugía</th>

                                <th>Médico</th>

                                <th>Programada</th>

                                <th>Presupuesto dado</th>

                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            while ($datos = $resultado->fetch_array()) {
                            ?>
                                <tr>
                                    <?php
                                    $id = $datos['id'];
                                    $cirugia = $datos['cirugia'];
                                    $usuario = $datos['usuario'];
                                    $fecha = $datos['fecha'];
                                    $monto = $datos['monto'];
                                    $especialidad = $datos['especialidad'];
                                    $programada = $datos['programada'];
                                    $enviado = $datos['enviado'];
                                    $mostrarfecha = fechanice($fecha);

                                    $resultado2 = $obj->ObtenerDatosMedico2($conx, $usuario);
                                    while ($med = $resultado2->fetch_array()) {
                                        $medico = $med['nombre'];
                                    }
                                    $medico2 = explode(" ", $medico);
                                    ?>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo $mostrarfecha; ?></td>

                                    <td><?php echo $cirugia; ?></td>
                                    <?php
                                    $med2 = $obj->CantObtenerDatosMedico2($conx, $usuario);
                                    if ($med2 == 0) {
                                        echo "<td>-</td>";
                                    } else {
                                        $nombre = isset($medico2[0]) ? $medico2[0] : '';
                                        $apellido = isset($medico2[2]) ? $medico2[2] : '';
                                        echo "<td>Dr. $nombre $apellido</td>";
                                    }
                                    if ($programada == "Si") {
                                        echo "<td><img src='./assets/images/valid.png'></td>";
                                    } else {
                                        echo "<td><img src='./assets/images/guion.png' width='25px' height='15px'></td>";
                                    }
                                    ?>
                                    <td>
                                        <a href="index.php?acc=vFormModMonto&id=<?php echo $id ?>" 
                                        onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 500, objectHeight: 300 } )">
                                            US$ <?php echo $monto; ?></a>
                                    </td>
                                    <td>
                                        <?php
                                        if ($especialidad == "Cirugia General" || $especialidad == "Ginecologia" || $especialidad == "Cirugia Bariatrica" || $especialidad == "Coloproctologia" || $especialidad == "Urologia" || $especialidad == "Ortopedia" || $especialidad == "Neurocirugia" || $especialidad == "Cirugia Plastica" || $especialidad == "ORL" || $especialidad == "Otra Especialidad") {
                                        ?>
                                            <a href="index.php?acc=vVerCotizacion2&id=<?php echo $id ?>" style="text-decoration:none;" target="_blank">
                                                <img src="./assets/images/search.png" border="0">
                                            </a>
                                            <a href="javascript:void(0)" onclick="window.open('views/cotizar_procedimiento/vImprimirPDF2.php?id=<?php echo $id ?>', 'impordlab',  
                                            'width=800,height=550,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')">
                                                <img src='./assets/images/pdfmini.png' width="15px" height="15px" border='0' />
                                            </a>

                                            <a href="index.php?acc=vAddCirugiaSinExp&id=<?php echo $id ?>" style="text-decoration:none;" target="_blank">
                                                <img src="./assets/images/bisturi.png" width="20px" height="15px" border="0">
                                            </a>
                                        <?php
                                        } else {
                                        ?>
                                            <a href="index.php?acc=vVerCotizacion1&id=<?php echo $id ?>&role=<?php echo $rol ?>" style="text-decoration:none;" target="_blank">
                                                <img src="./assets/images/search.png" border="0">
                                            </a>

                                            <a href="javascript:void(0)" onclick="window.open('./views/cotizar_procedimiento/vImprimirPDF.php?id=<?php echo $id ?>', 'impordlab',  
                                            'width=800,height=550,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')">
                                                <img src='./assets/images/pdfmini.png' width="15px" height="15px" border='0' />
                                            </a>

                                            <a href="index.php?acc=vAddCirugiaSinExp&id=<?php echo $id ?>" style="text-decoration:none;" target="_blank">
                                                <img src="./assets/images/bisturi.png" width="20px" height="15px" border="0">
                                            </a>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if (($programada != "Si") && ($user == 'admin' || $user == 'drarias' || $user == 'eamaya' || $user == 'gerencia' || $user == 'jcruz' || $user == 'aarias')) {

                                            echo <<<ESTOOO
                                                <a href='javascript: void(0);' onclick=borrar_cotizacion('$id')><img src='./assets/images/trash.png'/></a>
                                            ESTOOO;
                                        }
                                        if ($enviado == "" && $med2 != 0) {
                                            echo <<<ESTOOO
                                                <a href='javascript: void(0);' onclick=enviar_mail_medico('$id')><img src='./assets/images/mail_rojo.jpg' width="20px" height="15px"/></a> 
                                            ESTOOO;
                                        } else if ($enviado == "s" && $med2 != 0) {
                                            echo <<<ESTOOO
                                                <img src='./assets/images/mail_azul.png' width="20px" height="15px"/>
                                            ESTOOO;
                                        }
                                        if ($programada != "Si") {
                                            echo <<<EDIT
                                                <a href="index.php?acc=vModificarCotizacion&id=$id" target="_blank" /><img src='./assets/images/editmini.png'/></a>
                                            EDIT;
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>

                        </tbody>
                    </table>
                    <!-- termina primera tabla -->
                <?php
                } //if principal de roles
                else if ($rol == 3) {
                    function fechanice($fecha)
                    {
                        list($a, $m, $d) = explode("-", $fecha);
                        $fecha = $d . "-" . $m . "-" . $a;
                        return $fecha;
                    }

                    $resultado = $obj->ObtenerCotizacionesAll($conx);
                ?>
                    <table class="crud table display">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Cirugía</th>
                                <th>Médico</th>
                                <th>Programada</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($datos = $resultado->fetch_array()) {
                                $id = $datos['id'];
                                $cirugia = $datos['cirugia'];
                                $usuario = $datos['usuario'];
                                $fecha = $datos['fecha'];
                                $monto = $datos['monto'];
                                $especialidad = $datos['especialidad'];
                                $programada = $datos['programada'];
                                $enviado = $datos['enviado'];

                                // Manejar la fecha
                                $mostrarfecha = fechanice($fecha);

                                // Obtener datos del médico
                                $resultado2 = $obj->ObtenerDatosMedico2($conx, $usuario);
                                $medico = '';
                                while ($med = $resultado2->fetch_array()) {
                                    $medico = $med['nombre'];
                                }
                                $medico2 = explode(" ", $medico);

                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($id) . "</td>";
                                echo "<td>" . htmlspecialchars($mostrarfecha) . "</td>";
                                echo "<td>" . htmlspecialchars($cirugia) . "</td>";

                                // Manejar el nombre del médico de forma segura
                                if (!empty($medico)) {
                                    if (isset($medico2[0]) && isset($medico2[2])) {
                                        echo "<td>Dr. {$medico2[0]} {$medico2[2]}</td>";
                                    } else {
                                        echo "<td>Dr. " . htmlspecialchars(implode(' ', $medico2)) . "</td>";
                                    }
                                } else {
                                    echo "<td></td>";
                                }

                                // Manejar el estado de programación
                                echo "<td align='center'>";
                                if ($programada == "Si") {
                                    echo "<img src='./assets/images/valid.png' alt='Programada'>";
                                } else {
                                    echo "<img src='./assets/images/guion.png' width='25px' height='15px' alt='No programada'>";
                                }
                                echo "</td>";


                                echo "<td align='center'>";
                                $href = (!empty($especialidad) && (
                                    $especialidad == "Cirugia General" || $especialidad == "Ginecologia" ||
                                    $especialidad == "Cirugia Bariatrica" || $especialidad == "Coloproctologia" ||
                                    $especialidad == "Urologia" || $especialidad == "Ortopedia" ||
                                    $especialidad == "Neurocirugia" || $especialidad == "Cirugia Plastica" ||
                                    $especialidad == "ORL" || $especialidad == "Otra Especialidad"))
                                    ? "index.php?acc=vVerCotizacion2_Enf&id=$id"
                                    : "index.php?acc=vVerCotizacion1_Enf&id=$id&role=$rol";
                                echo "<a href='$href' style='text-decoration:none;' target='_blank'>";
                                echo "<img src='./assets/images/search.png' border='0'></a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                <?php
                } else {
                    function fechanice($fecha)
                    {

                        list($a, $m, $d) = explode("-", $fecha);

                        $fecha = $d . "-" . $m . "-" . $a;

                        return $fecha;
                    }



                    $resultado = $obj->ObtenerCotizacionesAllNoAdmins($conx, $user);
                ?>
                    <table class="crud table display">
                        <thead>
                            <tr>
                                <th>ID</th>

                                <th>Fecha</th>

                                <!-- <th>Solicitante</th> -->

                                <th>Cirugía</th>

                                <th>Médico</th>

                                <th>Programada</th>

                                <th>Presupuesto dado</th>

                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($datos = $resultado->fetch_array()) {

                                $id = $datos['id'];

                                $cirugia = $datos['cirugia'];

                                $usuario = $datos['usuario'];

                                $fecha = $datos['fecha'];

                                $monto = $datos['monto'];

                                $especialidad = $datos['especialidad'];

                                $programada = $datos['programada'];

                                $mostrarfecha = fechanice($fecha);



                                $resultado2 = $obj->ObtenerDatosMedico2($conx, $usuario);

                                while ($med = $resultado2->fetch_array()) {

                                    $medico = $med['nombre'];
                                }
                                $medico2 = explode(" ", $medico);


                                echo "<tr>";

                                echo "<td>" . $id . "</td>";

                                echo "<td>";

                                echo $mostrarfecha;

                                echo "</td>";

                                // echo "<td>";

                                // echo $usuario;

                                // echo "</td>";

                                echo "<td>";

                                echo $cirugia;

                                echo "</td>";



                                $med2 = $obj->CantObtenerDatosMedico2($conx, $usuario);

                                if ($med2 == 0) {

                                    echo "<td align='center'>-</td>";
                                } else {

                                    echo "<td align='center'>Dr. $medico2[0] $medico2[2]</td>";
                                }

                                if ($programada == "Si") {

                                    echo "<td align='center'><img src='./assets/images/valid.png'></td>";
                                } else {

                                    echo "<td align='center'><img src='./assets/images/guion.png' width='25px' height='15px'></td>";
                                }



                                echo <<<printestee
                    
                                                        <td align="center">US$ $monto</a></td>
                    
                                                        <td align="center">
                    
                                                    printestee;



                                if ($especialidad == "Cirugia General" || $especialidad == "Ginecologia" || $especialidad == "Cirugia Bariatrica" || $especialidad == "Coloproctologia" || $especialidad == "Urologia" || $especialidad == "Ortopedia" || $especialidad == "Neurocirugia" || $especialidad == "Cirugia Plastica" || $especialidad == "ORL" || $especialidad == "Otra Especialidad") {

                                    echo <<<printestee2
                    
                                                            <a href="index.php?acc=vVerCotizacion2&id=$id" style="text-decoration:none;" target="_blank"/><img src="./assets/images/search.png" border="0"></a>
                    
                                                            printestee2;
                                } else {

                                    echo <<<printestee3
                    
                                                            <a href="index.php?acc=vVerCotizacion1&id=$id&role=$rol" style="text-decoration:none;" target="_blank"/><img src="./assets/images/search.png" border="0"></a>
                    
                                                            printestee3;
                                }

                                echo "</td>";

                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>