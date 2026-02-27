<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/recetas/recetas_rapidas.js"></script>

<div style="background-color: white; width: 715px; height: 640px;">

    <style type="text/css">

        body

        {

            font-family:Arial, Helvetica, sans-serif;

            font-size:12px;

            color: #000000;

        }

    </style>

    <img src="./assets/images/receta.JPG" border="0" /><br />

    <?php

        if(array_key_exists('id',$_GET) && $_GET['id']!=""){

            $id = $_GET['id'];

            $id = (int)($id);



            $info = mysqli_query($conx,"select * from recetas where id='$id'");

            $resinfo = mysqli_num_rows($info);



            if($resinfo == 0){

                echo "No existe esta receta";

            }else{

                while($datos = mysqli_fetch_array($info)){

                    $pid = $datos['pid'];

                    $usuarioqueagrego = $datos['usuario'];



                    $infousuario = mysqli_query($conx,"select nombre,apellido from usuarios where login='$usuarioqueagrego'");



                    while($datauser = mysqli_fetch_array($infousuario)){

                        $usuarionombre = $datauser['nombre'];

                        $usuarioapellido = $datauser['apellido'];

                        $usuariofull = "$usuarionombre $usuarioapellido";

                    }



                    $usuariofull = str_replace("Dr. ","",$usuariofull);



                    $infopaciente = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");



                    while($patient = mysqli_fetch_array($infopaciente)){

                        $nombre1 = $patient['nombre1'];

                        $nombre2 = $patient['nombre2'];

                        $apellido1 = $patient['apellido1'];

                        $apellido2 = $patient['apellido2'];

                    }



                    echo "<table>";

                        echo "<tr>";

                            echo "<td width='500'>";

                                echo "<b>Nombre:</b> ".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2;

                            echo "</td>";

                            echo "<td>";

                                echo "<b>Fecha: ".fechanice($datos['fecha']);

                            echo "</td>";

                        echo "</tr>";

                    echo "</table>";



                    echo "<br />";



                    echo "<table width='650'>";

                        echo "<tr>";

                            echo "<td>";

                                echo nl2br($datos['detalle']);

                            echo "</td>";

                        echo "</tr>";

                    echo "</table>";

                    echo "<br /><br /><br />";



                    echo "<table width='650'>";

                        echo "<tr>";

                            echo "<td width='350'></td>";

                            echo "<td width='300' align='center'>";

                                echo "____________________________<br />";

                                echo "<b>Dr. $usuariofull</b>";

                            echo "</td>";

                        echo "</tr>";

                    echo "</table>";

                    echo "<br />";



                    $IMPRESION = <<<IMPRESION

                    <div align="center">

                        <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprimir_receta_pte()">

                    </div>

                    IMPRESION;

                    echo $IMPRESION;

                }

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>