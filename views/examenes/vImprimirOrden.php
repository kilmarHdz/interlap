<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="assets/js/examenes/examenes.js"></script>

<div style="background-color: white; width: 715px; height: 630px;">

    <?php

        if(array_key_exists('ordenid',$_GET) && $_GET['ordenid']!=""){

            if($resinfo == 0){

                echo "No existe esta Orden de Laboratorio";

            }else{

                while($datos = $resultado1->fetch_array()){

                    $pid = $datos['pid'];

                    $hoy = date("Y-m-d");



                    $esteuser = $datos['usuario'];



                    $resultado2 = $obj->ObtenerUsuarioLogin($conx, $esteuser);

                    $resnombreusuario = $obj->ObtenerCantUsuarioLogin($conx, $esteuser);



                    if($resnombreusuario > 0){

                        while($esteusuario = $resultado2->fetch_array()){

                            $nombre = $esteusuario['nombre'];

                            $apellido = $esteusuario['apellido'];

                            $mostrarusuario = $nombre." ".$apellido;

                        }

                    }else{

                        $mostrarusuario = "";

                    }



                    $resultado3 = $obj->ObtenerPacienteID($conx, $pid);



                    while($patient = $resultado3->fetch_array()){

                        $nombre1 = $patient['nombre1'];

                        $nombre2 = $patient['nombre2'];

                        $apellido1 = $patient['apellido1'];

                        $apellido2 = $patient['apellido2'];

                    }



                    echo "<img src='./assets/images/receta.jpg' border='0'/>";



                    //-----Mostrar Orden de Laboratorio------

                    echo "<div style='margin-top: 20px; margin-left: 30px;'>";

                        echo "<table border='0' cellpadding='0' cellspacing='0'>";

                            echo "<tr>";

                                echo "<td width='500'>";

                                    echo "<b>Nombre:</b> ".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2;

                                echo "</td>";

                                echo "<td>";

                                    echo "<b>Fecha: ".fechanice($hoy);

                                echo "</td>";

                            echo "</tr>";

                        echo "</table>";

                        echo "<br />";



                        echo "Orden de Laboratorio agregada a expediente el ".fechanice($datos['fecha'])."<br /><br />";



                        echo "Exámenes a realizar:<br /><br />";



                        $resultado4 = $obj->ObtenerExamenesOrdenID($conx, $ordenid);



                        $columns = 3; 

                        echo "<div align='left'>";

                            echo "<table border='0' cellpadding='0' cellspacing='0'>\n";  

                                for ($i = 0; $row = mysqli_fetch_assoc($resultado4); $i++) { 

                                    if (($i % $columns) == 0) { 

                                        echo " <tr>\n"; 

                                    } 

                                            echo "<td width='225' valign='top'>- ".$row['examen']; 

                                            echo "</td>\n"; 

                                    if (($i % $columns) == ($columns - 1)) { 

                                        echo " </tr>\n"; 

                                    } 

                                }

                            echo "</table>";

                        echo "</div>";



                        echo "<br /><br /><br /><br />";



                        echo "<div align='center'>";

                            echo "_____________________________";

                            echo "<br>";

                            echo $mostrarusuario;

                        echo "</div>";



                        echo "<br />";

                        $IMPRESION = <<<IMPRESION

                            <div align="center">

                                <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprimir_pdf()">

                            </div>

                        IMPRESION;

                        echo $IMPRESION;

                    echo "</div>";

                }

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>
