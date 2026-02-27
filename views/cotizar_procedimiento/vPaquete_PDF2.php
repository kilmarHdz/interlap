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
    <title>INTERLAP | Imprimir Paquete v2</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/pdfpaquetenew.css">
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/imprimir_pdf.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                $id = $_GET['id'];



                $resultado1 = $obj->PaquetePreestablecidoID($conx, $id);

                $rescheck = $obj->CantPaquetePreestablecidoID($conx, $id);
                if ($rescheck < 1) {
                    echo "<div class='form-label'>Lo sentimos, este Paquete de Cirugía  no está registrado</div>";
                } else {
                    while ($data = $resultado1->fetch_array()) {

                        $id = $data['id'];

                        $cirugia = $data['cirugia'];

                        $abordaje = $data['abordaje'];

                        $tiempo = $data['tiempo'];

                        $dias = $data['dias'];

                        $anestesia = $data['anestesia'];

                        $medicamentos = $data['medicamentos'];

                        $total_meds = $data['total_meds'];

                        $insumos = $data['insumos'];

                        $total_ins = $data['total_ins'];

                        $equipos = $data['equipos'];

                        $total_equi = $data['total_equi'];

                        $servicios = $data['servicios'];

                        $total_ser = $data['total_ser'];

                        $examenes = $data['examenes'];

                        $total_exa = $data['total_exa'];

                        $alimentos = $data['alimentos'];

                        $total_ali = $data['total_ali'];

                        $precio = $data['precio'];

                        $condiciones = $data['condiciones'];
                    } // del while
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <img src="./assets/images/logo1b.png" width="400px" height="110px" alt="" /><br />
                            <span>Paquete de Cirugía Preestablecido</span>
                        </div>
                        <div class="datos" align='center'>
                            <span><strong>Precio Paquete:</strong> <?php echo 'US$ '.$precio; ?></span>
                        </div><br />
                        <div class="datos" align='left'>
                            <span><strong>Procedimiento/Cirugía:</strong> <?php echo $cirugia; ?></span><br>
                            <span><strong>Abordaje:</strong> <?php echo $abordaje; ?></span><br>
                            <span><strong>Duración del procedimiento:</strong> <?php echo $tiempo; ?></span><br>
                            <span><strong>Días de estancia hospitalaria:</strong> <?php echo $dias; ?></span><br>
                            <span><strong>Tipo de anestesia:</strong> <?php echo $anestesia; ?></span><br>
                        </div>
                        <div class="contenidoabajo">
                            <div class="datos" align='center'>
                                <div class="form-label" align='center'>Medicamentos</div>
                                <span><?php echo $medicamentos; ?></span>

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
                                        $resultado2 = $obj->ObtenerMedicamentosPaquete($conx, $id);

                                        while ($datos_table = $resultado2->fetch_array()) {
                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];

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
                                    <div class="form-label" align='center'>Insumos</div>
                                    <span><?php echo $insumos; ?></span>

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
                                        $resultado3 = $obj->ObtenerInsumosPaquete($conx, $id);

                                        while ($datos_table = $resultado3->fetch_array()) {
                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];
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
                                    <div class="form-label" align='center'>Equipos</div>
                                    <span><?php echo $equipos; ?></span>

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
                                        $resultado4 = $obj->ObtenerEquiposPaquete($conx, $id);

                                        while ($datos_table = $resultado4->fetch_array()) {
                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];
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
                                    <div class="form-label" align='center'>Servicios</div>
                                    <span><?php echo $servicios; ?></span>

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
                                        $resultado5 = $obj->ObtenerServiciosPaquete($conx, $id);

                                        while ($datos_table = $resultado5->fetch_array()) {
                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];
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
                                    <div class="form-label" align='center'>Exámenes</div>
                                    <span><?php echo $examenes; ?></span>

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
                                        $resultado6 = $obj->ObtenerExamenesPaquete($conx, $id);

                                        while ($datos_table = $resultado6->fetch_array()) {
                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];

                                            $nom_insumo = $datos_table['nombre'];

                                            $idinsumo = $datos_table['codigo'];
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
                                    <div class="form-label" align='center'>Alimentos</div>
                                    <span><?php echo $alimentos; ?></span>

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
                                        $resultado7 = $obj->ObtenerAlimentosPaquete($conx, $id);

                                        while ($datos_table = $resultado7->fetch_array()) { 
                                            $cantidad = $datos_table['cantidad'];

                                            $id_insumo = $datos_table['id'];
                
                                            $nom_insumo = $datos_table['nombre'];
                
                                            $idinsumo = $datos_table['codigo'];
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
                                <div class="form-label" align='center'>Precio Paquete</div>
                                <span><?php echo 'US$ ' . $precio; ?></span><br /><br />
                                <div class="form-label" align='center'>Condiciones</div>
                                <span><?php echo $condiciones; ?></span>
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