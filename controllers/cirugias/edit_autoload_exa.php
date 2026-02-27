<?php
    // session_start();
    // if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    //     // header("Location: index.php?acc=vlogin");
    //     echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    //     exit;
    // }
?>
<style>
    .crud {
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

    .crud th {
        background-color: #0176b5;
        color: white;
        padding: 12px 8px;
        text-align: center;
        border: 1px solid #e0e0e0;
        font-weight: bold;
    }

    .crud td {
        padding: 10px 8px;
        text-align: center;
        border: 1px solid #e0e0e0;
        background-color: white;
    }
    .btn-delete {
        background-color: #ff3b30;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }
</style>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    $id_upd = trim($_POST['id_detalles_cirugia']);



    echo "<table class='crud'>";

    echo "<tr>";

        echo "<th class='este_th_detalles_cir' colspan='6'>";

            echo  "<label>Exámenes Incluidos</label>";

        echo "</th>";

    echo "</tr>";

    echo "<tr>";

        echo "<td class='este_td2_detalles_cir' style='width: 50px;'>Cant</td>";

        echo "<td class='este_td2_detalles_cir' style='width: 60px;'>Código</td>";

        echo "<td class='este_td2_detalles_cir' style='width: 400px;'>Nombre</td>";

    echo "</tr>";

            $total = 0;

            $prueba = mysqli_query($conx,"select * from necesidades_cirugia where id_det_cirugia='$id_upd' and tipo in ('examen')");



            while ($datos_table = mysqli_fetch_array($prueba)) { 

                echo "<form name='formdel' style='margin:0;'>";

                echo "<tr>";

                    $id_insumo = $datos_table['id'];

                

                    echo "<td class='este_td_detalles_cir'>".$datos_table['cantidad']."</td>";

                    echo "<td class='este_td_detalles_cir'>".$datos_table['codigo']."</td>";

                    echo "<td class='este_td_detalles_cir'>".$datos_table['nombre']."</td>";

                    echo "<td class='este_td_detalles_cir'><input type='button' name='delbutton' id='delbutton' class='btn-delete' value='Borrar' onclick=borrar_examenes('".$id_insumo."');></td>";

                echo "</tr>";

            }

                echo "</form>";

    echo "</table>";

?>