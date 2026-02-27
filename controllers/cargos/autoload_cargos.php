<?php session_start(); ?>
<style>
    .pedidoo table {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-bottom: 1rem;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        min-width: 600px;
        border-collapse: collapse;
        margin: 0;
        font-size: 14px;
        background: white;
    }

    .pedidoo table th {
        background-color: #0176b5;
        color: white;
        padding: 12px 8px;
        text-align: left;
        border: 1px solid #e0e0e0;
        font-weight: bold;
    }

    .pedidoo table td {
        padding: 10px 8px;
        text-align: left;
        border: 1px solid #e0e0e0;
        background-color: white;
    }

    .pedidoo {
        width: 100%;
        overflow-x: auto;
    }

    .btn-borrar {
        background-color: #ff4d4d;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 14px;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
<?php
    require_once(__DIR__ . "/../../models/conexion-latin1.php");

    $rol = $_SESSION['vsRol'];

    function fechanice($fecha){
        list($a, $m, $d) = explode("-", $fecha);
        $fecha = $d . "-" . $m . "-" . $a;
        return $fecha;
    }

    if (array_key_exists('id', $_POST)) {
        $esteid = (int)($_POST['id']);
        $ahoritaconectado = ($_POST['user']);

        //$checkroll = mysqli_query($conx, "select cat from medicos where login='$ahoritaconectado'");
        //$checkrollcuantos = mysqli_num_rows($checkroll);

        if($rol == 1 || $rol == 2 || $rol == 9){ //Vista de items de cuenta para roles Gerencial, Administrador, Coordinador
            echo '<div id="resumen_copia_superior"></div>';
            echo "<hr/>";

            $contador = 1;

            echo "<br />";

            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>MEDICAMENTOS</b></div><br />";

            $subtotal1 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');
                            $agregado_por = $res['usuario'];

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td >$fechacargo</td>";
                                    echo "<td >$cantidad</td>";
                                    echo "<td >$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td >$$precio</td>";
                                    echo "<td >$$sub</td>";
                                    echo "<td >$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "'); class='btn-borrar'>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal1 = $subtotal1 + $sub;
                        } // del while

                        $subtotal1 = number_format($subtotal1, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal1</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des1,desval1,sumar1 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des1 = $dat['des1'];
                            $desval1 = $dat['desval1'];
                            $sumar1 = $dat['sumar1'];
                        }

                        if ($des1 != "") {
                            if ($des1 == "Cantidad") {
                                if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 < $subtotal1) {
                                    $subtotal1 = $subtotal1 - $desval1;
                                    $desval1 = number_format($desval1, 2, '.', '');
                                    $subtotal1 = number_format($subtotal1, 2, '.', '');
                                    
                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval1</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des1 == "Porcentaje") {
                                if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100) {
                                    $esteporcentaje = $subtotal1 * $desval1 / 100;

                                    $subtotal1 = $subtotal1 - $esteporcentaje;
                                    $subtotal1 = number_format($subtotal1, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval1%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal1</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }

                        if ($sumar1 != "" && $sumar1 != 0 && is_numeric($sumar1)) {
                            $subtotal1 = $subtotal1 + $sumar1;

                            $sumar1 = number_format($sumar1, 2, '.', '');
                            $subtotal1 = number_format($subtotal1, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Medicamentos</b></td>
                                    <td align="center"><b> $$sumar1</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal1</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS</b></div><br />";

            $subtotal2 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $agregado_por = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";
                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal2 = $subtotal2 + $sub;
                        } // del while

                        $subtotal2 = number_format($subtotal2, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal2</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des2,desval2,sumar2 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des2 = $dat['des2'];
                            $desval2 = $dat['desval2'];
                            $sumar2 = $dat['sumar2'];
                        }

                        if ($des2 != "") {
                            if ($des2 == "Cantidad") {
                                if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 < $subtotal2) {
                                    $subtotal2 = $subtotal2 - $desval2;
                                    $desval2 = number_format($desval2, 2, '.', '');
                                    $subtotal2 = number_format($subtotal2, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval2</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des2 == "Porcentaje") {
                                if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100) {
                                    $esteporcentaje = $subtotal2 * $desval2 / 100;

                                    $subtotal2 = $subtotal2 - $esteporcentaje;
                                    $subtotal2 = number_format($subtotal2, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval2%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal2</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar2 != "" && $sumar2 != 0 && is_numeric($sumar2)) {
                            $subtotal2 = $subtotal2 + $sumar2;
                            $sumar2 = number_format($sumar2, 2, '.', '');
                            $subtotal2 = number_format($subtotal2, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Insumos</b></td>
                                    <td align="center"><b> $$sumar2</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal2</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS PRETACIÓN DE SERVICIOS---------------------
            //----------------------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $agregado_por = $res['usuario'];
                            $nombre_area = $res['nombre_area'];

                            $sub = (double)$cantidad * (double)$precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre <label style='color: #666; font-style: italic;'>($nombre_area)</label></td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";
                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal7</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des7,desval7,sumar7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                            $sumar7 = $dat['sumar7'];
                        }

                        if ($des7 != "") {
                            if ($des7 == "Cantidad") {
                                if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 < $subtotal7) {
                                    $subtotal7 = $subtotal7 - $desval7;
                                    $desval7 = number_format($desval7, 2, '.', '');
                                    $subtotal7 = number_format($subtotal7, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval7</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des7 == "Porcentaje") {
                                if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100) {
                                    $esteporcentaje = $subtotal7 * $desval7 / 100;

                                    $subtotal7 = $subtotal7 - $esteporcentaje;
                                    $subtotal7 = number_format($subtotal7, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval7%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal7</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar7 != "" && $sumar7 != 0 && is_numeric($sumar7)) {
                            $subtotal7 = $subtotal7 + $sumar7;
                            $sumar7 = number_format($sumar7, 2, '.', '');
                            $subtotal7 = number_format($subtotal7, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Insumos para Prestación de Servicios</b></td>
                                    <td align="center"><b> $$sumar7</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal7</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>ALIMENTOS</b></div><br />";

            $subtotal3 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $agregado_por = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='$itemid'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='$esteid'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='$ahoritaconectado'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar'  name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos(" . $contador . ");>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal3 = $subtotal3 + $sub;
                        } // del while

                        $subtotal3 = number_format($subtotal3, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal3</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des3,desval3,sumar3 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des3 = $dat['des3'];
                            $desval3 = $dat['desval3'];
                            $sumar3 = $dat['sumar3'];
                        }

                        if ($des3 != "") {
                            if ($des3 == "Cantidad") {
                                if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 < $subtotal3) {
                                    $subtotal3 = $subtotal3 - $desval3;
                                    $desval3 = number_format($desval3, 2, '.', '');
                                    $subtotal3 = number_format($subtotal3, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval3</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des3 == "Porcentaje") {
                                if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100) {
                                    $esteporcentaje = $subtotal3 * $desval3 / 100;

                                    $subtotal3 = $subtotal3 - $esteporcentaje;
                                    $subtotal3 = number_format($subtotal3, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval3%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal3</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar3 != "" && $sumar3 != 0 && is_numeric($sumar3)) {
                            $subtotal3 = $subtotal3 + $sumar3;
                            $sumar3 = number_format($sumar3, 2, '.', '');
                            $subtotal3 = number_format($subtotal3, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Alimentos</b></td>
                                    <td align="center"><b> $$sumar3</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal3</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $agregado_por = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal4</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des4,desval4,sumar4 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des4 = $dat['des4'];
                            $desval4 = $dat['desval4'];
                            $sumar4 = $dat['sumar4'];
                        }

                        if ($des4 != "") {
                            if ($des4 == "Cantidad") {
                                if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 < $subtotal4) {
                                    $subtotal4 = $subtotal4 - $desval4;
                                    $desval4 = number_format($desval4, 2, '.', '');
                                    $subtotal4 = number_format($subtotal4, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval4</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des4 == "Porcentaje") {
                                if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100) {
                                    $esteporcentaje = $subtotal4 * $desval4 / 100;

                                    $subtotal4 = $subtotal4 - $esteporcentaje;
                                    $subtotal4 = number_format($subtotal4, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval4%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal4</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar4 != "" && $sumar4 != 0 && is_numeric($sumar4)) {
                            $subtotal4 = $subtotal4 + $sumar4;
                            $sumar4 = number_format($sumar4, 2, '.', '');
                            $subtotal4 = number_format($subtotal4, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Renta de Equipos</b></td>
                                    <td align="center"><b> $$sumar4</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal4</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $agregado_por = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal5</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des5,desval5,sumar5 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des5 = $dat['des5'];
                            $desval5 = $dat['desval5'];
                            $sumar5 = $dat['sumar5'];
                        }

                        if ($des5 != "") {
                            if ($des5 == "Cantidad") {
                                if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 < $subtotal5) {
                                    $subtotal5 = $subtotal5 - $desval5;
                                    $desval5 = number_format($desval5, 2, '.', '');
                                    $subtotal5 = number_format($subtotal5, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval5</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des5 == "Porcentaje") {
                                if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100) {
                                    $esteporcentaje = $subtotal5 * $desval5 / 100;

                                    $subtotal5 = $subtotal5 - $esteporcentaje;
                                    $subtotal5 = number_format($subtotal5, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval5%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal5</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar5 != "" && $sumar5 != 0 && is_numeric($sumar5)) {
                            $subtotal5 = $subtotal5 + $sumar5;
                            $sumar5 = number_format($sumar5, 2, '.', '');
                            $subtotal5 = number_format($subtotal5, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Servicios</b></td>
                                    <td align="center"><b> $$sumar5</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal5</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px; text-align: center;'><b>Agregado por</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $agregado_por = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$agregado_por</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal6</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des6,desval6,sumar6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                            $sumar6 = $dat['sumar6'];
                        }

                        if ($des6 != "") {
                            if ($des6 == "Cantidad") {
                                if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 < $subtotal6) {
                                    $subtotal6 = $subtotal6 - $desval6;
                                    $desval6 = number_format($desval6, 2, '.', '');
                                    $subtotal6 = number_format($subtotal6, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval6</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des6 == "Porcentaje") {
                                if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100) {
                                    $esteporcentaje = $subtotal6 * $desval6 / 100;

                                    $subtotal6 = $subtotal6 - $esteporcentaje;
                                    $subtotal6 = number_format($subtotal6, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval6%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td colspan='2' align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal6</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar6 != "" && $sumar6 != 0 && is_numeric($sumar6)) {
                            $subtotal6 = $subtotal6 + $sumar6;

                            $sumar6 = number_format($sumar6, 2, '.', '');
                            $subtotal6 = number_format($subtotal6, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Exámenes</b></td>
                                    <td align="center"><b> $$sumar6</b></td>
                                    <td colspan='2' align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal6</b>";
                                echo "</td>";
                                echo "<td colspan='2' align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }


            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------
            $total = $subtotal1 + $subtotal2 + $subtotal3 + $subtotal4 + $subtotal5 + $subtotal6 + $subtotal7;
            $total = number_format($total, 2, '.', '');

            $otrainfo = mysqli_query($conx, "select exlab,exgab,honorarios,otroscargos from cargos where id='$esteid'");
            while ($dat = mysqli_fetch_array($otrainfo)) {
                $exlab = $dat['exlab'];
                $exgab = $dat['exgab'];
                $honorarios = $dat['honorarios'];
                $otroscargos = $dat['otroscargos'];
            }

            $honoreales = mysqli_query($conx, "select id,monto from honoreales where cuenta_id='$esteid'");
            $countHonorarios = mysqli_num_rows($honoreales);

            if ($exlab != '' && is_numeric($exlab)) {
                $showexlab = number_format($exlab, 2, '.', '');
            } else {
                $showexlab = "";
            }

            if ($exgab != '' && is_numeric($exgab)) {
                $showexgab = number_format($exgab, 2, '.', '');
            } else {
                $showexgab = "";
            }

            $showhonorarios = 0.00;

            if ($countHonorarios > 0) {
                $montohonorarios = 0.00;

                while ($dat = mysqli_fetch_array($honoreales)) {
                    $montohonorarios = $dat["monto"];

                    if ($montohonorarios != '' && is_numeric($montohonorarios)) {
                        $showhonorarios += number_format($montohonorarios, 2, '.', '');
                    }
                }
            }

            if ($otroscargos != '' && is_numeric($otroscargos)) {
                $showotroscargos = number_format($otroscargos, 2, '.', '');
            } else {
                $showotroscargos = "";
            }

            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td>OTROS EXAMENES DE LABORATORIO</td>";
                        echo "<td class='establa' align='right'>US$ $showexlab</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td>OTROS EXAMENES DE GABINETE</td>";
                        echo "<td class='establa' align='right'>US$ $showexgab</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</div>";


            //-------------------DEVOLUCIONES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devoluciones where cuenta='$esteid' order by nombre asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>DEVOLUCIONES</b></div><br />";

            $subtotaldev = 0;

            $meddev = 0;
            $insdev = 0;
            $inspredev = 0; //Insumos prestación de servicios
            $alidev = 0;
            $equdev = 0;
            $serdev = 0;
            $exadev = 0;

            $porcenmeddev = 0;
            $porceninsdev = 0;
            $porceninspredev = 0; //Insumos prestación de servicios
            $porcenalidev = 0;
            $porcenequdev = 0;
            $porcenserdev = 0;
            $porcenexadev = 0;

            $estevalortotal = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<td></td>";
                            echo "<td ><b>Cant</b></td>";
                            echo "<td ><b>Código</b></td>";
                            echo "<td ><b>Nombre</b></td>";
                            echo "<td ><b>Precio</b></td>";
                            echo "<td ><b>Subtotal</b></td>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $tipo = $res['tipo'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                echo "</tr>";
                            echo "</form>";

                            $estevalor = 0;

                            if ($tipo == "medicamento") {
                                $meddev = $meddev + $sub;
                                if ($des1 == "Porcentaje") {
                                    if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100) {
                                        $estevalor = $sub * $desval1 / 100;

                                        $porcenmeddev = $porcenmeddev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "insumo") {
                                $insdev = $insdev + $sub;
                                if ($des2 == "Porcentaje") {
                                    if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100) {
                                        $estevalor = $sub * $desval2 / 100;

                                        $porceninsdev = $porceninsdev + $estevalor;
                                    }
                                }
                            }

                            //-----------------------------Insumos Prestación de Servicios-----------------------------------
                            if ($tipo == "insumo_pres" || $tipo == "medicamento_pres") {
                                $inspredev = $inspredev + $sub;
                                if ($des7 == "Porcentaje") {
                                    if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100) {
                                        $estevalor = $sub * $desval7 / 100;

                                        $porceninspredev = $porceninspredev + $estevalor;
                                    }
                                }
                            }
                            //-----------------------------------------------------------------------------------------------

                            if ($tipo == "alimento") {
                                $alidev = $alidev + $sub;
                                if ($des3 == "Porcentaje") {
                                    if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100) {
                                        $estevalor = $sub * $desval3 / 100;

                                        $porcenalidev = $porcenalidev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "equipo") {
                                $equdev = $equdev + $sub;

                                if ($des4 == "Porcentaje") {
                                    if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100) {
                                        $estevalor = $sub * $desval4 / 100;

                                        $porcenequdev = $porcenequdev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "servicio") {
                                $serdev = $serdev + $sub;
                                if ($des5 == "Porcentaje") {
                                    if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100) {
                                        $estevalor = $sub * $desval5 / 100;

                                        $porcenserdev = $porcenserdev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "examen") {
                                $exadev = $exadev + $sub;

                                if ($des6 == "Porcentaje") {
                                    if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100) {
                                        $estevalor = $sub * $desval6 / 100;

                                        $porcenexadev = $porcenexadev + $estevalor;
                                    }
                                }
                            }

                            $contador++;

                            $subtotaldev = $subtotaldev + $sub;

                            $estevalortotal = $estevalortotal + $estevalor;
                        } // del while

                        $subtotaldev = number_format($subtotaldev, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotaldev</b>";
                            echo "</td>";
                        echo "</tr>";

                        if ($estevalortotal != 0) {
                            $estevalortotal = number_format($estevalortotal, 2, '.', '');

                            $subtotaldev = $subtotaldev - $estevalortotal;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>% Descuento</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$estevalortotal</b>";
                                echo "</td>";
                            echo "</tr>";
                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotaldev</b>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------

            $subtotal1condev = $subtotal1 - $meddev + $porcenmeddev;
            $subtotal1condev = number_format($subtotal1condev, 2, '.', '');

            $subtotal2condev = $subtotal2 - $insdev + $porceninsdev;
            $subtotal2condev = number_format($subtotal2condev, 2, '.', '');

            $subtotal3condev = $subtotal3 - $alidev + $porcenalidev;
            $subtotal3condev = number_format($subtotal3condev, 2, '.', '');

            $subtotal4condev = $subtotal4 - $equdev + $porcenequdev;
            $subtotal4condev = number_format($subtotal4condev, 2, '.', '');

            $subtotal5condev = $subtotal5 - $serdev + $porcenserdev;
            $subtotal5condev = number_format($subtotal5condev, 2, '.', '');

            $subtotal6condev = $subtotal6 - $exadev + $porcenexadev;
            $subtotal6condev = number_format($subtotal6condev, 2, '.', '');

            //----------------Insumos Prestación de Servicios----------------------
            $subtotal7condev = $subtotal7 - $inspredev + $porceninspredev;
            $subtotal7condev = number_format($subtotal7condev, 2, '.', '');
            //---------------------------------------------------------------------

            echo "<div id='resumen_final_calculado'>";
                echo "<div class='pedidoo'>";
                    echo "<table align='center' cellspacing='0' cellpadding='0'>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL MEDICAMENTOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal1</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal1condev</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL INSUMOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal2</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal2condev</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL INSUMOS PARA PRESTACIÓN DE SERVICIOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal7</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal7condev</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL ALIMENTOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal3</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal3condev</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL RENTA DE EQUIPOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal4</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal4condev</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL SERVICIOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal5</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal5condev</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL EXAMENES</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal6</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal6condev</td>";
                        echo "</tr>";

                        if ($subtotaldev != "" && $subtotaldev != 0) {
                            echo "<tr>";
                                echo "<td class='establa'>TOTAL DEVOLUCIONES</td>";
                                echo "<td class='establa'><span style='color:#990000;'>US$ - $subtotaldev</span></td>";
                                echo "<td></td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div>";

                $total = $total - $subtotaldev;
                $total = number_format($total, 2, '.', '');

                echo "<div align='center' style='color:#000000;font-size: 15px;'><u><b>CUENTA HOSPITALARIA TOTAL: US$ $total</b></u></div><br />";

                echo "<div class='pedidoo'>";
                    echo "<table align='center' cellspacing='0' cellpadding='0'>";
                        echo "<tr>";
                            echo "<td class='establa'>HONORARIOS MÉDICOS</td>";
                            echo "<td class='establa' align='right'>US$ $showhonorarios</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>OTROS CARGOS</td>";
                            echo "<td class='establa' align='right'>US$ $showotroscargos</td>";
                        echo "</tr>";
                    echo "</table>";
                echo "</div>";

                //$total = (double)$total + (double)$exlab + (double)$exgab + (double)$honorarios + (double)$otroscargos;
                $total = (float)$total + (float)$exlab + (float)$exgab + (float)$showhonorarios + (float)$otroscargos;
                $total = number_format($total, 2, '.', '');

                echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>TOTAL A PAGAR: US$ $total</b></u></div><br />";


                echo "<div align='center' style='color:#005888;'><b>ABONOS</b></div><br />";

                $sumaabonos = 0;

                $getprods = ("select * from cargos3 where cuenta='$esteid' order by fechapago asc,id asc");
                $getprods2 = mysqli_query($conx, $getprods);
                $resgetprods = mysqli_num_rows($getprods2);

                if ($resgetprods > 0) {
                    echo "<div class='pedidoo'>";
                        echo "<table cellpadding='0' cellspacing='0' border='0' align='center'>";
                            echo "<tr>";
                                echo "<th width='50' align='center' valign='top'><b>No.</b></th>";
                                echo "<th width='85' align='center' valign='top'><b>Fecha</b></th>";
                                echo "<th width='100' align='center' valign='top'><b>Monto</b></th>";
                                echo "<th align='center' width='400' valign='top'><b>Observaciones</b></th>";
                            echo "</tr>";

                            $contadorabonos = 1;
                            while ($data = mysqli_fetch_array($getprods2)) {
                                $idpago = $data['id'];
                                $fechapago = $data['fechapago'];
                                $montopago = $data['monto'];
                                $showobservaciones = nl2br($data['observaciones']);
                                $usuariopago = $data['usuario'];
                                $mostrarfechapago = fechanice($fechapago);
                                $mostrarestepago = number_format($montopago, 2, '.', '');

                                echo "<tr>";
                                    echo "<td align='center' class='establa' valign='top'>$contadorabonos</td>";
                                    echo "<td align='center' class='establa' valign='top'>$mostrarfechapago</td>";
                                    echo "<td align='center' class='establa' valign='top'>$$mostrarestepago</td>";
                                    echo "<td class='establa' valign='top'>$showobservaciones</td>";
                                echo "</tr>";

                                $contadorabonos++;

                                $sumaabonos = $sumaabonos + $montopago;
                            } // del while

                            $sumaabonos = number_format($sumaabonos, 2, '.', '');

                            echo "<tr><td colspan='2' align='right'><b>TOTAL ABONOS</b></td><td align='center'>$$sumaabonos</td><td colspan='3'></td></tr>";
                        echo "</table>";
                    echo "</div>";
                }


                $total = $total - $sumaabonos;
                $total = number_format($total, 2, '.', '');

                echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>SALDO PENDIENTE: US$ $total</b></u></div><br />";
            echo "</div>";
            echo "<br />";
            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------
            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------
        }else if($rol == 15){ //Vista de items de cuenta para rol Botiquín
            $contador = 1;

            echo "<br />";

            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>MEDICAMENTOS</b></div><br />";

            $subtotal1 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td >$fechacargo</td>";
                                    echo "<td >$cantidad</td>";
                                    echo "<td >$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td >$$precio</td>";
                                    echo "<td >$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "'); class='btn-borrar'>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal1 = $subtotal1 + $sub;
                        } // del while

                        $subtotal1 = number_format($subtotal1, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal1</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des1,desval1,sumar1 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des1 = $dat['des1'];
                            $desval1 = $dat['desval1'];
                            $sumar1 = $dat['sumar1'];
                        }

                        if ($des1 != "") {
                            if ($des1 == "Cantidad") {
                                if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 < $subtotal1) {
                                    $subtotal1 = $subtotal1 - $desval1;
                                    $desval1 = number_format($desval1, 2, '.', '');
                                    $subtotal1 = number_format($subtotal1, 2, '.', '');
                                    
                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval1</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des1 == "Porcentaje") {
                                if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100) {
                                    $esteporcentaje = $subtotal1 * $desval1 / 100;

                                    $subtotal1 = $subtotal1 - $esteporcentaje;
                                    $subtotal1 = number_format($subtotal1, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval1%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal1</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }

                        if ($sumar1 != "" && $sumar1 != 0 && is_numeric($sumar1)) {
                            $subtotal1 = $subtotal1 + $sumar1;

                            $sumar1 = number_format($sumar1, 2, '.', '');
                            $subtotal1 = number_format($subtotal1, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Medicamentos</b></td>
                                    <td align="center"><b> $$sumar1</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal1</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS</b></div><br />";

            $subtotal2 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";
                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal2 = $subtotal2 + $sub;
                        } // del while

                        $subtotal2 = number_format($subtotal2, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal2</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des2,desval2,sumar2 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des2 = $dat['des2'];
                            $desval2 = $dat['desval2'];
                            $sumar2 = $dat['sumar2'];
                        }

                        if ($des2 != "") {
                            if ($des2 == "Cantidad") {
                                if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 < $subtotal2) {
                                    $subtotal2 = $subtotal2 - $desval2;
                                    $desval2 = number_format($desval2, 2, '.', '');
                                    $subtotal2 = number_format($subtotal2, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval2</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des2 == "Porcentaje") {
                                if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100) {
                                    $esteporcentaje = $subtotal2 * $desval2 / 100;

                                    $subtotal2 = $subtotal2 - $esteporcentaje;
                                    $subtotal2 = number_format($subtotal2, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval2%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal2</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar2 != "" && $sumar2 != 0 && is_numeric($sumar2)) {
                            $subtotal2 = $subtotal2 + $sumar2;
                            $sumar2 = number_format($sumar2, 2, '.', '');
                            $subtotal2 = number_format($subtotal2, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Insumos</b></td>
                                    <td align="center"><b> $$sumar2</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal2</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS PRETACIÓN DE SERVICIOS---------------------
            //----------------------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = (double)$cantidad * (double)$precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";
                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal7</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des7,desval7,sumar7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                            $sumar7 = $dat['sumar7'];
                        }

                        if ($des7 != "") {
                            if ($des7 == "Cantidad") {
                                if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 < $subtotal7) {
                                    $subtotal7 = $subtotal7 - $desval7;
                                    $desval7 = number_format($desval7, 2, '.', '');
                                    $subtotal7 = number_format($subtotal7, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval7</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des7 == "Porcentaje") {
                                if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100) {
                                    $esteporcentaje = $subtotal7 * $desval7 / 100;

                                    $subtotal7 = $subtotal7 - $esteporcentaje;
                                    $subtotal7 = number_format($subtotal7, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval7%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal7</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar7 != "" && $sumar7 != 0 && is_numeric($sumar7)) {
                            $subtotal7 = $subtotal7 + $sumar7;
                            $sumar7 = number_format($sumar7, 2, '.', '');
                            $subtotal7 = number_format($subtotal7, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Insumos para Prestación de Servicios</b></td>
                                    <td align="center"><b> $$sumar7</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal7</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>ALIMENTOS</b></div><br />";

            $subtotal3 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='$itemid'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='$esteid'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='$ahoritaconectado'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar'  name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos(" . $contador . ");>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal3 = $subtotal3 + $sub;
                        } // del while

                        $subtotal3 = number_format($subtotal3, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal3</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des3,desval3,sumar3 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des3 = $dat['des3'];
                            $desval3 = $dat['desval3'];
                            $sumar3 = $dat['sumar3'];
                        }

                        if ($des3 != "") {
                            if ($des3 == "Cantidad") {
                                if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 < $subtotal3) {
                                    $subtotal3 = $subtotal3 - $desval3;
                                    $desval3 = number_format($desval3, 2, '.', '');
                                    $subtotal3 = number_format($subtotal3, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval3</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des3 == "Porcentaje") {
                                if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100) {
                                    $esteporcentaje = $subtotal3 * $desval3 / 100;

                                    $subtotal3 = $subtotal3 - $esteporcentaje;
                                    $subtotal3 = number_format($subtotal3, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval3%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal3</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar3 != "" && $sumar3 != 0 && is_numeric($sumar3)) {
                            $subtotal3 = $subtotal3 + $sumar3;
                            $sumar3 = number_format($sumar3, 2, '.', '');
                            $subtotal3 = number_format($subtotal3, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Alimentos</b></td>
                                    <td align="center"><b> $$sumar3</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal3</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal4</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des4,desval4,sumar4 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des4 = $dat['des4'];
                            $desval4 = $dat['desval4'];
                            $sumar4 = $dat['sumar4'];
                        }

                        if ($des4 != "") {
                            if ($des4 == "Cantidad") {
                                if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 < $subtotal4) {
                                    $subtotal4 = $subtotal4 - $desval4;
                                    $desval4 = number_format($desval4, 2, '.', '');
                                    $subtotal4 = number_format($subtotal4, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval4</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des4 == "Porcentaje") {
                                if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100) {
                                    $esteporcentaje = $subtotal4 * $desval4 / 100;

                                    $subtotal4 = $subtotal4 - $esteporcentaje;
                                    $subtotal4 = number_format($subtotal4, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval4%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal4</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar4 != "" && $sumar4 != 0 && is_numeric($sumar4)) {
                            $subtotal4 = $subtotal4 + $sumar4;
                            $sumar4 = number_format($sumar4, 2, '.', '');
                            $subtotal4 = number_format($subtotal4, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Renta de Equipos</b></td>
                                    <td align="center"><b> $$sumar4</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal4</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal5</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des5,desval5,sumar5 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des5 = $dat['des5'];
                            $desval5 = $dat['desval5'];
                            $sumar5 = $dat['sumar5'];
                        }

                        if ($des5 != "") {
                            if ($des5 == "Cantidad") {
                                if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 < $subtotal5) {
                                    $subtotal5 = $subtotal5 - $desval5;
                                    $desval5 = number_format($desval5, 2, '.', '');
                                    $subtotal5 = number_format($subtotal5, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval5</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des5 == "Porcentaje") {
                                if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100) {
                                    $esteporcentaje = $subtotal5 * $desval5 / 100;

                                    $subtotal5 = $subtotal5 - $esteporcentaje;
                                    $subtotal5 = number_format($subtotal5, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval5%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal5</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar5 != "" && $sumar5 != 0 && is_numeric($sumar5)) {
                            $subtotal5 = $subtotal5 + $sumar5;
                            $sumar5 = number_format($sumar5, 2, '.', '');
                            $subtotal5 = number_format($subtotal5, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Servicios</b></td>
                                    <td align="center"><b> $$sumar5</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal5</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal6</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des6,desval6,sumar6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                            $sumar6 = $dat['sumar6'];
                        }

                        if ($des6 != "") {
                            if ($des6 == "Cantidad") {
                                if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 < $subtotal6) {
                                    $subtotal6 = $subtotal6 - $desval6;
                                    $desval6 = number_format($desval6, 2, '.', '');
                                    $subtotal6 = number_format($subtotal6, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval6</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des6 == "Porcentaje") {
                                if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100) {
                                    $esteporcentaje = $subtotal6 * $desval6 / 100;

                                    $subtotal6 = $subtotal6 - $esteporcentaje;
                                    $subtotal6 = number_format($subtotal6, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval6%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal6</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar6 != "" && $sumar6 != 0 && is_numeric($sumar6)) {
                            $subtotal6 = $subtotal6 + $sumar6;

                            $sumar6 = number_format($sumar6, 2, '.', '');
                            $subtotal6 = number_format($subtotal6, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Exámenes</b></td>
                                    <td align="center"><b> $$sumar6</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal6</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }


            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------
            $total = $subtotal1 + $subtotal2 + $subtotal3 + $subtotal4 + $subtotal5 + $subtotal6 + $subtotal7;
            $total = number_format($total, 2, '.', '');

            $otrainfo = mysqli_query($conx, "select exlab,exgab,honorarios,otroscargos from cargos where id='$esteid'");
            while ($dat = mysqli_fetch_array($otrainfo)) {
                $exlab = $dat['exlab'];
                $exgab = $dat['exgab'];
                $honorarios = $dat['honorarios'];
                $otroscargos = $dat['otroscargos'];
            }

            $honoreales = mysqli_query($conx, "select id,monto from honoreales where cuenta_id='$esteid'");
            $countHonorarios = mysqli_num_rows($honoreales);

            if ($exlab != '' && is_numeric($exlab)) {
                $showexlab = number_format($exlab, 2, '.', '');
            } else {
                $showexlab = "";
            }

            if ($exgab != '' && is_numeric($exgab)) {
                $showexgab = number_format($exgab, 2, '.', '');
            } else {
                $showexgab = "";
            }

            $showhonorarios = 0.00;

            if ($countHonorarios > 0) {
                $montohonorarios = 0.00;

                while ($dat = mysqli_fetch_array($honoreales)) {
                    $montohonorarios = $dat["monto"];

                    if ($montohonorarios != '' && is_numeric($montohonorarios)) {
                        $showhonorarios += number_format($montohonorarios, 2, '.', '');
                    }
                }
            }

            if ($otroscargos != '' && is_numeric($otroscargos)) {
                $showotroscargos = number_format($otroscargos, 2, '.', '');
            } else {
                $showotroscargos = "";
            }

            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td>OTROS EXAMENES DE LABORATORIO</td>";
                        echo "<td class='establa' align='right'>US$ $showexlab</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td>OTROS EXAMENES DE GABINETE</td>";
                        echo "<td class='establa' align='right'>US$ $showexgab</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</div>";


            //-------------------DEVOLUCIONES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devoluciones where cuenta='$esteid' order by nombre asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>DEVOLUCIONES</b></div><br />";

            $subtotaldev = 0;

            $meddev = 0;
            $insdev = 0;
            $inspredev = 0; //Insumos prestación de servicios
            $alidev = 0;
            $equdev = 0;
            $serdev = 0;
            $exadev = 0;

            $porcenmeddev = 0;
            $porceninsdev = 0;
            $porceninspredev = 0; //Insumos prestación de servicios
            $porcenalidev = 0;
            $porcenequdev = 0;
            $porcenserdev = 0;
            $porcenexadev = 0;

            $estevalortotal = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<td></td>";
                            echo "<td ><b>Cant</b></td>";
                            echo "<td ><b>Código</b></td>";
                            echo "<td ><b>Nombre</b></td>";
                            echo "<td ><b>Precio</b></td>";
                            echo "<td ><b>Subtotal</b></td>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $tipo = $res['tipo'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                echo "</tr>";
                            echo "</form>";

                            $estevalor = 0;

                            if ($tipo == "medicamento") {
                                $meddev = $meddev + $sub;
                                if ($des1 == "Porcentaje") {
                                    if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100) {
                                        $estevalor = $sub * $desval1 / 100;

                                        $porcenmeddev = $porcenmeddev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "insumo") {
                                $insdev = $insdev + $sub;
                                if ($des2 == "Porcentaje") {
                                    if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100) {
                                        $estevalor = $sub * $desval2 / 100;

                                        $porceninsdev = $porceninsdev + $estevalor;
                                    }
                                }
                            }

                            //-----------------------------Insumos Prestación de Servicios-----------------------------------
                            if ($tipo == "insumo_pres" || $tipo == "medicamento_pres") {
                                $inspredev = $inspredev + $sub;
                                if ($des7 == "Porcentaje") {
                                    if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100) {
                                        $estevalor = $sub * $desval7 / 100;

                                        $porceninspredev = $porceninspredev + $estevalor;
                                    }
                                }
                            }
                            //-----------------------------------------------------------------------------------------------

                            if ($tipo == "alimento") {
                                $alidev = $alidev + $sub;
                                if ($des3 == "Porcentaje") {
                                    if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100) {
                                        $estevalor = $sub * $desval3 / 100;

                                        $porcenalidev = $porcenalidev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "equipo") {
                                $equdev = $equdev + $sub;

                                if ($des4 == "Porcentaje") {
                                    if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100) {
                                        $estevalor = $sub * $desval4 / 100;

                                        $porcenequdev = $porcenequdev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "servicio") {
                                $serdev = $serdev + $sub;
                                if ($des5 == "Porcentaje") {
                                    if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100) {
                                        $estevalor = $sub * $desval5 / 100;

                                        $porcenserdev = $porcenserdev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "examen") {
                                $exadev = $exadev + $sub;

                                if ($des6 == "Porcentaje") {
                                    if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100) {
                                        $estevalor = $sub * $desval6 / 100;

                                        $porcenexadev = $porcenexadev + $estevalor;
                                    }
                                }
                            }

                            $contador++;

                            $subtotaldev = $subtotaldev + $sub;

                            $estevalortotal = $estevalortotal + $estevalor;
                        } // del while

                        $subtotaldev = number_format($subtotaldev, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotaldev</b>";
                            echo "</td>";
                        echo "</tr>";

                        if ($estevalortotal != 0) {
                            $estevalortotal = number_format($estevalortotal, 2, '.', '');

                            $subtotaldev = $subtotaldev - $estevalortotal;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>% Descuento</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$estevalortotal</b>";
                                echo "</td>";
                            echo "</tr>";
                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotaldev</b>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------

            $subtotal1condev = $subtotal1 - $meddev + $porcenmeddev;
            $subtotal1condev = number_format($subtotal1condev, 2, '.', '');

            $subtotal2condev = $subtotal2 - $insdev + $porceninsdev;
            $subtotal2condev = number_format($subtotal2condev, 2, '.', '');

            $subtotal3condev = $subtotal3 - $alidev + $porcenalidev;
            $subtotal3condev = number_format($subtotal3condev, 2, '.', '');

            $subtotal4condev = $subtotal4 - $equdev + $porcenequdev;
            $subtotal4condev = number_format($subtotal4condev, 2, '.', '');

            $subtotal5condev = $subtotal5 - $serdev + $porcenserdev;
            $subtotal5condev = number_format($subtotal5condev, 2, '.', '');

            $subtotal6condev = $subtotal6 - $exadev + $porcenexadev;
            $subtotal6condev = number_format($subtotal6condev, 2, '.', '');

            //----------------Insumos Prestación de Servicios----------------------
            $subtotal7condev = $subtotal7 - $inspredev + $porceninspredev;
            $subtotal7condev = number_format($subtotal7condev, 2, '.', '');
            //---------------------------------------------------------------------


            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL MEDICAMENTOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal1</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal1condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL INSUMOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal2</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal2condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL INSUMOS PARA PRESTACIÓN DE SERVICIOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal7</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal7condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL ALIMENTOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal3</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal3condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL RENTA DE EQUIPOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal4</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal4condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL SERVICIOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal5</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal5condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL EXAMENES</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal6</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal6condev</td>";
                    echo "</tr>";

                    if ($subtotaldev != "" && $subtotaldev != 0) {
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL DEVOLUCIONES</td>";
                            echo "<td class='establa'><span style='color:#990000;'>US$ - $subtotaldev</span></td>";
                            echo "<td></td>";
                        echo "</tr>";
                    }
                echo "</table>";
            echo "</div>";



            $total = $total - $subtotaldev;

            $total = number_format($total, 2, '.', '');



            echo "<div align='center' style='color:#000000;font-size: 15px;'><u><b>CUENTA HOSPITALARIA TOTAL: US$ $total</b></u></div><br />";


            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td class='establa'>HONORARIOS MÉDICOS</td>";
                        echo "<td class='establa' align='right'>US$ $showhonorarios</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>OTROS CARGOS</td>";
                        echo "<td class='establa' align='right'>US$ $showotroscargos</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</div>";

            //$total = (double)$total + (double)$exlab + (double)$exgab + (double)$honorarios + (double)$otroscargos;
            $total = (float)$total + (float)$exlab + (float)$exgab + (float)$showhonorarios + (float)$otroscargos;
            $total = number_format($total, 2, '.', '');

            echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>TOTAL A PAGAR: US$ $total</b></u></div><br />";


            echo "<div align='center' style='color:#005888;'><b>ABONOS</b></div><br />";

            $sumaabonos = 0;

            $getprods = ("select * from cargos3 where cuenta='$esteid' order by fechapago asc,id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table cellpadding='0' cellspacing='0' border='0' align='center'>";
                        echo "<tr>";
                            echo "<th width='50' align='center' valign='top'><b>No.</b></th>";
                            echo "<th width='85' align='center' valign='top'><b>Fecha</b></th>";
                            echo "<th width='100' align='center' valign='top'><b>Monto</b></th>";
                            echo "<th align='center' width='400' valign='top'><b>Observaciones</b></th>";
                        echo "</tr>";

                        $contadorabonos = 1;
                        while ($data = mysqli_fetch_array($getprods2)) {
                            $idpago = $data['id'];
                            $fechapago = $data['fechapago'];
                            $montopago = $data['monto'];
                            $showobservaciones = nl2br($data['observaciones']);
                            $usuariopago = $data['usuario'];
                            $mostrarfechapago = fechanice($fechapago);
                            $mostrarestepago = number_format($montopago, 2, '.', '');

                            echo "<tr>";
                                echo "<td align='center' class='establa' valign='top'>$contadorabonos</td>";
                                echo "<td align='center' class='establa' valign='top'>$mostrarfechapago</td>";
                                echo "<td align='center' class='establa' valign='top'>$$mostrarestepago</td>";
                                echo "<td class='establa' valign='top'>$showobservaciones</td>";
                            echo "</tr>";

                            $contadorabonos++;

                            $sumaabonos = $sumaabonos + $montopago;
                        } // del while

                        $sumaabonos = number_format($sumaabonos, 2, '.', '');

                        echo "<tr><td colspan='2' align='right'><b>TOTAL ABONOS</b></td><td align='center'>$$sumaabonos</td><td colspan='3'></td></tr>";
                    echo "</table>";
                echo "</div>";
            }


            $total = $total - $sumaabonos;
            $total = number_format($total, 2, '.', '');

            echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>SALDO PENDIENTE: US$ $total</b></u></div><br />";
            echo "<br />";
            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------
            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------
        }else if ($rol == 3){ //Vista de items de cuenta para rol Enfermería
            $contador = 1;

            echo "<br />";

            //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = (double)$cantidad * (double)$precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des7,desval7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des4,desval4 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des4 = $dat['des4'];
                            $desval4 = $dat['desval4'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des5,desval5 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des5 = $dat['des5'];
                            $desval5 = $dat['desval5'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des6,desval6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            echo "<br />";
        }else if($rol == 4 || $rol == 14){ //Vista de items de cuenta para roles Laboratorio y Rayos X
            $contador = 1;

            echo "<br />";

            //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = (double)$cantidad * (double)$precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des7,desval7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des6,desval6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            echo "<br />";
        }else if($rol == 16){ //Vista de items de cuenta para rol Limpieza
            $contador = 1;

            echo "<br />";

            //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = (double)$cantidad * (double)$precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des7,desval7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            echo "<br />";
        }else if($rol == 11){
            $contador = 1;

            echo "<br />";

            //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = (double)$cantidad * (double)$precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des7,desval7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des4,desval4 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des4 = $dat['des4'];
                            $desval4 = $dat['desval4'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des5,desval5 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des5 = $dat['des5'];
                            $desval5 = $dat['desval5'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des6,desval6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            echo "<br />";
        }

        /*if ($checkrollcuantos < 1) {
            $contador = 1;

            echo "<br />";

            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>MEDICAMENTOS</b></div><br />";

            $subtotal1 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td >$fechacargo</td>";
                                    echo "<td >$cantidad</td>";
                                    echo "<td >$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td >$$precio</td>";
                                    echo "<td >$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "'); class='btn-borrar'>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal1 = $subtotal1 + $sub;
                        } // del while

                        $subtotal1 = number_format($subtotal1, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal1</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des1,desval1,sumar1 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des1 = $dat['des1'];
                            $desval1 = $dat['desval1'];
                            $sumar1 = $dat['sumar1'];
                        }

                        if ($des1 != "") {
                            if ($des1 == "Cantidad") {
                                if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 < $subtotal1) {
                                    $subtotal1 = $subtotal1 - $desval1;
                                    $desval1 = number_format($desval1, 2, '.', '');
                                    $subtotal1 = number_format($subtotal1, 2, '.', '');
                                    
                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval1</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des1 == "Porcentaje") {
                                if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100) {
                                    $esteporcentaje = $subtotal1 * $desval1 / 100;

                                    $subtotal1 = $subtotal1 - $esteporcentaje;
                                    $subtotal1 = number_format($subtotal1, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval1%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal1</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }

                        if ($sumar1 != "" && $sumar1 != 0 && is_numeric($sumar1)) {
                            $subtotal1 = $subtotal1 + $sumar1;

                            $sumar1 = number_format($sumar1, 2, '.', '');
                            $subtotal1 = number_format($subtotal1, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Medicamentos</b></td>
                                    <td align="center"><b> $$sumar1</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal1</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS</b></div><br />";

            $subtotal2 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";
                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal2 = $subtotal2 + $sub;
                        } // del while

                        $subtotal2 = number_format($subtotal2, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal2</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des2,desval2,sumar2 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des2 = $dat['des2'];
                            $desval2 = $dat['desval2'];
                            $sumar2 = $dat['sumar2'];
                        }

                        if ($des2 != "") {
                            if ($des2 == "Cantidad") {
                                if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 < $subtotal2) {
                                    $subtotal2 = $subtotal2 - $desval2;
                                    $desval2 = number_format($desval2, 2, '.', '');
                                    $subtotal2 = number_format($subtotal2, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval2</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des2 == "Porcentaje") {
                                if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100) {
                                    $esteporcentaje = $subtotal2 * $desval2 / 100;

                                    $subtotal2 = $subtotal2 - $esteporcentaje;
                                    $subtotal2 = number_format($subtotal2, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval2%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal2</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar2 != "" && $sumar2 != 0 && is_numeric($sumar2)) {
                            $subtotal2 = $subtotal2 + $sumar2;
                            $sumar2 = number_format($sumar2, 2, '.', '');
                            $subtotal2 = number_format($subtotal2, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Insumos</b></td>
                                    <td align="center"><b> $$sumar2</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal2</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS PRETACIÓN DE SERVICIOS---------------------
            //----------------------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='insumo_pres' or tipo='medicamento_pres' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";
                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia" || $ahoritaconectado == "aarias") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal7</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des7,desval7,sumar7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                            $sumar7 = $dat['sumar7'];
                        }

                        if ($des7 != "") {
                            if ($des7 == "Cantidad") {
                                if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 < $subtotal7) {
                                    $subtotal7 = $subtotal7 - $desval7;
                                    $desval7 = number_format($desval7, 2, '.', '');
                                    $subtotal7 = number_format($subtotal7, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval7</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des7 == "Porcentaje") {
                                if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100) {
                                    $esteporcentaje = $subtotal7 * $desval7 / 100;

                                    $subtotal7 = $subtotal7 - $esteporcentaje;
                                    $subtotal7 = number_format($subtotal7, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval7%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal7</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar7 != "" && $sumar7 != 0 && is_numeric($sumar7)) {
                            $subtotal7 = $subtotal7 + $sumar7;
                            $sumar7 = number_format($sumar7, 2, '.', '');
                            $subtotal7 = number_format($subtotal7, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Insumos para Prestación de Servicios</b></td>
                                    <td align="center"><b> $$sumar7</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal7</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>ALIMENTOS</b></div><br />";

            $subtotal3 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='$itemid'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='$esteid'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='$ahoritaconectado'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar'  name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos(" . $contador . ");>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal3 = $subtotal3 + $sub;
                        } // del while

                        $subtotal3 = number_format($subtotal3, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal3</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des3,desval3,sumar3 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des3 = $dat['des3'];
                            $desval3 = $dat['desval3'];
                            $sumar3 = $dat['sumar3'];
                        }

                        if ($des3 != "") {
                            if ($des3 == "Cantidad") {
                                if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 < $subtotal3) {
                                    $subtotal3 = $subtotal3 - $desval3;
                                    $desval3 = number_format($desval3, 2, '.', '');
                                    $subtotal3 = number_format($subtotal3, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval3</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des3 == "Porcentaje") {
                                if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100) {
                                    $esteporcentaje = $subtotal3 * $desval3 / 100;

                                    $subtotal3 = $subtotal3 - $esteporcentaje;
                                    $subtotal3 = number_format($subtotal3, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval3%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal3</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar3 != "" && $sumar3 != 0 && is_numeric($sumar3)) {
                            $subtotal3 = $subtotal3 + $sumar3;
                            $sumar3 = number_format($sumar3, 2, '.', '');
                            $subtotal3 = number_format($subtotal3, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Alimentos</b></td>
                                    <td align="center"><b> $$sumar3</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal3</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal4</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des4,desval4,sumar4 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des4 = $dat['des4'];
                            $desval4 = $dat['desval4'];
                            $sumar4 = $dat['sumar4'];
                        }

                        if ($des4 != "") {
                            if ($des4 == "Cantidad") {
                                if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 < $subtotal4) {
                                    $subtotal4 = $subtotal4 - $desval4;
                                    $desval4 = number_format($desval4, 2, '.', '');
                                    $subtotal4 = number_format($subtotal4, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval4</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des4 == "Porcentaje") {
                                if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100) {
                                    $esteporcentaje = $subtotal4 * $desval4 / 100;

                                    $subtotal4 = $subtotal4 - $esteporcentaje;
                                    $subtotal4 = number_format($subtotal4, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval4%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal4</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar4 != "" && $sumar4 != 0 && is_numeric($sumar4)) {
                            $subtotal4 = $subtotal4 + $sumar4;
                            $sumar4 = number_format($sumar4, 2, '.', '');
                            $subtotal4 = number_format($subtotal4, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Renta de Equipos</b></td>
                                    <td align="center"><b> $$sumar4</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal4</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal5</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des5,desval5,sumar5 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des5 = $dat['des5'];
                            $desval5 = $dat['desval5'];
                            $sumar5 = $dat['sumar5'];
                        }

                        if ($des5 != "") {
                            if ($des5 == "Cantidad") {
                                if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 < $subtotal5) {
                                    $subtotal5 = $subtotal5 - $desval5;
                                    $desval5 = number_format($desval5, 2, '.', '');
                                    $subtotal5 = number_format($subtotal5, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval5</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des5 == "Porcentaje") {
                                if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100) {
                                    $esteporcentaje = $subtotal5 * $desval5 / 100;

                                    $subtotal5 = $subtotal5 - $esteporcentaje;
                                    $subtotal5 = number_format($subtotal5, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval5%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal5</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar5 != "" && $sumar5 != 0 && is_numeric($sumar5)) {
                            $subtotal5 = $subtotal5 + $sumar5;
                            $sumar5 = number_format($sumar5, 2, '.', '');
                            $subtotal5 = number_format($subtotal5, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Servicios</b></td>
                                    <td align="center"><b> $$sumar5</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal5</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table style='width: 100%;'>
                        <tr>
                            <th style='width: 120px; text-align: center;'></th>
                            <th style='width: 70px; text-align: center;'><b>Cant</b></th>
                            <th style='width: 100px; text-align: center;'><b>Código</b></th>
                            <th style='width: 400px;'><b>Nombre</b></th>
                            <th style='width: 100px; text-align: center;'><b>Precio</b></th>
                            <th style='width: 120px; text-align: center;'><b>Subtotal</b></th>
                            <th style='width: 120px;'><b>Acción</b></th>
                        </tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        echo "<input type='hidden' name='user" . $contador . "' id='user" . $contador . "' value='" . $ahoritaconectado . "'>";

                                        if ($ahoritaconectado == "admin" || $ahoritaconectado == "amedina" || $ahoritaconectado == "drarias" || $ahoritaconectado == "gerencia") {
                                            echo "<input type='button' class='btn-borrar' name='delbutton" . $contador . "' id='delbutton" . $contador . "' value='Borrar' onclick=delete_insumo_cargos('" . $contador . "');>";
                                        }
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal6</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                            echo "</td>";
                        echo "</tr>";

                        $estedes = mysqli_query($conx, "select des6,desval6,sumar6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                            $sumar6 = $dat['sumar6'];
                        }

                        if ($des6 != "") {
                            if ($des6 == "Cantidad") {
                                if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 < $subtotal6) {
                                    $subtotal6 = $subtotal6 - $desval6;
                                    $desval6 = number_format($desval6, 2, '.', '');
                                    $subtotal6 = number_format($subtotal6, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento</b></td>
                                            <td align="center"><b> $$desval6</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            if ($des6 == "Porcentaje") {
                                if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100) {
                                    $esteporcentaje = $subtotal6 * $desval6 / 100;

                                    $subtotal6 = $subtotal6 - $esteporcentaje;
                                    $subtotal6 = number_format($subtotal6, 2, '.', '');
                                    $esteporcentaje = number_format($esteporcentaje, 2, '.', '');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="5" align="right"><b>Descuento $desval6%</b></td>
                                            <td align="center"><b> $$esteporcentaje</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;
                                }
                            }

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal6</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        } // del if($des1 != "")

                        if ($sumar6 != "" && $sumar6 != 0 && is_numeric($sumar6)) {
                            $subtotal6 = $subtotal6 + $sumar6;

                            $sumar6 = number_format($sumar6, 2, '.', '');
                            $subtotal6 = number_format($subtotal6, 2, '.', '');

                            echo <<<ESTO
                                <tr>
                                    <td colspan="5" align="right"><b>Cargo Administrativo por Exámenes</b></td>
                                    <td align="center"><b> $$sumar6</b></td>
                                    <td align='center'></td>
                                </tr>
                            ESTO;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotal6</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }


            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------
            $total = $subtotal1 + $subtotal2 + $subtotal3 + $subtotal4 + $subtotal5 + $subtotal6 + $subtotal7;
            $total = number_format($total, 2, '.', '');

            $otrainfo = mysqli_query($conx, "select exlab,exgab,honorarios,otroscargos from cargos where id='$esteid'");
            while ($dat = mysqli_fetch_array($otrainfo)) {
                $exlab = $dat['exlab'];
                $exgab = $dat['exgab'];
                $honorarios = $dat['honorarios'];
                $otroscargos = $dat['otroscargos'];
            }

            $honoreales = mysqli_query($conx, "select id,monto from honoreales where cuenta_id='$esteid'");
            $countHonorarios = mysqli_num_rows($honoreales);

            if ($exlab != '' && is_numeric($exlab)) {
                $showexlab = number_format($exlab, 2, '.', '');
            } else {
                $showexlab = "";
            }

            if ($exgab != '' && is_numeric($exgab)) {
                $showexgab = number_format($exgab, 2, '.', '');
            } else {
                $showexgab = "";
            }

            $showhonorarios = 0.00;

            if ($countHonorarios > 0) {
                $montohonorarios = 0.00;

                while ($dat = mysqli_fetch_array($honoreales)) {
                    $montohonorarios = $dat["monto"];

                    if ($montohonorarios != '' && is_numeric($montohonorarios)) {
                        $showhonorarios += number_format($montohonorarios, 2, '.', '');
                    }
                }
            }

            if ($otroscargos != '' && is_numeric($otroscargos)) {
                $showotroscargos = number_format($otroscargos, 2, '.', '');
            } else {
                $showotroscargos = "";
            }

            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td>OTROS EXAMENES DE LABORATORIO</td>";
                        echo "<td class='establa' align='right'>US$ $showexlab</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td>OTROS EXAMENES DE GABINETE</td>";
                        echo "<td class='establa' align='right'>US$ $showexgab</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</div>";


            //-------------------DEVOLUCIONES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devoluciones where cuenta='$esteid' order by nombre asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>DEVOLUCIONES</b></div><br />";

            $subtotaldev = 0;

            $meddev = 0;
            $insdev = 0;
            $inspredev = 0; //Insumos prestación de servicios
            $alidev = 0;
            $equdev = 0;
            $serdev = 0;
            $exadev = 0;

            $porcenmeddev = 0;
            $porceninsdev = 0;
            $porceninspredev = 0; //Insumos prestación de servicios
            $porcenalidev = 0;
            $porcenequdev = 0;
            $porcenserdev = 0;
            $porcenexadev = 0;

            $estevalortotal = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<td></td>";
                            echo "<td ><b>Cant</b></td>";
                            echo "<td ><b>Código</b></td>";
                            echo "<td ><b>Nombre</b></td>";
                            echo "<td ><b>Precio</b></td>";
                            echo "<td ><b>Subtotal</b></td>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $tipo = $res['tipo'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                echo "</tr>";
                            echo "</form>";

                            $estevalor = 0;

                            if ($tipo == "medicamento") {
                                $meddev = $meddev + $sub;
                                if ($des1 == "Porcentaje") {
                                    if ($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100) {
                                        $estevalor = $sub * $desval1 / 100;

                                        $porcenmeddev = $porcenmeddev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "insumo") {
                                $insdev = $insdev + $sub;
                                if ($des2 == "Porcentaje") {
                                    if ($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100) {
                                        $estevalor = $sub * $desval2 / 100;

                                        $porceninsdev = $porceninsdev + $estevalor;
                                    }
                                }
                            }

                            //-----------------------------Insumos Prestación de Servicios-----------------------------------
                            if ($tipo == "insumo_pres" || $tipo == "medicamento_pres") {
                                $inspredev = $inspredev + $sub;
                                if ($des7 == "Porcentaje") {
                                    if ($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100) {
                                        $estevalor = $sub * $desval7 / 100;

                                        $porceninspredev = $porceninspredev + $estevalor;
                                    }
                                }
                            }
                            //-----------------------------------------------------------------------------------------------

                            if ($tipo == "alimento") {
                                $alidev = $alidev + $sub;
                                if ($des3 == "Porcentaje") {
                                    if ($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100) {
                                        $estevalor = $sub * $desval3 / 100;

                                        $porcenalidev = $porcenalidev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "equipo") {
                                $equdev = $equdev + $sub;

                                if ($des4 == "Porcentaje") {
                                    if ($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100) {
                                        $estevalor = $sub * $desval4 / 100;

                                        $porcenequdev = $porcenequdev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "servicio") {
                                $serdev = $serdev + $sub;
                                if ($des5 == "Porcentaje") {
                                    if ($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100) {
                                        $estevalor = $sub * $desval5 / 100;

                                        $porcenserdev = $porcenserdev + $estevalor;
                                    }
                                }
                            }

                            if ($tipo == "examen") {
                                $exadev = $exadev + $sub;

                                if ($des6 == "Porcentaje") {
                                    if ($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100) {
                                        $estevalor = $sub * $desval6 / 100;

                                        $porcenexadev = $porcenexadev + $estevalor;
                                    }
                                }
                            }

                            $contador++;

                            $subtotaldev = $subtotaldev + $sub;

                            $estevalortotal = $estevalortotal + $estevalor;
                        } // del while

                        $subtotaldev = number_format($subtotaldev, 2, '.', '');

                        echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotaldev</b>";
                            echo "</td>";
                        echo "</tr>";

                        if ($estevalortotal != 0) {
                            $estevalortotal = number_format($estevalortotal, 2, '.', '');

                            $subtotaldev = $subtotaldev - $estevalortotal;

                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>% Descuento</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$estevalortotal</b>";
                                echo "</td>";
                            echo "</tr>";
                            echo "<tr>";
                                echo "<td colspan='5' align='right'>";
                                    echo "<b>SUBTOTAL</b>";
                                echo "</td>";
                                echo "<td align='center'>";
                                    echo "<b>$$subtotaldev</b>";
                                echo "</td>";
                            echo "</tr>";
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-----------------------------------------------------------------------------------------------------------------------------
            //-----------------------------------------------------------------------------------------------------------------------------

            $subtotal1condev = $subtotal1 - $meddev + $porcenmeddev;
            $subtotal1condev = number_format($subtotal1condev, 2, '.', '');

            $subtotal2condev = $subtotal2 - $insdev + $porceninsdev;
            $subtotal2condev = number_format($subtotal2condev, 2, '.', '');

            $subtotal3condev = $subtotal3 - $alidev + $porcenalidev;
            $subtotal3condev = number_format($subtotal3condev, 2, '.', '');

            $subtotal4condev = $subtotal4 - $equdev + $porcenequdev;
            $subtotal4condev = number_format($subtotal4condev, 2, '.', '');

            $subtotal5condev = $subtotal5 - $serdev + $porcenserdev;
            $subtotal5condev = number_format($subtotal5condev, 2, '.', '');

            $subtotal6condev = $subtotal6 - $exadev + $porcenexadev;
            $subtotal6condev = number_format($subtotal6condev, 2, '.', '');

            //----------------Insumos Prestación de Servicios----------------------
            $subtotal7condev = $subtotal7 - $inspredev + $porceninspredev;
            $subtotal7condev = number_format($subtotal7condev, 2, '.', '');
            //---------------------------------------------------------------------


            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL MEDICAMENTOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal1</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal1condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL INSUMOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal2</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal2condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL INSUMOS PARA PRESTACIÓN DE SERVICIOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal7</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal7condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL ALIMENTOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal3</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal3condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL RENTA DE EQUIPOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal4</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal4condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL SERVICIOS</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal5</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal5condev</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>TOTAL EXAMENES</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal6</td>";
                        echo "<td class='establa' align='right'>US$ $subtotal6condev</td>";
                    echo "</tr>";

                    if ($subtotaldev != "" && $subtotaldev != 0) {
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL DEVOLUCIONES</td>";
                            echo "<td class='establa'><span style='color:#990000;'>US$ - $subtotaldev</span></td>";
                            echo "<td></td>";
                        echo "</tr>";
                    }
                echo "</table>";
            echo "</div>";



            $total = $total - $subtotaldev;

            $total = number_format($total, 2, '.', '');



            echo "<div align='center' style='color:#000000;font-size: 15px;'><u><b>CUENTA HOSPITALARIA TOTAL: US$ $total</b></u></div><br />";


            echo "<div class='pedidoo'>";
                echo "<table align='center' cellspacing='0' cellpadding='0'>";
                    echo "<tr>";
                        echo "<td class='establa'>HONORARIOS MÉDICOS</td>";
                        echo "<td class='establa' align='right'>US$ $showhonorarios</td>";
                    echo "</tr>";
                    echo "<tr>";
                        echo "<td class='establa'>OTROS CARGOS</td>";
                        echo "<td class='establa' align='right'>US$ $showotroscargos</td>";
                    echo "</tr>";
                echo "</table>";
            echo "</div>";

            //$total = (double)$total + (double)$exlab + (double)$exgab + (double)$honorarios + (double)$otroscargos;
            $total = (float)$total + (float)$exlab + (float)$exgab + (float)$showhonorarios + (float)$otroscargos;
            $total = number_format($total, 2, '.', '');

            echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>TOTAL A PAGAR: US$ $total</b></u></div><br />";


            echo "<div align='center' style='color:#005888;'><b>ABONOS</b></div><br />";

            $sumaabonos = 0;

            $getprods = ("select * from cargos3 where cuenta='$esteid' order by fechapago asc,id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table cellpadding='0' cellspacing='0' border='0' align='center'>";
                        echo "<tr>";
                            echo "<th width='50' align='center' valign='top'><b>No.</b></th>";
                            echo "<th width='85' align='center' valign='top'><b>Fecha</b></th>";
                            echo "<th width='100' align='center' valign='top'><b>Monto</b></th>";
                            echo "<th align='center' width='400' valign='top'><b>Observaciones</b></th>";
                        echo "</tr>";

                        $contadorabonos = 1;
                        while ($data = mysqli_fetch_array($getprods2)) {
                            $idpago = $data['id'];
                            $fechapago = $data['fechapago'];
                            $montopago = $data['monto'];
                            $showobservaciones = nl2br($data['observaciones']);
                            $usuariopago = $data['usuario'];
                            $mostrarfechapago = fechanice($fechapago);
                            $mostrarestepago = number_format($montopago, 2, '.', '');

                            echo "<tr>";
                                echo "<td align='center' class='establa' valign='top'>$contadorabonos</td>";
                                echo "<td align='center' class='establa' valign='top'>$mostrarfechapago</td>";
                                echo "<td align='center' class='establa' valign='top'>$$mostrarestepago</td>";
                                echo "<td class='establa' valign='top'>$showobservaciones</td>";
                            echo "</tr>";

                            $contadorabonos++;

                            $sumaabonos = $sumaabonos + $montopago;
                        } // del while

                        $sumaabonos = number_format($sumaabonos, 2, '.', '');

                        echo "<tr><td colspan='2' align='right'><b>TOTAL ABONOS</b></td><td align='center'>$$sumaabonos</td><td colspan='3'></td></tr>";
                    echo "</table>";
                echo "</div>";
            }


            $total = $total - $sumaabonos;
            $total = number_format($total, 2, '.', '');

            echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>SALDO PENDIENTE: US$ $total</b></u></div><br />";
            echo "<br />";
            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------
            //-------------------------------------------------------------------------------------------------------------------------------------------------------------------
        } else {
            $contador = 1;

            echo "<br />";

            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>MEDICAMENTOS</b></div><br />";

            $subtotal1 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal1 = $subtotal1 + $sub;
                        } // del while

                        $subtotal1 = number_format($subtotal1, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des1,desval1 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des1 = $dat['des1'];
                            $desval1 = $dat['desval1'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS</b></div><br />";

            $subtotal2 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal2 = $subtotal2 + $sub;
                        } // del while

                        $subtotal2 = number_format($subtotal2, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des2,desval2 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des2 = $dat['des2'];
                            $desval2 = $dat['desval2'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='insumo_pres' or tipo='medicamento_pres' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th><th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des7,desval7 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des7 = $dat['des7'];
                            $desval7 = $dat['desval7'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>ALIMENTOS</b></div><br />";

            $subtotal3 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal3 = $subtotal3 + $sub;
                        } // del while

                        $subtotal3 = number_format($subtotal3, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des3,desval3 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des3 = $dat['des3'];
                            $desval3 = $dat['desval3'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des4,desval4 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des4 = $dat['des4'];
                            $desval4 = $dat['desval4'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des5,desval5 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des5 = $dat['des5'];
                            $desval5 = $dat['desval5'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from cargos2 where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx, $getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if ($resgetprods > 0) {
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='65' align='center'><b>Cant</b></th>";
                            echo "<th width='70' align='center'><b>Código</b></th>";
                            echo "<th width='380'><b>Nombre</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while ($res = mysqli_fetch_array($getprods2)) {
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio, 2, '.', '');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub, 2, '.', '');

                            echo "<form name='formdel" . $contador . "' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid" . $contador . "' id='itemid" . $contador . "' value='" . $itemid . "'>";
                                        echo "<input type='hidden' name='combooo" . $contador . "' id='combooo" . $contador . "' value='" . $esteid . "'>";
                                        //echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delete_insumo_cargos('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6, 2, '.', '');

                        $estedes = mysqli_query($conx, "select des6,desval6 from cargos where id='$esteid'");

                        while ($dat = mysqli_fetch_array($estedes)) {
                            $des6 = $dat['des6'];
                            $desval6 = $dat['desval6'];
                        }
                    echo "</table>";
                echo "</div><br />";
            }

            echo "<br />";
        }*/
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>