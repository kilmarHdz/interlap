<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    echo "<table class='esta_tabla_paquetes'>";

        echo "<tr>";

            echo "<th class='este_th_paquetes' colspan='6'>";

                echo  "<label>Medicamentos Incluidos</label>";

            echo "</th>";

        echo "</tr>";

        echo "<tr>";

            echo "<td class='este_td2_paquetes' width='50px'>Cant</td>";

            echo "<td class='este_td2_paquetes'width='70px'>Código</td>";

            echo "<td class='este_td2_paquetes' width='380px'>Nombre</td>";

        echo "</tr>";

            $total = 0;

            $prueba = mysqli_query($conx,"select * from med_ins_preestablecidos where id_cirugia='0' and tipo in ('medicamento')");



            while ($datos_table = mysqli_fetch_array($prueba)) { 

                echo "<form name='formdel' style='margin:0;'>";

                    echo "<tr>";

                        $id_insumo = $datos_table['id'];

                    

                        echo "<td class='este_td_paquetes'>".$datos_table['cantidad']."</td>";

                        echo "<td class='este_td_paquetes'>".$datos_table['codigo']."</td>";

                        echo "<td class='este_td_paquetes'>".$datos_table['nombre']."</td>";



                        echo "<td class='este_td_paquetes'><input type='button' name='delbutton' id='delbutton' value='Borrar' onclick=borrar_medicamento_paquete_pre('".$id_insumo."');></td>";

                    

                    echo "</tr>";

            }

            

                echo "</form>";

            

    echo "</table>";

?>