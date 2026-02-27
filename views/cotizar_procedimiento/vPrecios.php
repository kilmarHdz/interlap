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
    <title>INTERLAP | Ver precios</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/borrar_precios_procedimiento.js"></script>

    <link rel="stylesheet" href="./assets/css/general.css" class="css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/vPreciosnew.css" class="css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba" align='center'>
                <div class="form-title">Precios de Procedimientos</div>
            </div>
            <!-- tiempo en sala -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Tiempo en Sala</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioTiempo" 
                        onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Tiempo</th>
                            <th>Economico</th>
                            <th>Estandar</th>
                            <th>VIP</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont1 = 1;
                        while ($datos1 = $resultado1->fetch_array()) {

                            $id1 = $datos1['id'];
                            $tiempo1 = $datos1['tiempo'];
                            $economico1 = $datos1['economico'];
                            $estandar1 = $datos1['estandar'];
                            $premium1 = $datos1['premium'];
                            echo "<tr>";
                            echo "  <td>$cont1</td>";
                            echo "  <td>$tiempo1</td>";
                            echo "  <td>$ $economico1</td>";
                            echo "  <td>$ $estandar1</td>";
                            echo "  <td>$ $premium1</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioTiempo&id=$id1" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_tiempo_sala('$cont1','$id1')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont1++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- dias de estancia  -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Días de Estancia</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioDias" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Días</th>
                            <th>Economico</th>
                            <th>Estandar</th>
                            <th>VIP</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont2 = 1;
                        while ($datos2 = $resultado2->fetch_array()) {
                            $id2 = $datos2['id'];
                            $estancia2 = $datos2['estancia'];
                            $economico2 = $datos2['economico'];
                            $estandar2 = $datos2['estandar'];
                            $premium2 = $datos2['premium'];
                            echo "<tr>";
                            echo "  <td>$cont2</td>";
                            echo "  <td>$estancia2</td>";
                            echo "  <td>$ $economico2</td>";
                            echo "  <td>$ $estandar2</td>";
                            echo "  <td>$ $premium2</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioDias&id=$id2" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_dias_estancia('$cont2','$id2')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont2++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- equipo de coagulacion requerido -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Equipo de Coagulación Requerido</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioCoagulacion" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre</th>
                            <th>Economico</th>
                            <th>Estandar</th>
                            <th>VIP</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont3 = 1;
                        while ($datos3 = $resultado3->fetch_array()) {
                            $id3 = $datos3['id'];

                            $nombre3 = $datos3['nombre'];

                            $economico3 = $datos3['economico'];

                            $estandar3 = $datos3['estandar'];

                            $premium3 = $datos3['premium'];
                            echo "<tr>";
                            echo "  <td>$cont3</td>";
                            echo "  <td>$nombre3</td>";
                            echo "  <td>$ $economico3</td>";
                            echo "  <td>$ $estandar3</td>";
                            echo "  <td>$ $premium3</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioCoagulacion&id=$id3" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_equipo_coagulacion('$cont3','$id3')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont3++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- otro equipo requerido -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Otro Equipo Requerido</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioOtroEquipo" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre</th>
                            <th>Economico</th>
                            <th>Estandar</th>
                            <th>VIP</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont4 = 1;
                        while ($datos4 = $resultado4->fetch_array()) {

                            $id4 = $datos4['id'];

                            $nombre4 = $datos4['equipo'];

                            $economico4 = $datos4['economico'];

                            $estandar4 = $datos4['estandar'];

                            $premium4 = $datos4['premium'];
                            echo "<tr>";
                            echo "  <td>$cont4</td>";
                            echo "  <td>$nombre4</td>";
                            echo "  <td>$ $economico4</td>";
                            echo "  <td>$ $estandar4</td>";
                            echo "  <td>$ $premium4</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioOtroEquipo&id=$id4" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_otro_equipo_requerido('$cont4','$id4')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont4++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Tipo de Anestesia -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Tipo de Anestesia</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioAnestesia" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre</th>
                            <th>Monto</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont5 = 1;

                        while ($datos5 = $resultado5->fetch_array()) {

                            $id5 = $datos5['id'];

                            $anestesia5 = $datos5['anestesia'];

                            $monto5 = $datos5['monto'];
                            echo "<tr>";
                            echo "  <td>$cont5</td>";
                            echo "  <td>$anestesia5</td>";
                            echo "  <td>$ $monto5</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioAnestesia&id=$id5" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_tipo_anestesia('$cont5','$id5')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont5++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Tipo de cirugia -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Tipo de Cirugía</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioTipoCirugia" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre</th>
                            <th>Monto</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont6 = 1;

                        while ($datos6 = $resultado6->fetch_array()) {

                            $id6 = $datos6['id'];

                            $tipo6 = $datos6['tipo'];

                            $monto6 = $datos6['monto'];
                            echo "<tr>";
                            echo "  <td>$cont6</td>";
                            echo "  <td>$tipo6</td>";
                            echo "  <td>$ $monto6</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioTipoCirugia&id=$id6" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_tipo_abordaje('$cont6','$id6')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont6++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Edad del Paciente -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Edad del Paciente</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioEdadPaciente" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Edad</th>
                            <th>Factor</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont7 = 1;

                        while ($datos7 = $resultado7->fetch_array()) {

                            $id7 = $datos7['id'];

                            $edad_nom7 = $datos7['nombre'];

                            $edad7 = $datos7['edad'];

                            $monto7 = $datos7['monto'];
                            echo "<tr>";
                            echo "  <td>$cont7</td>";
                            echo "  <td>$edad_nom7</td>";
                            echo "  <td>$ $monto7</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioEdadPaciente&id=$id7" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_edad_paciente('$cont7','$id7')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont7++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Enfermedades -->
            <div class="contenedortables">
                <div align='center'>
                    <span class="form-label">Enfermedades</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioEnfermedades" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre</th>
                            <th>Factor</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont8 = 1;

                        while ($datos8 = $resultado8->fetch_array()) {

                            $id8 = $datos8['id'];

                            $nombre8 = $datos8['nombre'];

                            $monto8 = $datos8['monto'];
                            echo "<tr>";
                            echo "  <td>$cont8</td>";
                            echo "  <td>$nombre8</td>";
                            echo "  <td>$ $monto8</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioEnfermedadesPadece&id=$id8" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_enfermedades_padece('$cont8','$id8')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont8++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <!-- Área a Utilizar -->
            <div class="contenedortables">
                
                <div align='center'>
                    <span class="form-label">Área a Utilizar</span>
                    <div class="action-buttons">
                        <a href="index.php?acc=vFormAddPrecioAreaUtilizar" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" class="btn-secondary">Agregar Nuevo</a>
                    </div>
                </div>
                <table class="crud">
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>Nombre</th>
                            <th>Factor</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $cont9 = 1;

                        while ($datos9 = $resultado9->fetch_array()) {

                            $id9 = $datos9['id'];

                            $nombre9 = mb_convert_encoding($datos9['area'], 'UTF-8', 'ISO-8859-1');

                            $monto9 = $datos9['monto'];
                            echo "<tr>";
                            echo "  <td>$cont9</td>";
                            echo "  <td>$nombre9</td>";
                            echo "  <td>$ $monto9</td>";
                            echo <<<td
                                <td>
                                    <a href="index.php?acc=vFormModPrecioAreaUtilizar&id=$id9" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 600, minHeight: 500 })" />
                                        <img src="./assets/images/editmini.png" border="0">
                                    </a>
                                    <a href='javascript: void(0);' onclick=borrar_area_utilizar('$cont9','$id9')>
                                        <img src='./assets/images/trash.png'/>
                                    </a>
                                </td>
                            td;
                            echo "</tr>";
                            $cont9++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- script para highslide responsive -->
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