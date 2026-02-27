<style>
    .tests {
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
        margin-top: 10px !important;
    }

    .tests th {
        background-color: #0176b5 !important;
        color: white !important;
        padding: 12px 8px !important;
        text-align: left !important;
        border: 1px solid #e0e0e0 !important;
        font-weight: bold !important;
    }

    .tests td {
        padding: 10px 8px !important;
        text-align: left !important;
        border: 1px solid #e0e0e0 !important;
        background-color: white !important;
    }

    .btn-devolver {
        background-color: #2ecc71;
        padding: 5px;
        border-radius: 5px;
        border: none;
        color: white;
    }

    @media(max-width:500px) {
        .scroll {
            width: 100%;
            overflow-x: auto;
        }
    }
</style>
<?php
    require_once(__DIR__ . "/../../models/conexion-latin1.php");

    if (array_key_exists('prodnombre', $_POST)) {
        $prodnombre = trim($_POST['prodnombre']);
        $combo = trim($_POST['combo']);
        $user = trim($_POST['user']);

        function unresultado($estaconexion, $que, $query){
            $estaquery = "select $que $query";
            $estaconsulta = mysqli_query($estaconexion, $estaquery);

            while ($esteresultado = mysqli_fetch_array($estaconsulta)) {
                $resultado = $esteresultado["$que"];
            }
            return $resultado;
        }

        if ($prodnombre == "") {
            echo "<div><label style='color: #990000;'><b>Ingrese el item.</b></label></div>";
            exit();
        } else {
            $realizarbusqueda = "(SELECT distinct codigo,itemid,tipo,precio,nombre,tipo,id_area FROM cargosno2 WHERE (nombre LIKE '%$prodnombre%' or codigo LIKE '%$prodnombre%') and cuenta='$combo')";
            $realizarbusqueda2 = mysqli_query($conx, $realizarbusqueda);
            $countresultados = mysqli_num_rows($realizarbusqueda2);

            if ($countresultados == 0) {
                echo "<div><label style='color: #990000;'><b>Este item no existe en esta cuenta.</b></label></div>";
            } else {
                echo "<div class='scroll'>";
                    echo "<table class='tests'>";
                        echo "<tr>";
                            echo "<th width='60'>Cant</th>";
                            echo "<th width='80'>Código</th>";
                            echo "<th width='250'>Nombre</th>";
                            echo "<th width='60'>Costo</th>";
                            echo "<th width='100'>Tipo</th>";
                            echo "<th width='60'>Acción</th>";
                        echo "</tr>";

                        function is_odd($number){
                            return $number & 1;
                        }

                        $counter = 1;

                        while ($re = mysqli_fetch_array($realizarbusqueda2)) {
                            $prodid = $re['itemid'];
                            $codigo = $re['codigo'];
                            $nombre = $re['nombre'];
                            $estetipo = $re['tipo'];
                            $estecosto = $re['precio'];
                            $prodidarea = $re['id_area'];

                            $checkoriginal = unresultado(
                                $conx,
                                "sum(cantidad)",
                                "from cargosno2 where cuenta='$combo' and itemid='$prodid' and tipo='$estetipo' and precio ='$estecosto'"
                            );

                            $verifydevueltos = unresultado(
                                $conx,
                                "sum(cantidad)",
                                "from devolucionesno where cuenta='$combo' and itemid='$prodid' and tipo='$estetipo' and precio ='$estecosto'"
                            );

                            $checkyadevueltos = ($verifydevueltos == "") ? 0 : $verifydevueltos;

                            echo "<form name='formm$counter' style='margin:0;'>";
                                echo "<tr class='" . (is_odd($counter) ? 'tab' : 'tab1') . "'>";
                                    echo "<td width='35'>";
                                        echo "<input type='text' id='cantprod$counter' size='5'>";
                                    echo "</td>";
                                    echo "<td width='80'>";
                                        echo "<span style='color:#990000;'>$codigo</span>";
                                    echo "</td>";
                                    echo "<td align='center' width='250'>";
                                        echo $nombre;
                                    echo "</td>";
                                    echo "<td width='65'>";
                                        echo $estecosto;
                                    echo "</td>";
                                    echo "<td align='center' width='100'>";
                                        echo $estetipo;
                                    echo "</td>";
                                    echo "<td align='center' width='60'>";
                                        echo "<input type='hidden' name='counter' id='counter' value='$counter'>";
                                        echo "<input type='hidden' name='prodid$counter' id='prodid$counter' value='$prodid'>";
                                        echo "<input type='hidden' name='prodcod$counter' id='prodcod$counter' value='$codigo'>";
                                        echo "<input type='hidden' name='comboprod$counter' id='comboprod$counter' value='$combo'>";
                                        echo "<input type='hidden' name='tipoprod$counter' id='tipoprod$counter' value='$estetipo'>";
                                        echo "<input type='hidden' name='costoprod$counter' id='costoprod$counter' value='$estecosto'>";
                                        echo "<input type='hidden' name='user$counter' id='user$counter' value='$user'>";
                                        echo "<input type='hidden' name='prodidarea$counter' id='prodidarea$counter' value='$prodidarea'>";

                                        echo "<input type='button' name='addthisprodbutton$counter' id='addthisprodbutton$counter' 
                                            value='Devolver' onclick='add_devolucion(\"$counter\",$checkoriginal,$checkyadevueltos);' 
                                            class='btn-devolver'>";
                                        echo "<div id='thisproddiv$counter'></div>";
                                    echo "</td>";
                                echo "</tr>";
                            echo "</form>";

                            $counter++;
                        }
                    echo "</table>";
                echo "</div>";
            }
        }
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>