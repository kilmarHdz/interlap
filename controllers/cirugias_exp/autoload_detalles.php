<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");
    echo "<table class='esta_tabla_detalles_cir'>";

    echo "<tr>";

        echo "<th class='este_th_detalles_cir' colspan='6'>";

            echo  "<label>Antibióticos, Medicamentos o insumos especiales seleccionados</label>";

        echo "</th>";

    echo "</tr>";

    echo "<tr>";

        echo "<td class='este_td2_detalles_cir'>Cant</td>";

        echo "<td class='este_td2_detalles_cir'>Código</td>";

        echo "<td class='este_td2_detalles_cir'>Nombre</td>";



        //if($rol == 1 || $rol == 2 || $rol == 10){

            echo "<td class='este_td2_detalles_cir'>Precio</td>";

            echo "<td class='este_td2_detalles_cir'>Subtotal</td>";

        //}

        echo "<td class='este_td2_detalles_cir'></td>";

    echo "</tr>";



            $total = 0;

            $prueba = mysqli_query($conx,"select * from necesidades_cirugia where id_det_cirugia='0' and tipo in ('insumo','medicamento','alimento')");



            while ($datos_table = mysqli_fetch_array($prueba)) { 

                echo "<form name='formdel' style='margin:0;'>";

                echo "<tr>";



                $precio = $datos_table['precio'];

                $cantidad = $datos_table['cantidad'];

                $id_insumo = $datos_table['id'];

                $subtotal = (double)$precio * (double)$cantidad;



                

                echo "<td class='este_td_detalles_cir'>".$datos_table['cantidad']."</td>";

                echo "<td class='este_td_detalles_cir'>".$datos_table['codigo']."</td>";

                echo "<td class='este_td_detalles_cir'>".$datos_table['nombre']."</td>";



                //if($rol == 1 || $rol == 2 || $rol == 10){

                    echo "<td class='este_td_detalles_cir'>$ ".$datos_table['precio']."</td>";

                    echo "<td class='este_td_detalles_cir'>$ ".$subtotal."</td>";

                //}

                $total += $subtotal;



                echo "<td class='este_td'><input type='button' name='delbutton' id='delbutton' value='Borrar' onclick=borrar_insumo_detalle_exp('".$id_insumo."');></td>";

                

                echo "</tr>";

            }

            echo "<tr>";

                echo "<th class='este_th_detalles_cir' colspan='6'>";

                    echo  "<label>Hemoderivados y Exámenes seleccionados</label>";

                echo "</th>";

            echo "</tr>";

            echo "<tr>";

                echo "<td class='este_td2_detalles_cir'>Cant</td>";

                echo "<td class='este_td2_detalles_cir'>Código</td>";

                echo "<td class='este_td2_detalles_cir'>Nombre</td>";



                

                //if($rol == 1 || $rol == 2 || $rol == 10){

                    echo "<td class='este_td2_detalles_cir'>Precio</td>";

                    echo "<td class='este_td2_detalles_cir'>Subtotal</td>";

                //}

                echo "<td class='este_td2_detalles_cir'></td>";

            echo "</tr>";



            $total1 = 0;

            $prueba1 = mysqli_query($conx,"select * from necesidades_cirugia where id_det_cirugia='0' and tipo in ('examen','equipo','servicio')");



            while ($datos_table1 = mysqli_fetch_array($prueba1)) { 

                echo "<tr>";



                $precio1 = $datos_table1['precio'];

                $cantidad1 = $datos_table1['cantidad'];

                $id_insumo1 = $datos_table1['id'];

                $subtotal1 = $precio1 * $cantidad1;



                

                echo "<td class='este_td_detalles_cir'>".$datos_table1['cantidad']."</td>";

                echo "<td class='este_td_detalles_cir'>".$datos_table1['codigo']."</td>";

                echo "<td class='este_td_detalles_cir'>".$datos_table1['nombre']."</td>";

                //if($rol == 1 || $rol == 2 || $rol == 10){

                    echo "<td class='este_td_detalles_cir'>$ ".$datos_table1['precio']."</td>";

                    echo "<td class='este_td_detalles_cir'>$ ".$subtotal1."</td>";

                //}

                $total1 += $subtotal1;



                echo "<td class='este_td_detalles_cir'><input type='button' name='delbutton' id='delbutton' value='Borrar' onclick=borrar_insumo_detalle_exp('".$id_insumo1."');></td>";

                

                echo "</form>";

                echo "</tr>";

            }



            $total_final = $total + $total1;



            echo "<tr>";

                echo "<td class='este_td2_detalles_cir'></td>";

                echo "<td class='este_td2_detalles_cir'></td>";

                //if($rol == 1 || $rol == 2 || $rol == 10){

                    echo "<td class='este_td2_detalles_cir'></td>";

                

                    echo "<td class='este_td2_detalles_cir'>Total:</td>";

                    echo "<td class='este_td2_detalles_cir'>$ $total_final</td>";

                //}

            echo "</tr>";

            

    echo "</table>";

?>