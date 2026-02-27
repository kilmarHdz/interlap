<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
include("../../models/conexion-latin1.php");

require_once("../../models/cotizar_procedimiento/mCotizacion.php");

require_once("../../controllers/functions.php");

$obj = new Cotizacion();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Imprimir Paquete</title>
    <link rel="stylesheet" href="../../assets/css/general.css">
    <link rel="stylesheet" href="../../assets/css/cotizar_procedimiento/pdfpaquetenew.css">
    <script type="text/javascript" src="../../assets/js/cotizar_procedimiento/imprimir_pdf.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                $id = $_GET['id'];



                $resultado1 = $obj->ObtenerDetallesCotizacionID($conx, $id);

                $rescheck = $obj->CantObtenerDetallesCotizacionID($conx, $id);
                if ($rescheck < 1) {
                    echo "<div class='form-label'>Lo sentimos, esta Cotización no está registrada</div>";
                } else {
                    while ($data = $resultado1->fetch_array()) {

                        $id_cotizar = $data['id'];

                        $especialidad = $data['especialidad'];

                        $cirugia = $data['cirugia'];

                        $paquete = $data['paquete'];

                        $tiempo = $data['tiempo'];

                        $dias = $data['dias'];

                        $anestesia = $data['anestesia'];

                        $edad = $data['edad'];

                        $enfermedades = $data['enfermedades'];

                        $otros = $data['otros'];

                        $info = $data['info'];

                        $fecha = $data['fecha'];

                        $usuario = $data['usuario'];

                        $abordaje = $data['tipo_cirugia'];

                        $otro_equipo = $data['otro_equipo'];

                        $equipo_coagulacion = $data['equipo_coagulacion'];

                        $area = $data['area_utilizar'];

                        $presupuesto = $data['monto'];
                    } // del while
                    $fechabuena = fechaok($fecha);

                    $estemedico = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where login='$usuario'"), 0);
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <img src="../../assets/images/logo1b.png" width="400px" height="110px" alt="" /><br />
                            <span>SOLICITUD DE COTIZACIÓN</span>
                        </div>
                        <div class="datos" align='center'>
                            <span><strong>Presupuesto:</strong> <?php echo 'US$ '.$presupuesto; ?></span>
                        </div><br />
                        <div class="datos" align='left'>
                            <span><strong>SOLICITANTE:</strong> <?php echo $estemedico; ?></span><br>
                            <span><strong>Fecha de solicitud:</strong> <?php echo $fechabuena; ?></span><br>
                            <span><strong>Procedimiento/Cirugía:</strong> <?php echo $cirugia; ?></span><br>
                            <span><strong>Tipo de Servicio:</strong> <?php echo $paquete; ?></span><br>
                            <span><strong>Duración de Procedimiento:</strong> <?php echo $tiempo; ?></span><br>
                            <span><strong>Días de estancia hospitalaria:</strong> <?php echo $dias; ?></span><br>
                            <span><strong>Tipo de anestesia:</strong> <?php echo $anestesia; ?></span><br>
                            <span><strong>Abordaje:</strong> <?php echo $abordaje; ?></span><br>
                            <span><strong>Área a Utilizar:</strong> <?php echo $area; ?></span><br>
                            <span><strong>Equipo de Electrocirugía Requerido:</strong> <?php echo $equipo_coagulacion; ?></span><br>
                            <span><strong>Otro Equipo Requerido:</strong> <?php echo $otro_equipo; ?></span><br>
                            <span><strong>Edad del paciente:</strong> <?php echo $edad; ?></span><br>
                            <span><strong>Enfermedades que padece:</strong> <?php echo $enfermedades; ?></span><br>
                        </div>
                        <br>
                        <div class="contenidoabajo">
                            <div class="datos" align='center'>
                                <div class="form-label" align='center'>Antibióticos, medicamentos o insumos especiales requeridos</div>

                            </div>
                            <div class="table-container">
                                <table>
                                    <thead>
                                        <tr>
                                            <th style="width: 10%; min-width: 50px;">Cant</th>
                                            <th style="width: 15%; min-width: 80px;">Código</th>
                                            <th style="width: 75%; min-width: 200px;">Nombre</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $resultado2 = $obj->ObtenerInsumosMedicamentosCotizacion($conx, $id_cotizar);

                                        while ($datos_table = $resultado2->fetch_array()) {
                                            $precio = $datos_table['precio'];

                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];

                                            $total = $precio * $cantidad;

                                            echo '<tr>';
                                            echo '  <td>' . $cantidad . '</td>';
                                            echo '  <td>' . $idinsumo . '</td>';
                                            echo '  <td>' . $nom_insumo . '</td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-container">
                                <div class="datos" align='center'>
                                    <div class="form-label" align='center'>Equipo, Servicio o Examen</div>
                                </div>
                                <table>
                                    <thead>
                                        <tr>
                                            <th style="width: 10%; min-width: 50px;">Cant</th>
                                            <th style="width: 15%; min-width: 80px;">Código</th>
                                            <th style="width: 75%; min-width: 200px;">Nombre</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $resultado3 = $obj->ObtenerExamenesEquipoServicioCotizacion($conx, $id_cotizar);

                                        while ($datos_table = $resultado3->fetch_array()) {
                                            $precio = $datos_table['precio'];

                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];

                                            $total = $precio * $cantidad;
                                            echo '<tr>';
                                            echo '  <td>' . $cantidad . '</td>';
                                            echo '  <td>' . $idinsumo . '</td>';
                                            echo '  <td>' . $nom_insumo . '</td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="datos" align='center'>
                                <div class="form-label" align='center'>Agregar información</div>
                                <span><?php echo $info; ?></span>
                                <div class="form-label" align='center'>Presupuesto Dado</div>
                                <span><?php echo 'US$' . $presupuesto; ?></span><br /><br />
                                <div class="form-label" align='center'>Condiciones</div>
                                <div class="datos" align='justify'>
                                    <p style="font-size: 13px;">Este presupuesto tiene una validez de 30 días, recuerde que los precios brindados son aproximados, puede haber reducción o incremento en el precio final. El costo total a cancelar solo se establece hasta después de haber brindado los servicios hospitalarios. Estos costos no incluyen honorarios médicos, gastos por procesamiento de biopsias, costos de exámenes de laboratorio o gabinete preoperatorios no detallados, costos de medicamentos o insumos especiales, a menos que sean detallados en la solicitud.</p>

                                    <p style="font-size: 13px;">Si el presupuesto anterior no satisface sus expectativas le ruego contactar directamente a la oficina de atención al médico, también puede escribir o llamar a la gerencia de la institución, con gusto haremos todo lo posible par ajustarnos a sus necesidades.</p>
                                </div>
                                <br />
                                <input type="button" name="btnImprimir" id="btnImprimir" class="new_btn_principal" value="Imprimir" onclick="imprimir_pdf()">
                            </div>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>

</html>