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
    <title>INTERLAP | Ver cotizaciones</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/solinew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            require_once("./controllers/functions.php");
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                $id = $_GET['id'];
                $rol = $_GET['role'];
                $resultado = $obj->ObtenerDetallesCotizacionID($conx, $id);
                $rescheck = $obj->CantObtenerDetallesCotizacionID($conx, $id);
                if ($rescheck < 1) {
                    echo "Lo sentimos, esta Cotización no está registrada.<br />";
                } else {
                    while ($data = $resultado->fetch_array()) {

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
                    }
                    $fechabuena = fechaok($fecha);

                    $estemedico = unresmas(mysqli_query($conx, "select concat(nombre, ' ',apellido) as estenombre from usuarios where login='$usuario'"), 0);
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <span>SOLICITUD DE COTIZACIÓN</span>
                        </div>
                        <div class="divspar divspar2">
                            <div class="texto">
                                <div class="text">
                                    <span class="form-label">Dr(a). </span>
                                    <span><?php echo $estemedico; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Fecha de solicitud: </span>
                                    <span><?php echo $fechabuena; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Procedimiento/Cirugía: </span>
                                    <span><?php echo $cirugia; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Tipo de Servicio: </span>
                                    <span><?php echo $paquete; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Duración de Procedimiento: </span>
                                    <span><?php echo $tiempo; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Días de estancia hospitalaria: </span>
                                    <span><?php echo $dias; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Tipo de anestesia: </span>
                                    <span><?php echo $anestesia; ?></span>
                                </div>

                            </div>
                            <div class="texto">
                                <div class="text">
                                    <span class="form-label">Abordaje: </span>
                                    <span><?php echo $abordaje; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Área a Utilizar: </span>
                                    <span><?php echo $area; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Equipo de Electrocirugía Requerido: </span>
                                    <span><?php echo $equipo_coagulacion; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Otro Equipo Requerido: </span>
                                    <span><?php echo $otro_equipo; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Edad del paciente: </span>
                                    <span><?php echo $edad . "años"; ?></span>
                                </div>
                                <div class="text">
                                    <span class="form-label">Enfermedades que padece: </span>
                                    <span><?php echo $enfermedades; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="contenidoabajo">
                        <div class="contenedorprincipal">
                            <div class="form-title small">Antibióticos, medicamentos o insumos especiales requeridos</div>
                            <div class="contenedores">
                                <table class="crud">
                                    <thead>
                                        <tr>
                                            <th>Cant</th>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <?php
                                            if ($rol == 1 || $rol == 2 || $rol == 10) {
                                            ?>
                                                <th>Precio</th>
                                                <th>Subtotal</th>
                                            <?php
                                            }
                                            ?>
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
                                            echo <<<tabla
                                            <tr>
                                                <td>$cantidad</td>
                                                <td>$idinsumo</td>
                                                <td>$nom_insumo</td>
                                            tabla;
                                            if ($rol == 1 || $rol == 2 || $rol == 10) {
                                                echo <<<tabla
                                            <td>$ $precio</td>
                                            <td>$total</td>
                                            tabla;
                                            }
                                            echo <<<tabla
                                            </tr>
                                            tabla;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- primera tabla termina -->
                        </div>
                        <div class="contenedorprincipal">
                            <div class="form-title small">Equipo, Servicio o Examen</div>
                            <div class="contenedores">

                                <table class="crud">
                                    <thead>
                                        <tr>
                                            <th>Cant</th>
                                            <th>Código</th>
                                            <th>Nombre</th>
                                            <?php
                                            if ($rol == 1 || $rol == 2 || $rol == 10) {
                                            ?>
                                                <th>Precio</th>
                                                <th>Subtotal</th>
                                            <?php
                                            }
                                            ?>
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
                                            echo <<<tabla
                                        <tr>
                                            <td>$cantidad</td>
                                            <td>$idinsumo</td>
                                            <td>$nom_insumo</td>
                                        tabla;
                                            if ($rol == 1 || $rol == 2 || $rol == 10) {
                                                echo <<<tabla
                                            <td>$ $precio</td>
                                            <td>$total</td>
                                        tabla;
                                            }
                                            echo <<<tabla
                                        </tr>
                                        tabla;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                <!-- segunda tabla termina -->
                            </div>
                        </div>

                        <div class="contenedorprincipal">
                            <div class="form-title small">
                                Agregar información
                            </div>
                            <div class="contenedores">

                                <p><?php echo $info; ?></p>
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