<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");
    require_once(__DIR__."/../../controllers/functions.php");

    $ahoritaconectado = $user;

    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=detalle_facturacion.xls");

    echo <<<ARRIBA
        <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
        <html xmlns="http://www.w3.org/1999/xhtml">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <title>Detalle Facturación</title>

            <style type="text/css">
                body{
                    font-family:Arial, Helvetica, sans-serif;
                    font-size:12px;
                    color: #000000;
                }

                .recuadrogris {
                    border-radius: 9px;
                    border: solid 1px #000000;
                    padding:5px 5px 5px 5px;
                    width:710px;
                }

                .recuadro {
                    border-radius: 8px;
                    border: solid 1px #000000;
                    padding:5px 5px 5px 5px;
                    width:690px;
                }

                .establa{
                    border: solid 1px #000;
                    padding:1px 1px 1px 1px;
                }
            </style>
        </head>
        <body>
    ARRIBA;

            if (array_key_exists('id',$_GET) && $_GET['id']!=""){
                $hoy = date("Y-m-d");
                $esteid = (int)($_GET['id']);

                $checkroll = mysqli_query($conx,"select cat from medicos where login='$ahoritaconectado'");
                $checkrollcuantos = mysqli_num_rows($checkroll);

                if($checkrollcuantos < 1){
                    $info = mysqli_query($conx,"select * from cargosno where id='$esteid'");
                    $numinfo = mysqli_num_rows($info);

                    if($numinfo == 0){
                        echo "No existe esta Cuenta<br /><br />";
                    }else{ // del if($numinfo
                        while($datoss = mysqli_fetch_array($info)){
                            $pid = $datoss['pid'];
                            $fechacirugia = $datoss['fechacirugia'];
                            $tipodecirugia = $datoss['tipodecirugia'];
                            $fechayabuena = fechaok($fechacirugia);
                            $habitacion = $datoss['habitacion'];
                        } // del while

                        $pexistencia = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2,fechanac from pacientesno where pid='$pid'");
                        while($info = mysqli_fetch_array($pexistencia)){
                            $nombre1 = $info['nombre1'];
                            $nombre2 = $info['nombre2'];
                            $apellido1 = $info['apellido1'];
                            $apellido2 = $info['apellido2'];
                            $fechanac = $info['fechanac'];
                        }

                        $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

                        $edad = calcage($fechanac);
                        if($edad == 0){
                            $mostraredad = "Menos de un año";
                        }else{
                            if($edad < 0){
                                $mostraredad = "No definida";
                            }else{
                                $mostraredad = $edad." Años";
                            }
                        }

                        date_default_timezone_set('America/El_Salvador');
                        $fechadehoy = fechaok(date("Y-m-d"));
                        $hora = date("H:i");

                        echo "<div align='center' class='tituloverde'>Cuenta de <b>".$nombrepaciente."</b></div><div align='center'><b>Detalle al $fechadehoy a las $hora hrs.</b><br /><br />";
                    } // del if($numinfo

                    //-------------------MEDICAMENTOS----------------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>MEDICAMENTOS</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal1 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    echo "<td width='75' align='center'><b>Precio</b></td>";
                                    echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("select sum(cantidad) as cantidad,precio,nombre from cargosno2 where cuenta='$esteid' and tipo='medicamento' and codigo='$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='medicamento' and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='medicamento' and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                echo "<td align='center' class='establa'>$$precio</td>";
                                                echo "<td align='center' class='establa'>$$sub</td>";
                                            echo "</tr>";
                                        }

                                        $subtotal1 = $subtotal1 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal1 = number_format($subtotal1,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal1</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des1,desval1,sumar1 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des1 = $dat['des1'];
                                    $desval1 = $dat['desval1'];
                                    $sumar1 = $dat['sumar1'];
                                }

                                if($des1 != ""){
                                    if($des1 == "Cantidad"){
                                        if($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 < $subtotal1){
                                            $subtotal1 = $subtotal1 - $desval1;
                                            $desval1 = number_format($desval1,2,'.','');
                                            $subtotal1 = number_format($subtotal1,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval1</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des1 == "Porcentaje"){
                                        if($desval1 != "" && $desval1 != 0 && is_numeric($desval1) && $desval1 <= 100){
                                            $esteporcentaje = $subtotal1* $desval1 / 100;
                                            $subtotal1 = $subtotal1 - $esteporcentaje;
                                            $subtotal1 = number_format($subtotal1,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval1%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal1</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar1 != "" && $sumar1 != 0 && is_numeric($sumar1)){
                                    $subtotal1 = $subtotal1 + $sumar1;
                                    $sumar1 = number_format($sumar1,2,'.','');
                                    $subtotal1 = number_format($subtotal1,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Medicamentos</b></td>
                                            <td align="center"><b> $$sumar1</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal1</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }// del if($resgetcods

                    //-------------------INSUMOS----------------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>INSUMOS</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and tipo='insumo' order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal2 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    echo "<td width='75' align='center'><b>Precio</b></td>";
                                    echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("select sum(cantidad) as cantidad,precio,nombre from cargosno2 where cuenta='$esteid' and tipo='insumo' and codigo='$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='insumo' and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='insumo' and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                echo "<td align='center' class='establa'>$$precio</td>";
                                                echo "<td align='center' class='establa'>$$sub</td>";
                                            echo "</tr>";
                                        }

                                        $subtotal2 = $subtotal2 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal2 = number_format($subtotal2,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal2</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des2,desval2,sumar2 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des2 = $dat['des2'];
                                    $desval2 = $dat['desval2'];
                                    $sumar2 = $dat['sumar2'];
                                }

                                if($des2 != ""){
                                    if($des2 == "Cantidad"){
                                        if($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 < $subtotal2){
                                            $subtotal2 = $subtotal2 - $desval2;
                                            $desval2 = number_format($desval2,2,'.','');
                                            $subtotal2 = number_format($subtotal2,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval2</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des2 == "Porcentaje"){
                                            if($desval2 != "" && $desval2 != 0 && is_numeric($desval2) && $desval2 <= 100){
                                            $esteporcentaje = $subtotal2* $desval2 / 100;
                                            $subtotal2 = $subtotal2 - $esteporcentaje;
                                            $subtotal2 = number_format($subtotal2,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval2%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal2</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar2 != "" && $sumar2 != 0 && is_numeric($sumar2)){
                                    $subtotal2 = $subtotal2 + $sumar2;
                                    $sumar2 = number_format($sumar2,2,'.','');
                                    $subtotal2 = number_format($subtotal2,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Insumos</b></td>
                                            <td align="center"><b> $$sumar2</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal2</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }// del if($resgetcods

                    //-------------INSUMOS PRESTACIÓN DE SERVICIOS------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal7 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    echo "<td width='75' align='center'><b>Precio</b></td>";
                                    echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("select sum(cantidad) as cantidad,precio,nombre from cargosno2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') and codigo='$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                echo "<td align='center' class='establa'>$$precio</td>";
                                                echo "<td align='center' class='establa'>$$sub</td>";
                                            echo "</tr>";
                                        }

                                        $subtotal7 = $subtotal7 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal7 = number_format($subtotal7,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal7</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des7, desval7, sumar7 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des7 = $dat['des7'];
                                    $desval7 = $dat['desval7'];
                                    $sumar7 = $dat['sumar7'];
                                }

                                if($des7 != ""){
                                    if($des7 == "Cantidad"){
                                        if($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 < $subtotal7){
                                            $subtotal7 = $subtotal7 - $desval7;
                                            $desval7 = number_format($desval7,2,'.','');
                                            $subtotal7 = number_format($subtotal7,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval7</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des7 == "Porcentaje"){
                                            if($desval7 != "" && $desval7 != 0 && is_numeric($desval7) && $desval7 <= 100){
                                            $esteporcentaje = $subtotal7 * $desval7 / 100;
                                            $subtotal7 = $subtotal7 - $esteporcentaje;
                                            $subtotal7 = number_format($subtotal7,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval7%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal7</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar7 != "" && $sumar7 != 0 && is_numeric($sumar7)){
                                    $subtotal7 = $subtotal7 + $sumar7;
                                    $sumar7 = number_format($sumar7,2,'.','');
                                    $subtotal7 = number_format($subtotal7,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Insumos</b></td>
                                            <td align="center"><b> $$sumar7</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal7</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }

                    //-------------------ALIMENTOS----------------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>ALIMENTOS</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and tipo='alimento' order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal3 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    echo "<td width='75' align='center'><b>Precio</b></td>";
                                    echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("SELECT SUM(cantidad) AS cantidad, precio, nombre FROM cargosno2 WHERE cuenta = '$esteid' AND tipo = 'alimento' AND codigo = '$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='alimento' and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='alimento' and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                echo "<td align='center' class='establa'>$$precio</td>";
                                                echo "<td align='center' class='establa'>$$sub</td>";
                                            echo "</tr>";
                                        }

                                        $subtotal3 = $subtotal3 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal3 = number_format($subtotal3,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal3</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des3,desval3,sumar3 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des3 = $dat['des3'];
                                    $desval3 = $dat['desval3'];
                                    $sumar3 = $dat['sumar3'];
                                }

                                if($des3 != ""){
                                    if($des3 == "Cantidad"){
                                        if($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 < $subtotal3){
                                            $subtotal3 = $subtotal3 - $desval3;
                                            $desval3 = number_format($desval3,2,'.','');
                                            $subtotal3 = number_format($subtotal3,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval3</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des3 == "Porcentaje"){
                                        if($desval3 != "" && $desval3 != 0 && is_numeric($desval3) && $desval3 <= 100){
                                            $esteporcentaje = $subtotal3* $desval3 / 100;
                                            $subtotal3 = $subtotal3 - $esteporcentaje;
                                            $subtotal3 = number_format($subtotal3,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval3%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal3</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar3 != "" && $sumar3 != 0 && is_numeric($sumar3)){
                                    $subtotal3 = $subtotal3 + $sumar3;
                                    $sumar3 = number_format($sumar3,2,'.','');
                                    $subtotal3 = number_format($subtotal3,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Alimentos</b></td>
                                            <td align="center"><b> $$sumar3</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal3</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }// del if($resgetcods

                    //-------------------RENTA DE EQUIPOS----------------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>RENTA DE EQUIPOS</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and tipo='equipo' order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal4 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    //echo "<td width='75' align='center'><b>Precio</b></td>";
                                    //echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                    echo "<td width='75' align='center'></td>";
                                    echo "<td width='85' align='center'></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("select sum(cantidad) as cantidad,precio,nombre from cargosno2 where cuenta='$esteid' and tipo='equipo' and codigo='$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='equipo' and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='equipo' and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                //echo "<td align='center' class='establa'>$$precio</td>";
                                                //echo "<td align='center' class='establa'>$$sub</td>";
                                                echo "<td align='center' class='establa' colspan='2'></td>";
                                            echo "</tr>";
                                        }

                                        $subtotal4 = $subtotal4 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal4 = number_format($subtotal4,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal4</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des4,desval4,sumar4 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des4 = $dat['des4'];
                                    $desval4 = $dat['desval4'];
                                    $sumar4 = $dat['sumar4'];
                                }

                                if($des4 != ""){
                                    if($des4 == "Cantidad"){
                                        if($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 < $subtotal4){
                                            $subtotal4 = $subtotal4 - $desval4;
                                            $desval4 = number_format($desval4,2,'.','');
                                            $subtotal4 = number_format($subtotal4,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval4</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des4 == "Porcentaje"){
                                        if($desval4 != "" && $desval4 != 0 && is_numeric($desval4) && $desval4 <= 100){
                                            $esteporcentaje = $subtotal4* $desval4 / 100;
                                            $subtotal4 = $subtotal4 - $esteporcentaje;
                                            $subtotal4 = number_format($subtotal4,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval4%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal4</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar4 != "" && $sumar4 != 0 && is_numeric($sumar4)){
                                    $subtotal4 = $subtotal4 + $sumar4;
                                    $sumar4 = number_format($sumar4,2,'.','');
                                    $subtotal4 = number_format($subtotal4,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Renta de Equipos</b></td>
                                            <td align="center"><b> $$sumar4</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal4</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }// del if($resgetcods

                    //-------------------SERVICIOS----------------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>SERVICIOS</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and tipo='servicio' order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal5 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    //echo "<td width='75' align='center'><b>Precio</b></td>";
                                    //echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                    echo "<td width='75' align='center'></td>";
                                    echo "<td width='85' align='center'></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("select sum(cantidad) as cantidad,precio,nombre from cargosno2 where cuenta='$esteid' and tipo='servicio' and codigo='$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='servicio' and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='servicio' and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                //echo "<td align='center' class='establa'>$$precio</td>";
                                                //echo "<td align='center' class='establa'>$$sub</td>";
                                                echo "<td align='center' class='establa' colspan='2'></td>";
                                            echo "</tr>";
                                        }

                                        $subtotal5 = $subtotal5 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal5 = number_format($subtotal5,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal5</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des5,desval5,sumar5 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des5 = $dat['des5'];
                                    $desval5 = $dat['desval5'];
                                    $sumar5 = $dat['sumar5'];
                                }

                                if($des5 != ""){
                                    if($des5 == "Cantidad"){
                                        if($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 < $subtotal5){
                                            $subtotal5 = $subtotal5 - $desval5;
                                            $desval5 = number_format($desval5,2,'.','');
                                            $subtotal5 = number_format($subtotal5,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval5</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des5 == "Porcentaje"){
                                        if($desval5 != "" && $desval5 != 0 && is_numeric($desval5) && $desval5 <= 100){
                                            $esteporcentaje = $subtotal5* $desval5 / 100;
                                            $subtotal5 = $subtotal5 - $esteporcentaje;
                                            $subtotal5 = number_format($subtotal5,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval5%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal5</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar5 != "" && $sumar5 != 0 && is_numeric($sumar5)){
                                    $subtotal5 = $subtotal5 + $sumar5;
                                    $sumar5 = number_format($sumar5,2,'.','');
                                    $subtotal5 = number_format($subtotal5,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Servicios</b></td>
                                            <td align="center"><b> $$sumar5</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal5</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }// del if($resgetcods

                    //-------------------EXAMENES----------------------------
                    //-----------------------------------------------------------
                    echo "<div align='center'><b>EXAMENES</b></div><br />";

                    $getcods = ("select distinct codigo from cargosno2 where cuenta='$esteid' and tipo='examen' order by id asc");
                    $getcods2 = mysqli_query($conx,$getcods);
                    $resgetcods = mysqli_num_rows($getcods2);

                    $subtotal6 = 0;

                    if($resgetcods > 0){
                        echo "<div class='pedidoo'>";
                            echo "<table border='0' cellpadding='0' cellspacing='0'>";
                                echo "<tr>";
                                    echo "<td width='65' align='center'><b>Cant.</b></td>";
                                    echo "<td width='70' align='center'><b>Código</b></td>";
                                    echo "<td width='330'><b>Nombre</b></td>";
                                    echo "<td width='75' align='center'><b>Precio</b></td>";
                                    echo "<td width='85' align='center'><b>Subtotal</b></td>";
                                echo "</tr>";

                                while($datacod = mysqli_fetch_array($getcods2)){
                                    $estecod = $datacod['codigo'];

                                    $getprods = ("select sum(cantidad) as cantidad,precio,nombre from cargosno2 where cuenta='$esteid' and tipo='examen' and codigo='$estecod' GROUP BY precio ORDER BY id ASC");
                                    $getprods2 = mysqli_query($conx,$getprods);
                                    $resgetprods = mysqli_num_rows($getprods2);

                                    while($res = mysqli_fetch_array($getprods2)){
                                        $nombre = $res['nombre'];
                                        $cantidad = $res['cantidad'];
                                        $precio_bd = $res['precio'];
                                        $precio = number_format($precio_bd,2,'.','');

                                        $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='examen' and codigo='$estecod' and precio='$precio'"),0);

                                        if(!empty($getdev)){
                                            $getdev = $getdev;
                                        }else{
                                            $getdev = unresmas(mysqli_query($conx,"select sum(cantidad) from devolucionesno where cuenta='$esteid' and tipo='examen' and codigo='$estecod' and precio='$precio_bd'"),0);
                                        }

                                        $cantidad = $cantidad - $getdev;

                                        $sub = $cantidad * $precio;
                                        $sub = number_format($sub,2,'.','');

                                        if($cantidad != 0){
                                            echo "<tr>";
                                                echo "<td align='center' class='establa'>$cantidad</td>";
                                                echo "<td align='center' class='establa'>$estecod</td>";
                                                echo "<td class='establa'>$nombre</td>";
                                                echo "<td align='center' class='establa'>$$precio</td>";
                                                echo "<td align='center' class='establa'>$$sub</td>";
                                            echo "</tr>";
                                        }

                                        $subtotal6 = $subtotal6 + $sub;
                                    } // del while($res = 
                                } // del while $datacod

                                $subtotal6 = number_format($subtotal6,2,'.','');

                                echo "<tr>";
                                    echo "<td colspan='4' align='right'>";
                                        echo "<b>SUBTOTAL</b>";
                                    echo "</td>";
                                    echo "<td align='center'>";
                                        echo "<b>$$subtotal6</b>";
                                    echo "</td>";
                                echo "</tr>";

                                $estedes = mysqli_query($conx,"select des6,desval6,sumar6 from cargosno where id='$esteid'");
                                while($dat = mysqli_fetch_array($estedes)){
                                    $des6 = $dat['des6'];
                                    $desval6 = $dat['desval6'];
                                    $sumar6 = $dat['sumar6'];
                                }

                                if($des6 != ""){
                                    if($des6 == "Cantidad"){
                                        if($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 < $subtotal6){
                                            $subtotal6 = $subtotal6 - $desval6;
                                            $desval6 = number_format($desval6,2,'.','');
                                            $subtotal6 = number_format($subtotal6,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento</b></td>
                                                    <td align="center"><b> $$desval6</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    if($des6 == "Porcentaje"){
                                        if($desval6 != "" && $desval6 != 0 && is_numeric($desval6) && $desval6 <= 100){
                                            $esteporcentaje = $subtotal6* $desval6 / 100;
                                            $subtotal6 = $subtotal6 - $esteporcentaje;
                                            $subtotal6 = number_format($subtotal6,2,'.','');
                                            $esteporcentaje = number_format($esteporcentaje,2,'.','');

                                            echo <<<ESTO
                                                <tr>
                                                    <td colspan="4" align="right"><b>Descuento $desval6%</b></td>
                                                    <td align="center"><b> $$esteporcentaje</b></td>
                                                </tr>
                                            ESTO;
                                        }
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal6</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                } // del if($des1 != "")

                                if($sumar6 != "" && $sumar6 != 0 && is_numeric($sumar6)){
                                    $subtotal6 = $subtotal6 + $sumar6;
                                    $sumar6 = number_format($sumar6,2,'.','');
                                    $subtotal6 = number_format($subtotal6,2,'.','');

                                    echo <<<ESTO
                                        <tr>
                                            <td colspan="4" align="right"><b>Cargo Administrativo por Exámenes</b></td>
                                            <td align="center"><b> $$sumar6</b></td>
                                            <td align='center'></td>
                                        </tr>
                                    ESTO;

                                    echo "<tr>";
                                        echo "<td colspan='4' align='right'>";
                                            echo "<b>SUBTOTAL</b>";
                                        echo "</td>";
                                        echo "<td align='center'>";
                                            echo "<b>$$subtotal6</b>";
                                        echo "</td>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        echo "</div><br />";
                    }// del if($resgetcos

                    //-----------------------------------------------------------------------------------------------------------------------------
                    //-----------------------------------------------------------------------------------------------------------------------------

                    $total = (double)$subtotal1 + (double)$subtotal2 + (double)$subtotal3 + (double)$subtotal4 + (double)$subtotal5 + (double)$subtotal6 + (double)$subtotal7;
                    $total = number_format($total,2,'.','');

                    $otrainfo = mysqli_query($conx,"select exlab,exgab,honorarios,otroscargos from cargosno where id='$esteid'");
                    while($dat = mysqli_fetch_array($otrainfo)){
                        $exlab = $dat['exlab'];
                        $exgab = $dat['exgab'];
                        $honorarios = $dat['honorarios'];
                        $otroscargos = $dat['otroscargos'];
                    }

                    if($exlab != '' && is_numeric($exlab)){
                        $showexlab = number_format($exlab,2,'.','');
                    }else{
                        $showexlab = "";
                    }

                    if($exgab != '' && is_numeric($exgab)){
                        $showexgab = number_format($exgab,2,'.','');
                    }else{
                        $showexgab = "";
                    }

                    if($honorarios != '' && is_numeric($honorarios)){
                        $showhonorarios = number_format($honorarios,2,'.','');
                    }else{
                        $showhonorarios = "";
                    }

                    if($otroscargos != '' && is_numeric($otroscargos)){
                        $showotroscargos = number_format($otroscargos,2,'.','');
                    }else{
                        $showotroscargos = "";
                    }

                    echo "<table align='center' cellspacing='0' cellpadding='0'>";
                        echo "<tr>";
                            echo "<td class='establa'>OTROS EXAMENES DE LABORATORIO</td>";
                            echo "<td class='establa' align='right'>US$ $showexlab</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>OTROS EXAMENES DE GABINETE</td>";
                            echo "<td class='establa' align='right'>US$ $showexgab</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL MEDICAMENTOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal1</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL INSUMOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal2</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL INSUMOS PARA PRESTACIÓN DE SERVICIOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal7</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL ALIMENTOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal3</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL RENTA DE EQUIPOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal4</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL SERVICIOS</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal5</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>TOTAL EXAMENES</td>";
                            echo "<td class='establa' align='right'>US$ $subtotal6</td>";
                        echo "</tr>";
                    echo "</table><br />";

                    $total = number_format($total,2,'.','');

                    echo "<div align='center' style='color:#000000;font-size: 15px;'><u><b>CUENTA HOSPITALARIA TOTAL: US$ $total</b></u></div><br />";

                    echo "<table align='center' cellspacing='0' cellpadding='0'>";
                        echo "<tr>";
                            echo "<td class='establa'>HONORARIOS MÉDICOS</td>";
                            echo "<td class='establa' align='right'>US$ $showhonorarios</td>";
                        echo "</tr>";
                        echo "<tr>";
                            echo "<td class='establa'>OTROS CARGOS</td>";
                            echo "<td class='establa' align='right'>US$ $showotroscargos</td>";
                        echo "</tr>";
                    echo "</table><br />";

                    $total = (double)$total + (double)$exlab + (double)$exgab + (double)$honorarios + (double)$otroscargos;
                    $total = number_format($total,2,'.','');

                    echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>TOTAL A PAGAR: US$ $total</b></u></div><br />";

                    echo "<div align='center'><b>ABONOS</b></div><br />";

                    $sumaabonos = 0;

                    $getprods = ("select * from cargosno3 where cuenta='$esteid' order by fechapago asc,id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    if($resgetprods > 0){
                        echo "<table cellpadding='0' cellspacing='0' border='0' align='center'>";
                            echo "<tr>";
                                echo "<td width='50' align='center' valign='top'><b>No.</b></td>";
                                echo "<td width='85' align='center' valign='top'><b>Fecha</b></td>";
                                echo "<td width='100' align='center' valign='top'><b>Monto</b></td>";
                            echo "</tr>";

                            $contadorabonos = 1;

                            while($data = mysqli_fetch_array($getprods2)){
                                $idpago = $data['id'];
                                $fechapago = $data['fechapago'];
                                $montopago = $data['monto'];
                                $usuariopago = $data['usuario'];

                                $mostrarfechapago = fechanice($fechapago);
                                $mostrarestepago = number_format($montopago,2,'.','');

                                echo "<tr>";
                                    echo "<td align='center' class='establa' valign='top'>$contadorabonos</td>";
                                    echo "<td align='center' class='establa' valign='top'>$mostrarfechapago</td>";
                                    echo "<td align='center' class='establa' valign='top'>$$mostrarestepago</td>";
                                echo "</tr>";

                                $contadorabonos++;

                                $sumaabonos = $sumaabonos + $montopago;
                            } // del while

                            $sumaabonos = number_format($sumaabonos,2,'.','');

                            echo "<tr>";
                                echo "<td colspan='2' align='right'><b>TOTAL ABONOS</b></td>";
                                echo "<td align='center'>$$sumaabonos</td><td colspan='3'></td>";
                            echo "</tr>";
                        echo "</table><br />";
                    }

                    $total = $total - $sumaabonos;
                    $total = number_format($total,2,'.','');

                    echo "<div align='center' style='color:#000000;font-size: 17px;'><u><b>SALDO PENDIENTE: US$ $total</b></u></div><br />";
                    echo "<br />";
                }else{
                    $info = mysqli_query($conx,"select * from cargosno where id='$esteid'");
                    $numinfo = mysqli_num_rows($info);

                    if($numinfo == 0){
                        echo "No existe esta Cuenta<br /><br />";
                    }else{ // del if($numinfo
                        while($datoss = mysqli_fetch_array($info)){
                            $pid = $datoss['pid'];
                            $fechacirugia = $datoss['fechacirugia'];
                            $tipodecirugia = $datoss['tipodecirugia'];
                            $fechayabuena = fechaok($fechacirugia);
                            $habitacion = $datoss['habitacion'];
                        } // del while

                        $pexistencia = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2,fechanac from pacientesno where pid='$pid'");
                        while($info = mysqli_fetch_array($pexistencia)){
                            $nombre1 = $info['nombre1'];
                            $nombre2 = $info['nombre2'];
                            $apellido1 = $info['apellido1'];
                            $apellido2 = $info['apellido2'];
                            $fechanac = $info['fechanac'];
                        }

                        $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

                        $edad = calcage($fechanac);
                        if($edad == 0){
                            $mostraredad = "Menos de un año";
                        }else{
                            if($edad < 0){
                                $mostraredad = "No definida";
                            }else{
                                $mostraredad = $edad." Años";
                            }
                        }

                        date_default_timezone_set('America/El_Salvador');
                        $fechadehoy = fechaok(date("Y-m-d"));
                        $hora = date("H:i");

                        echo "<div align='center' class='tituloverde'>Cuenta de <b>".$nombrepaciente."</b></div><div align='center'><b>Detalle al $fechadehoy a las $hora hrs.</b><br />";
                    } // del if($numinfo

                    $contador = 1;

                    echo "<br />";

                    //-------------------MEDICAMENTOS----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and tipo='medicamento' order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>MEDICAMENTOS</b></div><br />";

                    $subtotal1 = 0;

                    if($resgetprods > 0){

                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal1 = $subtotal1 + $sub;

                            } // del while



                            $subtotal1 = number_format($subtotal1,2,'.','');



                            $estedes = mysqli_query($conx,"select des1,desval1 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des1 = $dat['des1'];

                                $desval1 = $dat['desval1'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }

                    //-------------------INSUMOS----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and tipo='insumo' order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>INSUMOS</b></div><br />";

                    $subtotal2 = 0;

                    if($resgetprods > 0){
                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal2 = $subtotal2 + $sub;

                            } // del while



                            $subtotal2 = number_format($subtotal2,2,'.','');



                            $estedes = mysqli_query($conx,"select des2,desval2 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des2 = $dat['des2'];

                                $desval2 = $dat['desval2'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }

                    //-------------------INSUMOS PRESTACIÓN DE SERVICIOS----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and (tipo='insumo_pres' or tipo='medicamento_pres') order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>INSUMOS PARA PRESTACIÓN DE SERVICIOS</b></div><br />";

                    $subtotal7 = 0;

                    if($resgetprods > 0){
                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal7 = $subtotal7 + $sub;

                            } // del while



                            $subtotal7 = number_format($subtotal7,2,'.','');



                            $estedes = mysqli_query($conx,"select des7,desval7 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des7 = $dat['des7'];

                                $desval7 = $dat['desval7'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }

                    //-------------------ALIMENTOS----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and tipo='alimento' order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>ALIMENTOS</b></div><br />";

                    $subtotal3 = 0;

                    if($resgetprods > 0){
                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal3 = $subtotal3 + $sub;

                            } // del while



                            $subtotal3 = number_format($subtotal3,2,'.','');



                            $estedes = mysqli_query($conx,"select des3,desval3 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des3 = $dat['des3'];

                                $desval3 = $dat['desval3'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }

                    //-------------------RENTA DE EQUIPOS----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and tipo='equipo' order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>RENTA DE EQUIPOS</b></div><br />";

                    $subtotal4 = 0;

                    if($resgetprods > 0){
                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal4 = $subtotal4 + $sub;

                            } // del while



                            $subtotal4 = number_format($subtotal4,2,'.','');



                            $estedes = mysqli_query($conx,"select des4,desval4 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des4 = $dat['des4'];

                                $desval4 = $dat['desval4'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }

                    //-------------------SERVICIOS----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and tipo='servicio' order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>SERVICIOS</b></div><br />";

                    $subtotal5 = 0;

                    if($resgetprods > 0){
                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal5 = $subtotal5 + $sub;

                            } // del while



                            $subtotal5 = number_format($subtotal5,2,'.','');



                            $estedes = mysqli_query($conx,"select des5,desval5 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des5 = $dat['des5'];

                                $desval5 = $dat['desval5'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }

                    //-------------------EXAMENES----------------------------
                    //-----------------------------------------------------------
                    $getprods = ("select * from cargosno2 where cuenta='$esteid' and tipo='examen' order by id asc");
                    $getprods2 = mysqli_query($conx,$getprods);
                    $resgetprods = mysqli_num_rows($getprods2);

                    echo "<div align='center'><b>EXAMENES</b></div><br />";

                    $subtotal6 = 0;

                    if($resgetprods > 0){
                        echo "<div class='pedidoo'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'><tr><td width='65' align='center'><b>Cant.</b></td><td width='70' align='center'><b>Código</b></td><td width='380'><b>Nombre</b></td></tr>";



                            while($res = mysqli_fetch_array($getprods2)){

                                $itemid = $res['id'];

                                $nombre = $res['nombre'];

                                $cantidad = $res['cantidad'];

                                $precio = $res['precio'];

                                $precio = number_format($precio,2,'.','');

                                $codigo = $res['codigo'];



                                $sub = $cantidad * $precio;

                                $sub = number_format($sub,2,'.','');



                                echo "<form name='formdel".$contador."' style='margin:0;'>";

                                    echo "<tr>";

                                        echo "<td align='center' class='establa'>$cantidad</td><td align='center' class='establa'>$codigo</td><td class='establa'>$nombre</td>";

                                    echo "</tr>";

                                echo "</form>";

                                $contador++;

                                $subtotal6 = $subtotal6 + $sub;

                            } // del while



                            $subtotal6 = number_format($subtotal6,2,'.','');



                            $estedes = mysqli_query($conx,"select des6,desval6 from cargosno where id='$esteid'");

                            while($dat = mysqli_fetch_array($estedes)){

                                $des6 = $dat['des6'];

                                $desval6 = $dat['desval6'];

                            }

                            echo "</table>";

                        echo "</div><br />";

                    }
                }
            }

    echo <<<ABAJO
        </body>
        </html>
    ABAJO;
?>