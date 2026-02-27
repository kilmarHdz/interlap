<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/cargosno/pagar_abono.js"></script>

<div style="background-color: white; width: 850px; height: 450px;">

    <?php

        $id = (int)$_GET['id'];



        if($resgetinfo < 1){

            echo "No existe esta Cuenta<br /><br />";

        }else{

            echo "<div align='center'><span class='textoazul'><b>REGISTRAR ABONO A CUENTA</b></span><br /><b>$nombrepaciente</b></div>";



            echo "<div class='recuadrogris_desc_cargosno'>";

                echo <<<estoaqui

                    <div align="center"><span style='color:#990000;'><b>Cuenta del </b></span> <span style='color:#000000;'>$fechayabuena</span></div>

                estoaqui;

            echo "</div><br />";



            $hoy = date("Y-m-d");



            echo "<form name='add_abono_cuenta_cargosno' id='add_abono_cuenta_cargosno' action='index.php?acc=insert_abono_cuenta_cargosno' method='POST'>";

                echo "<b>Monto de este Abono: </b> US$ <input type='text' name='pago' id='pago' size='7' maxlength='7'> - ";

                echo "<b>Fecha: </b> <input type='text' name='fechapago' id='fechapago' size='9' onclick='scwShow(this,event);' value='$hoy' readonly><br /><br />";

                echo "<b>Observaciones:</b><br /> <textarea name='observaciones' id='observaciones' rows='2' cols='70'></textarea>";

                echo "<input type='hidden' name='facturaid' id='facturaid' value='$id'><br /><br />";



                echo <<<ESTOO

                    <b>Método de Pago: </b> 

                    <select name="metodo" id="metodo" onchange="dometodo();">

                        <option value="Efectivo">Efectivo</option>

                        <option value="Tarjeta">Tarjeta</option>

                        <option value="Cheque">Cheque</option>

                    </select> <b>Código bancario: </b> <input type='text' name='codigo' id='codigo' size='45'><br /><br /> 

                ESTOO;



                echo "<div id='efectivodiv'>";

                    echo "Seleccione Cuenta a depositar: <select name='cuenta' id='cuenta'>";

                        while($datos = $resultado3->fetch_array()){

                            $id = $datos['id'];

                            $banco = $datos['banco'];

                            $numero = $datos['numero'];



                            echo "<option value='$id'>$banco - $numero</option>";

                        } // del while

                    echo "</select><br /><br />";



                    echo "<input type='submit' value='Registrar Abono en Efectivo' name='botonpagar' id='botonpagar' class='new_btn_principal'>";

                echo "</div>";



                //----------- TARJETA DE CREDITO -------------------------

                echo <<<DIV1

                    <div id="tarjetadiv" style="display: none;">

                DIV1;

                    echo "Seleccione POS <select name='pos' id='pos'>";



                    while($datos = $resultado4->fetch_array()){

                        $idpos = $datos['id'];

                        $nombrepos = $datos['pos'];

                        $cuentapos = $datos['cuenta'];



                        $numerocuenta = unresmas(mysqli_query($conx,"SELECT numero FROM cuentasdebanco WHERE id='$cuentapos'"),0);



                        echo "<option value='$idpos'>$nombrepos - $numerocuenta</option>";

                    } // del while



                    echo "</select><br /><br />";



                    echo "<input type='submit' name='botonpagar' id='botonpagar' value='Registrar Abono con Tarjeta' class='new_btn_principal'>";



                echo "</div>"; // del div tarjetadiv



                //----------- TARJETA DE CREDITO -------------------------

                echo <<<DIV3

                    <div id="chequediv" style="display: none;">

                DIV3;

                    echo "Cheque No. <input type='text' name='chequenumero' id='chequenumero' size='20'> ";

                    echo "Seleccione Cuenta a depositar: <select name='cuenta' id='cuenta'>";

                        while($datos = $resultado5->fetch_array()){

                            $id = $datos['id'];

                            $banco = $datos['banco'];

                            $numero = $datos['numero'];



                            echo "<option value='$id'>$banco - $numero</option>";

                        } // del while

                    echo "</select><br /><br />";



                    echo "<input type='submit' name='botonpagar' id='botonpagar' value='Registrar Abono con Cheque' class='new_btn_principal'>";

                echo "</div>"; // del div chequediv

            echo "</form><br />";



            echo "<div id='pagodiv' style='color:#ffffff;'></div>";

        }

    ?>

</div>

<script type="text/javascript" src="./assets/js/cargosno/validar_addAbonoCuenta.js"></script>