<?php
// session_start();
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
    <title>INTERLAP | Ver detalles de cirugias</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias/vernew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            function fechaok($estafecha)
            {

                $result_day = substr($estafecha, 8, 2);

                $result_month = substr($estafecha, 5, 2);

                $result_year = substr($estafecha, 0, 4);



                if ($result_month == "01") {

                    $monthinletters = "Enero";
                }

                if ($result_month == "02") {

                    $monthinletters = "Febrero";
                }

                if ($result_month == "03") {

                    $monthinletters = "Marzo";
                }

                if ($result_month == "04") {

                    $monthinletters = "Abril";
                }

                if ($result_month == "05") {

                    $monthinletters = "Mayo";
                }

                if ($result_month == "06") {

                    $monthinletters = "Junio";
                }

                if ($result_month == "07") {

                    $monthinletters = "Julio";
                }

                if ($result_month == "08") {

                    $monthinletters = "Agosto";
                }

                if ($result_month == "09") {

                    $monthinletters = "Septiembre";
                }

                if ($result_month == "10") {

                    $monthinletters = "Octubre";
                }

                if ($result_month == "11") {

                    $monthinletters = "Noviembre";
                }

                if ($result_month == "12") {

                    $monthinletters = "Diciembre";
                }



                return $result_day . " de " . $monthinletters . " de " . $result_year;
            }
            $cuantascirugias = $resultado2;
            if ($cuantascirugias < 1) {
                echo "<div class='form-title'><span>No existe esta Cirugía Programada</span></div>";
                exit();
            } else {
                while ($datos = $resultado->fetch_array()) {
                    $nombre_pac = $datos['paciente'];
                    $fechacirugia = $datos['fechacirugia'];
                    $fechabuena = fechaok($fechacirugia);
                    $desde = $datos['desde'];
                    $hasta = $datos['hasta'];
                    $pid = $datos['pid'];
                    $tipodecirugia = $datos['tipodecirugia'];
                    $nombre_especifico = $datos['nombre_especifico'];
                    $cirujanoprincipal = $datos['cirujanoprincipal'];
                    $primerayudante = $datos['primerayudante'];
                    $segundoayudante = $datos['segundoayudante'];
                    $anestesiologo = $datos['anestesiologo'];
                    $enfermera = $datos['enfermera'];
                    $circulante = $datos['circulante'];
                    $id_cotizacion = $datos['id_cotizacion'];
                    $pagador = $datos['pagador'];
                    $tipo_paquete = $datos['tipo_paquete'];
                    $presupuesto = $datos['presupuesto'];
                    $quirofano = $datos['quirofano'];
                    $quienagrego = $datos['quienagrego'];
                    $fecha_creacion = $datos['fecha'];
                    $fechacreacion = fechaok($fecha_creacion);
                    $hora = $datos['hora'];
                    $modificado_por = $datos['modificado_por'];
                }
                $resultado3 = $obj->NombreCirujano($conx, $cirujanoprincipal);
                while ($ciru = $resultado3->fetch_array()) {
                    $nombrecirujano = $ciru['nombre'];
                }
                if ($primerayudante != "") {

                    $resultado4 = $obj->Nombre1erAyudante($conx, $primerayudante);

                    while ($ayu1 = $resultado4->fetch_array()) {

                        $nombreprimer = $ayu1['nombre'];
                    }
                } else {

                    $nombreprimer = "";
                }

                if ($segundoayudante != "") {

                    $resultado5 = $obj->Nombre2doAyudante($conx, $segundoayudante);

                    while ($ayu2 = $resultado5->fetch_array()) {

                        $nombresegundo = $ayu2['nombre'];
                    }
                } else {

                    $nombresegundo = "";
                }



                if ($anestesiologo != "") {

                    $resultado6 = $obj->NombreAnestesiologo($conx, $anestesiologo);

                    while ($anes = $resultado6->fetch_array()) {

                        $nombreanestesiologo = $anes['nombre'];
                    }
                } else {

                    $nombreanestesiologo = "";
                }



                if ($enfermera != "") {

                    $resultado7 = $obj->NombreEnfermera($conx, $enfermera);

                    while ($enf = $resultado7->fetch_array()) {

                        $nombreenfermera = $enf['nombre'];
                    }
                } else {

                    $nombreenfermera = "";
                }

                if ($circulante != "") {
                    $resultado77 = $obj->NombreEnfermera($conx, $circulante);
                    while ($enf = $resultado77->fetch_array()) {
                        $nombreecirculante = $enf['nombre'];
                    }
                } else {
                    $nombreecirculante = "";
                }

                $resultado13 = $obj->ObtenerQuienAgrego($conx, $quienagrego);
                while ($data13 = $resultado13->fetch_array()) {
                    $nombre_quien = $data13['nombre'];
                    $apellido_quien = $data13['apellido'];
                }
                $nombre_completo_quien = $nombre_quien." ".$apellido_quien;
            ?>
                <div class="contenidoarriba">
                    <div class="form-title2">
                        <span>Ver detalles de
                            la Cirugía
                        </span>
                    </div><hr>
                </div><br />
                <div class="contenedorprincipalbajo">
                    <div class="contenidoabajo">
                        <div class="recuadro">
                            <div class="flex">
                                <span class="form-label">Fecha de la Cirugía:</span>
                                <?php echo $fechabuena; ?>
                            </div>
                            <div class="flex">
                                <span class="form-label">Desde:</span>
                                <?php echo $desde; ?>
                                <span class="form-label">Hasta:</span>
                                <?php echo $hasta; ?>
                            </div>
                            <div class="flex">
                                <span class="form-label">Paciente:</span>
                                <?php echo $nombre_pac; ?>
                            </div>
                            <span class="form-label">ID No: Pendiente</span>
                            <span class="form-label">Email: Pendiente</span>
                            <span class="form-label">País: Pendiente</span>
                            <span class="form-label">Tipo de Cirugía</span>
                            <?php
                            if ($nombre_especifico != "") {
                                echo <<<SURGERY
                                        $nombre_especifico
                                    SURGERY;
                            } else {
                                echo <<<SURGERY
                                        $tipodecirugia
                                    SURGERY;
                            }
                            ?>
                        </div>
                        <div class="recuadro">
                            <h4 align='center'>STAFF MEDICO</h4>
                            <span class="form-label">Cirujano principal</span>
                            <?php echo $nombrecirujano; ?>
                            <span class="form-label">Primer ayudante</span>
                            <?php echo $nombreprimer; ?>
                            <span class="form-label">Segundo ayudante</span>
                            <?php echo $nombresegundo; ?>
                            <span class="form-label">Anestesiólogo</span>
                            <?php echo $nombreanestesiologo; ?>
                            <span class="form-label">Enfermera(o) Instrumentista</span>
                            <?php echo $nombreenfermera; ?>
                            <span class="form-label">Enfermera(o) Circulante</span>
                            <?php echo $nombreecirculante; ?>
                        </div>
                    </div>
                    <div class="recuadro">
                        <div class="flex flexres">
                            <span class="form-label">Quirófano: </span>
                            <?php echo $quirofano; ?>
                            <?php if($rol == 1 || $rol == 2){ ?>
                                <span class="form-label">Pagador: </span>
                                <?php echo $pagador; ?>
                                <span class="form-label">Tipo de Paquete: </span>
                                <?php echo $tipo_paquete; ?>
                                <span class="form-label">Presupuesto: </span>
                                <?php echo "$$presupuesto"; ?>
                            <?php } ?>
                        </div>
                    </div>
                    <?php if($rol == 1 || $rol == 2 || $rol == 9){ ?>
                        <div class="recuadro">
                            <div class="flex flexres">
                                <div align="center">Creada el <?php echo $fechacreacion; ?> a las <?php echo $hora; ?><br /> por <?php echo $nombre_completo_quien; ?></div>
                                <?php if($rol == 1 && ($modificado_por != "" || $modificado_por != NULL)){ ?>
                                    <br />
                                    <div align="center">
                                        Modificada por:<br />
                                        <?php
                                            $datos_tabla = [];
                                            $patron = '/\((.+?)\s-\s(.+?)\)/';

                                            if (preg_match_all($patron, $modificado_por, $coincidencias)) {
                                                $num_registros = count($coincidencias[1]);
                                                
                                                for ($i = 0; $i < $num_registros; $i++) {
                                                    $nombre_completo = trim($coincidencias[1][$i]);
                                                    $fecha_hora_completa = trim($coincidencias[2][$i]);
                                                    
                                                    $pos_espacio = strrpos($fecha_hora_completa, ' ');
                                                    
                                                    if ($pos_espacio !== false) {
                                                        $fecha = substr($fecha_hora_completa, 0, $pos_espacio);
                                                        $hora = substr($fecha_hora_completa, $pos_espacio + 1);
                                                    } else {
                                                        $fecha = $fecha_hora_completa;
                                                        $hora = 'N/A';
                                                    }
                                                    
                                                    $datos_tabla[] = [
                                                        'nombre' => $nombre_completo,
                                                        'fecha' => $fecha,
                                                        'hora' => $hora
                                                    ];
                                                }
                                            }

                                            usort($datos_tabla, function($a, $b) {
                                                $timestamp_a = strtotime($a['fecha'] . ' ' . $a['hora']);
                                                $timestamp_b = strtotime($b['fecha'] . ' ' . $b['hora']);

                                                // Usar operador de nave espacial (b <=> a) para orden descendente
                                                return $timestamp_b <=> $timestamp_a;
                                            });
                                        ?>

                                        <table cellpadding="5" cellspacing="5">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Fecha</th>
                                                    <th>Hora</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach ($datos_tabla as $fila): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                                    <td><?php echo htmlspecialchars($fila['fecha']); ?></td>
                                                    <td><?php echo htmlspecialchars($fila['hora']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php } ?>
                            </div>
                        </div><br />
                    <?php }else{ ?>
                        <br />
                    <?php } ?>
                    <?php
                    $detalles3 = $resultado10;
                    if ($detalles3 < 1) {
                        echo "<div align='center'>";
                        echo "<b>No se encuentran más detalles de la cirugía.</b>";
                        echo "</div>";
                    } else {
                        while ($detalles4 = $resultado9->fetch_array()) {
                            $id_detalles = $detalles4['id'];
                    ?>
                            <div class="recuadro">
                                <div class="flex">
                                    <span class="form-label">Cirugía: </span>
                                    <?php echo $detalles4['cirugia']; ?>
                                    <span class="form-label">Abordaje: </span>
                                    <?php echo $detalles4['tipo_cirugia']; ?>
                                    <span class="form-label">Paquete: </span>
                                    <?php echo $detalles4['paquete']; ?>
                                </div>
                                <div class="flex">
                                    <span class="form-label">Duración de Procedimiento: </span>
                                    <?php echo $detalles4['tiempo']; ?>
                                    <span class="form-label">Días de Estancia Hospitalaría: </span>
                                    <?php echo $detalles4['dias']; ?>

                                </div>
                                <div class="flex">
                                    <span class="form-label">Tipo de Anestesia: </span>
                                    <?php echo $detalles4['anestesia']; ?>
                                    <span class="form-label">Edad del Paciente: </span>
                                    <?php echo $detalles4['edad']; ?>

                                </div>
                                <div class="flex">
                                    <span class="form-label">Fecha de Cotización: </span>
                                    <?php echo $detalles4['fecha']; ?>
                                    <span class="form-label">Médico Cotizante: </span>
                                    <?php echo $detalles4['usuario']; ?>
                                    <span class="form-label">Área a Utilizar: </span>
                                    <?php echo $detalles4['area_utilizar']; ?>
                                </div>
                                <div class="flex">
                                    <span class="form-label">Enfermedades que padece: </span>
                                    <?php echo $detalles4['enfermedades']; ?>
                                    <span class="form-label">Equipo de Electrocirugía Requerido: </span>
                                    <?php echo $detalles4['equipo_coagulacion']; ?>
                                </div>
                                <div class="flex">
                                    <span class="form-label">Otro Equipo Requerido: </span>
                                    <?php echo $detalles4['otro_equipo']; ?>
                                    <?php
                                    if (array_key_exists('administrador', $_SESSION)) {
                                    ?>
                                        <span class="form-label">Monto</span>
                                        <?php echo $detalles4['monto']; ?>
                                        <?php
                                        if ($id_cotizacion != "0") {
                                        ?>
                                            <span class="form-label">ID Cotización:</span>
                                            <?php echo $id_cotizacion; ?>
                                    <?php
                                        }
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="cont">
                                <div class="form-title small">
                                    <span>Antibióticos, medicamentos o insumos especiales requeridos</span>
                                </div>
                                <div class="contenedores_tabla">
                                    <table class="crud2">
                                        <thead>
                                            <tr>
                                                <th>Cant</th>
                                                <th>Código</th>
                                                <th>Nombre</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado11 = $obj->NecesidadesCirugia1($conx, $id_detalles);
                                            while ($nec_cirugia2 = $resultado11->fetch_array()) {
                                                $cantidad = $nec_cirugia2['cantidad'];
                                                $codigo = $nec_cirugia2['codigo'];
                                                $nombre = $nec_cirugia2['nombre'];
                                                $precio = $nec_cirugia2['precio'];
                                                $total = (float)$precio * (float)$cantidad;
                                                echo "<tr>";
                                                echo "<td>" . $cantidad . "</td>";
                                                echo "<td>" . $codigo . "</td>";
                                                echo "<td>" . $nombre . "</td>";
                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="form-title small">
                                    <span>Equipo, Servicio o Examen</span>
                                </div>
                                <div class="contenedores_tabla">
                                    <table class="crud2">
                                        <thead>
                                            <tr>
                                                <th>Cant</th>
                                                <th>Código</th>
                                                <th>Nombre</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $resultado12 = $obj->NecesidadesCirugia2($conx, $id_detalles);
                                            while ($nec_cirugia4 = $resultado12->fetch_array()) {
                                                $cantidad = $nec_cirugia2['cantidad'];
                                                $codigo = $nec_cirugia2['codigo'];
                                                $nombre = $nec_cirugia2['nombre'];
                                                $precio = $nec_cirugia2['precio'];
                                                $total = (float)$precio * (float)$cantidad;
                                                echo "<tr>";
                                                    echo "<td>" . $cantidad . "</td>";
                                                    echo "<td>" . $codigo . "</td>";
                                                    echo "<td>" . $nombre . "</td>";
                                                echo "</tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>