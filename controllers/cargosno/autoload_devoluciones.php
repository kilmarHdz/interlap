<?php session_start(); ?>
<style>
    .pedidoo table {
        width: 100% !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        margin-bottom: 1rem !important;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1) !important;
        min-width: 600px !important;
        border-collapse: collapse !important;
        margin: 0 !important;
        font-size: 14px !important;
        background: white !important;
    }

    .pedidoo table th {
        background-color: #0176b5 !important;
        color: white !important;
        padding: 12px 8px !important;
        text-align: left !important;
        border: 1px solid #e0e0e0 !important;
        font-weight: bold !important;
    }

    .pedidoo table td {
        padding: 10px 8px !important;
        text-align: left !important;
        border: 1px solid #e0e0e0 !important;
        background-color: white !important;
    }

    .titulo-equipos {
        color: #005888;
        font-size: 18px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 15px;
        padding: 10px;
        border-bottom: 2px solid #005888;
    }

    .pedidoo {
        width: 100%;
        overflow-x: auto;
    }

    .btn-delete {
        background-color: #ff4444;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        transition: background-color 0.3s;
    }

    .btn-delete:hover {
        background-color: #cc0000;
    }
</style>
<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    $rol = $_SESSION['vsRol'];

    if(array_key_exists('id', $_POST)){
        $esteid = (int)($_POST['id']);

        function fechanice($fecha){
            list($a, $m, $d) = explode("-", $fecha);
            $fecha = $d."-".$m."-".$a;
            return $fecha; 
        }

        if($rol == 1 || $rol == 2 || $rol == 9){ //Vista de items de cuenta para roles Gerencial, Administrador y Coordinador
            $contador = 1;

            echo "<br />";

            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>MEDICAMENTOS</b></div><br />";

            $subtotal1 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal1 = $subtotal1 + $sub;
                        } // del while

                        $subtotal1 = number_format($subtotal1,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS</b></div><br />";

            $subtotal2 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal2 = $subtotal2 + $sub;
                        } // del while

                        $subtotal2 = number_format($subtotal2,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //--------------INSUMOS PRESTACIÓN DE SERVICIOS-------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];
                            $nombre_area = $res['nombre_area'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre <label style='color: #666; font-style: italic;'>($nombre_area)</label></td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>ALIMENTOS</b></div><br />";

            $subtotal3 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th><th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal3 = $subtotal3 + $sub;
                        } // del while

                        $subtotal3 = number_format($subtotal3,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            $total = (double)$subtotal1 + (double)$subtotal2 + (double)$subtotal3 + (double)$subtotal4 + (double)$subtotal5 + (double)$subtotal6 + (double)$subtotal7;
            $total = number_format($total,2,'.','');
        }else if($rol == 15){ //Vista de items de cuenta para rol Botiquín
            $contador = 1;

            echo "<br />";

            //-------------------MEDICAMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='medicamento' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>MEDICAMENTOS</b></div><br />";

            $subtotal1 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal1 = $subtotal1 + $sub;
                        } // del while

                        $subtotal1 = number_format($subtotal1,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------INSUMOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='insumo' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS</b></div><br />";

            $subtotal2 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal2 = $subtotal2 + $sub;
                        } // del while

                        $subtotal2 = number_format($subtotal2,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //--------------INSUMOS PRESTACIÓN DE SERVICIOS-------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------ALIMENTOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='alimento' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>ALIMENTOS</b></div><br />";

            $subtotal3 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th><th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal3 = $subtotal3 + $sub;
                        } // del while

                        $subtotal3 = number_format($subtotal3,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            echo "<th width='75' align='center'><b>Precio</b></th>";
                            echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    echo "<td align='center' class='establa'>$$precio</td>";
                                    echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6,2,'.','');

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
                    echo "</table>";
                echo "</div><br />";
            }

            $total = (double)$subtotal1 + (double)$subtotal2 + (double)$subtotal3 + (double)$subtotal4 + (double)$subtotal5 + (double)$subtotal6 + (double)$subtotal7;
            $total = number_format($total,2,'.','');
        }else if ($rol == 3){ //Vista de items de cuenta para rol Enfermería
            $contador = 1;

            echo "<br />";

            //--------------INSUMOS PRESTACIÓN DE SERVICIOS-------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal7</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------RENTA DE EQUIPOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='equipo' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>RENTA DE EQUIPOS</b></div><br />";

            $subtotal4 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal4 = $subtotal4 + $sub;
                        } // del while

                        $subtotal4 = number_format($subtotal4,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal4</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------SERVICIOS----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='servicio' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>SERVICIOS</b></div><br />";

            $subtotal5 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal5 = $subtotal5 + $sub;
                        } // del while

                        $subtotal5 = number_format($subtotal5,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal5</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal6</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //$total = (double)$subtotal1 + (double)$subtotal2 + (double)$subtotal3 + (double)$subtotal4 + (double)$subtotal5 + (double)$subtotal6 + (double)$subtotal7;
            //$total = number_format($total,2,'.','');
        }else if($rol == 4 || $rol == 14){ //Vista de items de cuenta para roles Laboratorio y Rayos X
            $contador = 1;

            echo "<br />";

            //--------------INSUMOS PRESTACIÓN DE SERVICIOS-------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal7</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //-------------------EXAMENES----------------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and tipo='examen' order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>EXAMENES</b></div><br />";

            $subtotal6 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = $cantidad * $precio;
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal6 = $subtotal6 + $sub;
                        } // del while

                        $subtotal6 = number_format($subtotal6,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal6</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //$total = (double)$subtotal1 + (double)$subtotal2 + (double)$subtotal3 + (double)$subtotal4 + (double)$subtotal5 + (double)$subtotal6 + (double)$subtotal7;
            //$total = number_format($total,2,'.','');
        }else if($rol == 16){ //Vista de items de cuenta para rol Limpieza
            $contador = 1;

            echo "<br />";

            //--------------INSUMOS PRESTACIÓN DE SERVICIOS-------------------
            //-----------------------------------------------------------
            $getprods = ("select * from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
            $getprods2 = mysqli_query($conx,$getprods);
            $resgetprods = mysqli_num_rows($getprods2);

            echo "<div align='center' style='color:#005888;'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

            $subtotal7 = 0;

            if($resgetprods > 0){
                echo "<div class='pedidoo'>";
                    echo "<table border='0' cellpadding='0' cellspacing='0'>";
                        echo "<tr>";
                            echo "<th></th>";
                            echo "<th width='60' align='center'><b>Cant</b></th>";
                            echo "<th width='65' align='center'><b>Código</b></th>";
                            echo "<th width='270'><b>Nombre</b></th>";
                            //echo "<th width='75' align='center'><b>Precio</b></th>";
                            //echo "<th width='85' align='center'><b>Subtotal</b></th>";
                            echo "<th align='center' width='85'><b>Usuario</b></th>";
                            echo "<th><b>Acción</b></th>";
                        echo "</tr>";

                        while($res = mysqli_fetch_array($getprods2)){
                            $itemid = $res['id'];
                            $nombre = $res['nombre'];
                            $cantidad = $res['cantidad'];
                            $precio = $res['precio'];
                            $precio = number_format($precio,2,'.','');
                            $codigo = $res['codigo'];
                            $fechacargo = fechanice($res['fecha']);
                            $usuario = $res['usuario'];

                            $sub = ($cantidad+1-1) * ($precio+1-1);
                            $sub = number_format($sub,2,'.','');

                            echo "<form name='formdel".$contador."' style='margin:0;'>";
                                echo "<tr>";
                                    echo "<td align='center' class='establa'>$fechacargo</td>";
                                    echo "<td align='center' class='establa'>$cantidad</td>";
                                    echo "<td align='center' class='establa'>$codigo</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                    //echo "<td align='center' class='establa'>$$precio</td>";
                                    //echo "<td align='center' class='establa'>$$sub</td>";
                                    echo "<td align='center' class='establa'>$usuario</td>";
                                    echo "<td>";
                                        echo "<input type='hidden' name='itemid".$contador."' id='itemid".$contador."' value='".$itemid."'>";
                                        echo "<input type='hidden' name='combooo".$contador."' id='combooo".$contador."' value='".$esteid."'>";
                                        echo "<input type='button' class='btn-delete' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=borrar_item_devolucion('".$contador."');>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $contador++;

                            $subtotal7 = $subtotal7 + $sub;
                        } // del while

                        $subtotal7 = number_format($subtotal7,2,'.','');

                        /*echo "<tr>";
                            echo "<td colspan='5' align='right'>";
                                echo "<b>SUBTOTAL</b>";
                            echo "</td>";
                            echo "<td align='center'>";
                                echo "<b>$$subtotal7</b>";
                            echo "</td>";
                            echo "<td colspan='2' align='center'>";
                            echo "</td>";
                        echo "</tr>";*/
                    echo "</table>";
                echo "</div><br />";
            }

            //$total = (double)$subtotal1 + (double)$subtotal2 + (double)$subtotal3 + (double)$subtotal4 + (double)$subtotal5 + (double)$subtotal6 + (double)$subtotal7;
            //$total = number_format($total,2,'.','');
        }
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>