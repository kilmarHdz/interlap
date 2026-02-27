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
    <title>INTERLAP | Ver abonos</title>
    <script type="text/javascript" src="./assets/js/cargos/borrar_abono_cargos.js"></script>
    <link rel="stylesheet" href="./assets/css/cargos/devolucionesnew.css">
</head>

<body>
    <div class="contenedor">
        <?php
        if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
            $id = (int)$_GET['id'];

            $info = mysqli_query($conx, "select * from cargos where id='$id'");
            $resgetinfo = mysqli_num_rows($info);

            if ($resgetinfo < 1) {
                echo "No existe esta Cuenta<br /><br />";
            } else {
                while ($datoss = mysqli_fetch_array($info)) {
                    $pid = $datoss['pid'];
                    $fechacirugia = $datoss['fechacirugia'];
                    $tipodecirugia = $datoss['tipodecirugia'];
                    $fechayabuena = fechaok($fechacirugia);
                    $habitacion = $datoss['habitacion'];
                    $activo = $datoss['activo'];
                }
                $pexistencia = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2,fechanac from pacientes where pid='$pid'");
                while ($info = mysqli_fetch_array($pexistencia)) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                    $fechanac = $info['fechanac'];
                }
                $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

        ?>
                <div class="contenidoarriba">
                    <div class="form-title">Ver abonos de cuenta <b><?php echo $nombrepaciente; ?></b></div>
                    <div class="form-label" align='center'>Cuenta del <?php echo $fechayabuena; ?></div>
                    <?php
                    $hoy = date("Y-m-d");
                    $getprods = ("select * from cargos3 where cuenta='$id' order by fechapago asc,id asc");
                    $getprods2 = mysqli_query($conx, $getprods);
                    $resgetprods = mysqli_num_rows($getprods2);
                    
                    if ($resgetprods > 0) {

                        echo "<table class='table'>
                            <tr>
                                <th>No.</th>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Observaciones</th>
                                <th>Sobre el Depósito</th>
                                <th>Usuario</th>
                            </tr>";
                        $contador = 1;

                        $suma = 0;

                        while ($data = mysqli_fetch_array($getprods2)) {

                            $idpago = $data['id'];

                            $fechapago = $data['fechapago'];

                            $montopago = $data['monto'];

                            $showobservaciones = nl2br($data['observaciones']);

                            $usuariopago = $data['usuario'];

                            $codigo = $data['codigo'];



                            $depositada = $data['depositada'];

                            $tipopago = $data['tipopago'];

                            $cuentadebanco = $data['cuentadebanco'];

                            $montotarjeta = $data['montotarjeta'];

                            $comisiontarjeta = $data['comisiontarjeta'];

                            $ivatarjeta = $data['ivatarjeta'];

                            $chequenumero = $data['chequenumero'];



                            $mostrarfechapago = fechanice($fechapago);

                            $mostrarestepago = number_format($montopago, 2, '.', '');



                            echo "<tr>
                            <td align='center' class='establa_verabonos_cargosno' valign='top'>$contador</td>
                            <td align='center' class='establa_verabonos_cargosno' valign='top'>$mostrarfechapago</td>
                            <td align='center' class='establa' valign='top'>$$mostrarestepago</td>
                            <td class='establa' valign='top'>$showobservaciones</td>";

                            echo "<td class='establa_verabonos_cargosno' valign='top' align='center'>";



                            if ($depositada == "s") {

                                $estebanco = unresmas(mysqli_query($conx, "select concat(banco,'-',numero) from cuentasdebanco where id='$cuentadebanco'"), 0);



                                if ($tipopago == "Tarjeta") {

                                    $estemonto = $montotarjeta + $comisiontarjeta + $ivatarjeta;
                                } else { // del if($tipopago

                                    $estemonto = $montopago;
                                } // del if($tipopago



                                if ($tipopago == "Contado") {

                                    $estemetodo = "Efectivo";
                                } else {

                                    $estemetodo = $tipopago;
                                }



                                echo "<b>Monto depositado: </b> $$estemonto<br />";

                                echo "<b>Banco: </b> $estebanco<br />";

                                echo "<b>Método: </b> $estemetodo<br />";

                                echo "<b>Cód. banc: </b> $codigo";



                                if ($tipopago == "Cheque") {

                                    echo "<br /><b>Cheque No. </b> $chequenumero";
                                }
                            } // del if($depositada

                            echo "</td>";

                            echo "<td align='center' class='establa_verabonos_cargosno' valign='top'>$usuariopago</td><td align='center' valign='top'>";

                            if ($esteusuario == "admin" || $esteusuario == "drarias" || $esteusuario == "amiranda" || $esteusuario == "gerencia" || $esteusuario == "aarias") {

                                echo <<<ESTEBOTON
        
                                                    <a href='javascript:void(0);' onclick=borrar_abono_cargos('$contador','$idpago')><img src='./assets/images/trash.png'/></a>
        
                                                ESTEBOTON;
                            }

                            echo "</td></tr>";

                            $contador++;

                            $suma = $suma + $montopago;
                        } // del while

                        $suma = number_format($suma, 2, '.', '');



                        echo "<tr><td colspan='2' align='right'><b>TOTAL ABONADO</b></td><td align='center'>$$suma</td><td colspan='3'></td></tr>";

                        echo "</table>";
                    } else {

                        echo "<div align='center'><br/>No hay abonos registrados en esta Cuenta<br/></div>";
                    }
                    ?>
                </div>
        <?php
            }
        }
        ?>
    </div>
</body>

</html>