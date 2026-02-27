<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div style="background-color: white; width: 715px; height: 630px;">
    <style type="text/css">
        body
        {
            font-family:Arial, Helvetica, sans-serif;
            font-size:12px;
            color: #000000;
        }
    </style>
    <script>
        function imprime(){
            //desaparece el boton
            document.getElementById("btnImprimir").style.display='none'
            //se imprime la pagina
            window.print()
            //reaparece el boton
            document.getElementById("btnImprimir").style.display='inline'
        }
    </script>
    <?php
        if(array_key_exists('ordenid',$_GET) && $_GET['ordenid']!=""){
            if($resinfo == 0){
                echo "No existe esta Orden de Rayos X";
            }else{
                while($datos = $resultado1->fetch_array()){
                    $pid = $datos['pid'];
                    $hoy = date("Y-m-d");
                    $esteuser = $datos['usuario'];
                    $resultado2 = $obj->ObtenerNombreUser($conx, $esteuser);
                    $resnombreusuario = $obj->ObtenerCantNombreUser($conx, $esteuser);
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
                    echo "<img src='../../sistema/assets/images/receta.JPG' border='0'/>";
                    //-----Mostrar Orden de Gabinete------
                    echo "<table>";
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
                    echo "<table>";
                        echo "<tr>";
                            echo "<td width='500'>";
                                echo "Orden de Estudios agregada al expediente el ".fechanice($datos['fecha'])."<br /><br />";
                                echo "Datos Clínicos del paciente:<br />";
                                echo $datos['datosclinicos'];
                                echo "<br /><br />";
                                echo "Exámenes a realizar:<br /><br />";
                                $resultado4 = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);
                                $contadorexamenes = 1;
                                while($estosexam = $resultado4->fetch_array()){
                                    echo "<b>".$contadorexamenes."- ".$estosexam['examen']."</b><br />";
                                    echo "<u>Nota:</u> ".$estosexam['texto']."<br /><br />";
                                    $contadorexamenes++;
                                }
                            echo "</td>";
                        echo "</tr>";
                    echo "</table>";
                    echo "<br />";
                    echo "<br />";
                    echo "<br />";
                    echo "<br />";
                    echo "<div align='center'>";
                        echo "_____________________________";
                        echo "<br>";
                        echo $mostrarusuario;
                    echo "</div>";
                    echo "<br />";
                    $IMPRESION = <<<IMPRESION
                    <div align="center">
                        <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprime()">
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