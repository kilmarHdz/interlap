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
    <title>INTERLAP | Notas de Enfermeria</title>
    
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/notas_enfermeria/notas_new.css">

    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/notas_enfermeria/borrar_nota_enf.js"></script>
</head>
<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
                if (array_key_exists('proced', $_GET) && $_GET['proced'] != "") {
                    if ($numinfo == 0) {
                        echo "No existe este Grupo<br /><br />";
                    } else {
                        while ($datoss = $resultado1->fetch_array()) {
                            $pid = $datoss['pid'];
                            $fechacirugia = $datoss['fechacirugia'];
                            $tipodecirugia = $datoss['tipodecirugia'];
                            $fechayabuena = fechaok($fechacirugia);
                            $habitacion = $datoss['habitacion'];
                        }

                        $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
                        while ($info = $resultado2->fetch_array()) {
                            $nombre1 = $info['nombre1'];
                            $nombre2 = $info['nombre2'];
                            $apellido1 = $info['apellido1'];
                            $apellido2 = $info['apellido2'];
                            $fechanac = $info['fechanac'];
                        }

                        $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
                        $edad = calcage($fechanac);

                        if ($edad == 0) {
                            $mostraredad = "Menos de un año";
                        } else {
                            if ($edad < 0) {
                                $mostraredad = "No definida";
                            } else {
                                $mostraredad = $edad . " Años";
                            }
                        }
            ?>
                        <div class="titulosecundario" align='center'>
                            <label class="form-title">Grupo de Notas de Enf. de <?php echo $nombrepaciente ?></label><br>
                            <label for="form-label">Grupo del <?php echo $fechayabuena ?></label><br>
                            <label for="form-label" style="color:#3680c5;">Habitación <?php echo $habitacion ?></label>
                        </div>
                        <div class="action-buttons">
                            <?php
                                if ($rol == 5 || $rol == 6) {
                                } else {
                            ?>
                                    <a href='index.php?acc=vFormAddNota&id=<?php echo $proced ?>'
                                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 800, minHeight: 580 })"
                                        class="btn-primary">NUEVO REGISTRO
                                    </a>
                            <?php
                                }
                            ?>
                            <a href="index.php?acc=vNotas&pid=<?php echo $pid ?>" class="btn-secondary">ÍNDICE DE GRUPOS</a>
                        </div>
                        <?php
                            if ($ressignos < 1) {
                                echo "<label class='form-title'>Sin Registros de Notas de Enfermería</label><br /><br />";
                            } else {
                                echo <<<IMPRIMIR
                                    <form method="post" action="views/notas_enfermeria/vNotasPDF.php" target="_blank">
                                        <input type="hidden" name="proced" id="proced" value="$proced">
                                        <b>NOTAS DE ENFERMERIA</b> <input type="image" src="./assets/images/pdfmini.png" value="GENERAR PDF">
                                    </form>
                                IMPRIMIR;
                        ?>
                        <div class="scroltable">
                            <table border="0" cellpadding='0' cellspacng='0' class="crud">
                                <thead>
                                    <tr>
                                        <th class="nota">Nota</th>
                                        <th class="fechatd"><b>Fecha/Hora</b></th>
                                        <th><b>Notas de enfermería</b></th>
                                        <th><b>Usuario</b></th>
                                        <?php
                                            if($rol == 1 || $rol == 9 || $rol == 2){
                                                echo "<th class='fechatd'><b>Fecha/Hora Auto.</b></th>";
                                            }
                                        ?>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $counter = $ressignos;
                                        while ($mostrarsignos = $resultado3->fetch_array()) {
                                            $notaid = $mostrarsignos['id'];
                                            $fecha_manual = $mostrarsignos['fecha_manual'];
                                            $hora_manual = $mostrarsignos['hora_manual'];
                                            $fecha_auto = $mostrarsignos['fecha_auto'];
                                            $hora_auto = $mostrarsignos['hora_auto'];
                                            $estecontenido = $mostrarsignos['contenido'];
                                            $esteusuario = $mostrarsignos['usuario'];
                                            $estafecha_manual = fechanice($fecha_manual);
                                            $estahora_manual = substr($hora_manual, 0, 5);
                                            $estafecha_auto = fechanice($fecha_auto);
                                            $estahora_auto = substr($hora_auto, 0, 5);
                                            $nombremedico = $obj->medicosname($conx, $esteusuario);
                                            $nombres = explode(" ", $nombremedico);
                                            $nombre_corto = $nombres[0] . (isset($nombres[1]) ? " " . $nombres[1] : "");
                                            $hoy = date("Y-m-d");

                                            echo <<<printestesignoo
                                                <tr>
                                                    <td align="center" style="color:#000;" class="nota">$counter
                                            printestesignoo;
                                                        if($rol == 1){
                                                            echo <<<estooo
                                                                <a href="index.php?acc=vFormModNota&id=$notaid&proced=$proced" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 800, objectHeight: 580 } )" /><img src='./assets/images/editmini.png' border='0'></a>
                                                                <a href='javascript: void(0);' onclick=borrar_nota_enf('$counter','$notaid')><img src='./assets/images/trash.png' border='0'></a>
                                                            estooo;
                                                        }else if($rol == 3){
                                                            if(($user == $esteusuario) && ($fecha_manual == $hoy)){
                                                                echo <<<estooo
                                                                    <a href="index.php?acc=vFormModNota&id=$notaid&proced=$proced" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 800, objectHeight: 580 } )" /><img src='./assets/images/editmini.png' border='0'></a>
                                                                    <a href='javascript: void(0);' onclick=borrar_nota_enf('$counter','$notaid')><img src='./assets/images/trash.png' border='0'></a>
                                                                estooo;
                                                            }
                                                        }
                                            echo <<<printestesignoo
                                                    </td>
                                                    <td valign="top" class="fechatd"><div align="center" class="textoazul2">$estafecha_manual $estahora_manual</div></td>
                                                    <td valign="top" class="estatabla"><div align="center" class="textoazul2">$estecontenido</div></td>
                                                    <td valign="top" class="estatabla"><div align="center" class="textoazul2 cursiva-gris">Enf. $nombre_corto</div></td>
                                            printestesignoo;
                                                    if($rol == 1 || $rol == 9 || $rol == 2){
                                                        echo <<<TD
                                                            <td valign="top" class="fechatd"><div align="center" class="textoazul2">$estafecha_auto $estahora_auto</div></td>
                                                        TD;
                                                    }
                                            echo <<<printestesignoo
                                                </tr>
                                            printestesignoo;
                                            $counter--;
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    }
                    ?>
            <?php
                }
            }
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