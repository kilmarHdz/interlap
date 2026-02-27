<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>

<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

<script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>

<script type="text/javascript" src="./assets/js/gabinete/borrar_foto_estudio.js"></script>

<div class="right_content">

    <?php

        if(array_key_exists('pid',$_GET) && $_GET['pid']!=""){

            if ($respexistencia == "0"){

                echo "<br /><div align='center'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div><br />";

            }else{

                while($tema = $resultado1->fetch_array()){

                    $nombre1 = $tema['nombre1'];

                    $nombre2 = $tema['nombre2'];

                    $apellido1 = $tema['apellido1'];

                    $apellido2 = $tema['apellido2'];



                    echo "<div align='center' class='tituloverde'>Imágenes de Estudios de <b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div><br /><br />";

                }



                $columns = 4; 

                echo "<div align='left'>";

                    echo "<table border='0'>\n";  

                        if($existencia == 0){

                            echo "<div align='center'>No existen imágenes alamacendas para este Estudio de Gabinete.</div><br />";

                        }else{

                            for ($i = 0; $row = $resultado2->fetch_array(); $i++) { 

                                if (($i % $columns) == 0) { 

                                    echo " <tr>\n"; 

                                } 

    

                                $estaestafoto = $row['nombre'];

                                $estaestafotopath = "./controllers/gabinete/gabinete/$estaestafoto";

    

                                echo "<td>";

                                    echo "<a href='./controllers/gabinete/gabinete/$estaestafoto' class='highslide' onclick='return hs.expand(this)'><img src='./controllers/gabinete/resize.php?filename=$estaestafotopath' border='0' /></a>"; 

                                    echo "<br>";

                                    if($rol == 1 || $rol == 4 || $user == "griselb"){

                                        echo "<b><a href='#' onclick=borrar_foto_est('".$row['id']."')><img src='./assets/images/eliminar.png' border='0' /></a></b>";

                                    }

                                echo "</td>\n"; 

                                if (($i % $columns) == ($columns - 1)) { 

                                    echo " </tr>\n"; 

                                } 

                            }

                        }

                    echo "</table>";

                echo "</div>";

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>