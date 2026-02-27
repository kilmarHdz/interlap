<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Recetas</title>
    <script type="text/javascript" src="./assets/js/recetas/borrar_receta.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/recetas/recetasnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = $_GET['pid'];
                $pid = (int)($pid);
                if ($respexistencia == 0) {
                    echo "<div class='form-title'><span>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></span></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
                    if ($resver == 0) {
            ?>
                        <div class="contenidoarriba">
                            <div class="form-title" align='center'>
                                <span>No hay recetas para <?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></span>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                                <a href='index.php?acc=vFormAddRecetaPte&pid=<?php echo $pid ?>' class="btn-secondary">AGREGAR RECETA</a>
                            </div>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="contenidoarriba">
                            <div class="form-title" align='center'>
                                <span>Mostrando <?php echo "$resver Receta(s) de <b>$nombre1 $nombre2 $apellido1 $apellido2</b>" ?></span>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                                <a href='index.php?acc=vFormAddRecetaPte&pid=<?php echo $pid ?>' class="btn-secondary">AGREGAR RECETA</a>
                            </div>
                        </div>
                        <?php
                        $contador = $resver;
                        
                        while ($datos = $resultado2->fetch_array()) {
                            $usuarioqueagrego = $datos['usuario'];
                            $fechareceta = $datos['fecha'];
                            $fecha2 = fechaok($fechareceta);

                            //para nombre de medico
                            $nom_medico = $obj->ObtenerMedicoID($conx, $usuarioqueagrego);
                            while($datosmedicos = $nom_medico->fetch_array()){
                                $nombrem = $datosmedicos['nombre'];
                            }
                            $nom_medico2 = explode(" ", $nombrem);
                            
                            echo "<div class='primero'>";
                                echo <<<contenido
                                    <b>$contador - $fecha2</b><br>
                                    <b class='cursiva-gris'>Dr. $nom_medico2[0] $nom_medico2[2]</b>
                                    <img src='./assets/img/searchbar.png' id='buttshow{$contador}' 
                                    onclick="cambio('estadiv{$contador}', 
                                    'buttshow{$contador}')" style='cursor: pointer; width: 20px; height: 20px;'>
                                contenido;
                                
                                if($user == $usuarioqueagrego || $user == "admin" || $user == "drarias"){
                                    echo "<br><a href='index.php?acc=vFormModRecetaPte&id=".$datos['id']."'>
                                        <img src='./assets/images/recetas_modif.png'/>
                                    </a>";
                                }
                                echo " <a href='#' onclick=borrar_receta_pte('".$contador."','".$datos['id']."')><img src='./assets/images/recetas_borrar.png'/></a> ";
                                $id = $datos['id'];
                                echo<<<IMP1
                                    <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimirReceta&id=$id', 'impreceta',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')">
                                        <img src='./assets/images/print.png' border='0'/>
                                    </a>
                                IMP1;
                                
                            echo "</div>";
                            echo<<<div
                                <div id='estadiv$contador' class='oculto'>
                                    <div class='contenedorinfo'>
                                        <b>RECETAS:</b> <br>
                            div;
                                        echo nl2br($datos['detalle']);
                            echo<<<div
                                    </div>
                                </div>
                            div;
                            $contador = $contador - 1;
                        }
                        ?>
            <?php
                    }
                }
            }else{
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>