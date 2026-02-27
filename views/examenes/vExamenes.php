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

<script type="text/javascript" src="./assets/js/examenes/examenes.js"></script>



<link rel="stylesheet" href="./assets/css/general.css">

<link rel="stylesheet" href="./assets/css/examenes/examennew.css">

<div class="rightdiv2">

    <div class="contenedor">

        <div class="contenidoarriba">

            <?php

            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {

                if ($respexistencia == 0) {

                    echo "Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a><br /><br />";
                } else {

                    while ($info = $resultado1->fetch_array()) {

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];
                    }

                    if ($resver == 0) {

                        echo "<div class='form-title' align='center'><b>No hay Ordenes de Laboratorio para " . $nombre1 . " " . $nombre2 . " " . $apellido1 . " " . $apellido2 . "</b></div><br/>";

                        echo "<div class='action-buttons' align='center'>";

                        echo "<a href='index.php?acc=exp&pid=" . $pid . "' class='btn-primary'>VER EXPEDIENTE</a>";

                        echo "<a class='btn-secondary' href='index.php?acc=vFormAddExamenes&pid=$pid' onclick='return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 1110, objectHeight: 2350 } )' style='text-decoration:none;font-size:16px;'/>AGREGAR ORDEN DE LABORATORIO</a>";

                        echo "</div><br />";
                    } else {

                        echo "<div class='form-title' align='center' class='tituloverde'>Ordenes de Laboratorio de <b>" . $nombre1 . " " . $nombre2 . " " . $apellido1 . " " . $apellido2 . "</b></div><br/>";

                        echo "<div class='action-buttons' align='center'>";

                        echo "<a href='index.php?acc=exp&pid=" . $pid . "' class='btn-primary'>VER EXPEDIENTE</a>";

                        echo "<a class='btn-secondary' href='index.php?acc=vFormAddExamenes&pid=$pid' onclick='return hs.htmlExpand(this, { objectType: \"iframe\", minWidth: 1110, objectHeight: 2350 })' style='text-decoration:none;font-size:16px;'>AGREGAR ORDEN DE LABORATORIO</a>";

                        echo "</div><br /><br />";

                        $contador = $resver;

                        while ($datos = $resultado2->fetch_array()) {

                            $fecha = $datos['fecha'];

                            $ordenid = $datos['ordenid'];

                            $esteuser = $datos['usuario'];

                            $resultado3 = $obj->ObtenerUsuarioLogin($conx, $esteuser);

                            $resnombreusuario = $obj->ObtenerCantUsuarioLogin($conx, $esteuser);

                            if ($resnombreusuario > 0) {

                                while ($esteusuario = $resultado3->fetch_array()) {

                                    $nombre = $esteusuario['nombre'];

                                    $apellido = $esteusuario['apellido'];

                                    $mostrarusuario = $nombre . " " . $apellido;
                                }
                            } else {

                                $mostrarusuario = "";
                            }

                            $resultado4 = $obj->ObtenerExamenesOrdenID($conx, $ordenid);

                            $cantdatosexamen = $obj->ObtenerCantExamenesOrdenID($conx, $ordenid);



                            $ControlAccesoRespuestas = false;

                            while ($data = $resultado4->fetch_array()) {
                                
                                $grupoid = htmlspecialchars(addslashes($data['grupoid']));

                                $examen = htmlspecialchars(addslashes($data['examen']));

                                $ObtenerRespuestas = $obj->ValidarResultadosExamenes($conx, $ordenid, $grupoid, $examen);

                                if ($ObtenerRespuestas !== NULL) {

                                    $ControlAccesoRespuestas = true;

                                    break; // No necesitamos seguir buscando si ya encontramos una respuesta

                                }
                            }

                            $resultado4->data_seek(0);


                            echo "<div class='primero'>";

                            echo "<b>" . $contador . " - " . fechaok($fecha) . "</b><br />";

                            echo "<b class='cursiva-gris'>Dr. $mostrarusuario</b>";

                            echo "<img src='./assets/img/searchbar.png' id='buttshow1' onclick=\"cambio_labs('estadiv" . $contador . "')\" class='' style='cursor: pointer; width: 20px; height: 20px;'>";

                            echo "</td>";

                            echo "<td valign='top'>";
                               
                            //Validación por roles de quienes acceden a la vista previa a la vista del registro de repuestas
                            if ($rol == 1 || $rol == 4 || $rol == 11 || $rol == 2 || $rol == 9) {

                                echo "<a href='index.php?acc=vAddExamenes&ordenid=" . $ordenid . "'><img src='./assets/images/foto+.png'/>

                            ";

                                if ($rol !== 11 && $rol !== 4 && $rol !== 2 && $rol !== 9) {

                                    echo "</a> <a href='#' onclick=borrar_orden_lab('" . $contador . "','" . $ordenid . "')><img src='./assets/images/recetas_borrar.png'/></a> ";
                                }

                                echo <<<PRINT

                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirOrden&ordenid=$ordenid', 'impordlab',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/print.png' border='0'/></a>

                            PRINT;

                                if ($ControlAccesoRespuestas) {

                                    echo <<<PRINT

                            <a href="views/examenes/vVerResultadosExamenes.php?ordenid=$ordenid&pid=$pid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 800 } )" class='btn-primary small-button'/>Ver Resultados</a>

                            PRINT;
                                }
                            } else if ($rol == 5 || $rol == 6) {

                                if (!$ControlAccesoRespuestas) {

                                    echo "</a> <a href='#' onclick=borrar_orden_lab('" . $contador . "','" . $ordenid . "')><img src='./assets/images/recetas_borrar.png'/></a> ";
                                }

                                echo <<<OPT

                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirOrden&ordenid=$ordenid', 'impordlab',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/print.png' border='0'/></a>

                            

                            OPT;

                                if ($ControlAccesoRespuestas) {

                                    echo <<<OPT

                                <a href="views/examenes/vVerResultadosExamenes.php?ordenid=$ordenid&pid=$pid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 800 } )" class='btn-primary small-button'/>Ver Resultados</a>

                                OPT;
                                }
                            } else {

                                echo <<<PRINT

                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirOrden&ordenid=$ordenid', 'impordlab',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/print.png' border='0'/></a>

                            PRINT;
                            }

                            echo "</div>";

                            echo "<div id='estadiv" . $contador . "'class='oculto' style='display:none;'>";

                            echo "<div  class='contenedorinfo'>";

                            echo "<b>Exámenes a realizar:</b>";

                            echo "<br /><br />";
                            if ($cantdatosexamen == 0) {

                                echo "Esta Orden no posee ningún Examen.";

                                echo "<br /><br />";
                            }
                            while ($data = $resultado4->fetch_array()) {

                                $grupoid = htmlspecialchars(addslashes($data['grupoid'])); // Escapa caracteres especiales

                                $examen = htmlspecialchars(addslashes($data['examen'])); // Escapa caracteres especiales

                                $ObtenerRespuestas = $obj->ValidarResultadosExamenes($conx, $ordenid, $grupoid, $examen);

                                if ($ObtenerRespuestas === NULL) {

                                    if ($rol === 5 || $rol === 6) {

                                        echo "<span style='display: inline-block; width: 200px;'>-" . htmlspecialchars($data['examen']) . "</span>" .

                                            "<a onclick=\"borrar_examen_individual('$examen','$ordenid')\">

                                        <img  src='./assets/images/recetas_borrar.png' style='width: 20px; height: 20px; vertical-align: middle;'/>

                                    </a> <br/>";
                                    } else {

                                        echo "- " . htmlspecialchars($data['examen']) . "<br/>";
                                    }
                                } else {

                                    echo "- " . htmlspecialchars($data['examen']) . "<br/>";

                                    $ControlAccesoRespuestas = true;
                                }
                            }

                            if ($rol === 5  || $rol === 6) {

                                if ($ControlAccesoRespuestas === false) {

                                    echo "<a href='index.php?acc=vFormAddExamenes&ordenid=" . $ordenid . "&pid=" . $pid . "'  

                                        onclick='return hs.htmlExpand(this, { objectType: \"iframe\", minWidth: 1110, objectHeight: 2350 } )' 

                                        style='text-decoration:none;color:#990000;font-size:16px;'>

                                        <img src='./assets/images/foto+.png' style='width: 25px; height: 25px;'/>

                                    </a><br/>";
                                }
                            }

                            echo "</div>";

                            echo "<br/>";

                            echo "</div>";

                            echo "<br /><br />";

                            $contador = $contador - 1;
                        }
                    }
                }
            } else {

                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }

            ?>

        </div>

    </div>

</div>