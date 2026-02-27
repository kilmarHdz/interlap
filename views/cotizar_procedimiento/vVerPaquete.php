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
    <title>INTERLAP | Ver Paquete</title>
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
                $check = mysqli_query($conx, "select * from paquetes_preestablecidos where id='$id'");
                $rescheck = mysqli_num_rows($check);
                if ($rescheck < 1) {

                    echo "<div class='form-label'>Lo sentimos, este Paquete de Cirugía Preestablecido no está registrado</div>";
                } else {
                    while ($data = mysqli_fetch_array($check)) {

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
                            <span>Paquete de Cirugía Preestablecido</span>
                        </div>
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
                                        $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id' and tipo in ('medicamento')");

                                        while ($datos_table = mysqli_fetch_array($prueba)) {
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
                                <br>
                                <div align='center'>
                                    <span><?php echo 'Total de medicamentos US$' . $total_meds; ?></span>
                                </div>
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
                                        $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id' and tipo in ('insumo')");

                                        while ($datos_table = mysqli_fetch_array($prueba)) {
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
                                <br>
                                <div align='center'>
                                    <span><?php echo 'Total en Insumos US$ ' . $total_ins; ?></span>
                                </div>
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
                                        $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id' and tipo in ('equipo')");

                                        while ($datos_table = mysqli_fetch_array($prueba)) {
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
                                <br>
                                <div align='center'>
                                    <span><?php echo 'Total en Equipos US$ ' . $total_equi; ?></span>
                                </div>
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
                                        $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id' and tipo in ('servicio')");

                                        while ($datos_table = mysqli_fetch_array($prueba)) {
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
                                <br>
                                <div align='center'>
                                    <span><?php echo 'Total en Servicios US$ ' . $total_ser; ?></span>
                                </div>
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
                                        $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id' and tipo in ('examen')");

                                        while ($datos_table = mysqli_fetch_array($prueba)) {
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
                                <br>
                                <div align='center'>
                                    <span><?php echo 'Total en Examenes US$ ' . $total_exa; ?></span>
                                </div>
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
                                        $prueba = mysqli_query($conx, "select * from med_ins_preestablecidos where id_cirugia='$id' and tipo in ('alimento')");

                                        while ($datos_table = mysqli_fetch_array($prueba)) {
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
                                <br>
                                <div align='center'>
                                    <span><?php echo 'Total en Alimentos US$ ' . $total_ali; ?></span>
                                </div>
                            </div>
                            <div class="datos" align='center'>
                                <div class="form-label" align='center'>Precio Paquete</div>
                                <span><?php echo 'US$ ' . $precio; ?></span>
                                <div class="form-label" align='center'>Condiciones</div>
                                <span><?php echo $condiciones; ?></span>
                                <br>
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