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
<link rel="stylesheet" href="./assets/css/general.css">
<link rel="stylesheet" href="./assets/css/examenes/examennew.css">
<div class="rightdiv2">
    <div class="contenedor">
        <div class="contenidoarriba"> 
    <?php
        if(array_key_exists('pid',$_GET) && $_GET['pid'] != ""){	
            $fecha = date("Y-m-d");
            while ($dato = $resultado1->fetch_array()){
                echo "<div class='form-title' align='center' class='tituloverde'>Agregar Orden de Laboratorio para <b>".$dato['nombre1']." ".$dato['nombre2']." ".$dato['apellido1']." ".$dato['apellido2']."</b></div><br />";
                echo <<<TITLE
                    <div class='action-buttons' align='center'>
                            <a href='index.php?acc=exp&pid=$pid' class='btn-primary'>VER EXPEDIENTE</a>
                            <a href='index.php?acc=vExamenes&amp;pid=$pid'class='btn-secondary'>VER ORDENES DE LAB.</a>
                    </div><br />
                TITLE;
                echo "<div class'form-label' align='center'><b>Esta orden será generada con fecha ".fechanice($fecha)." </b></div><br />";
            }
            echo <<<ESTEBOTON
            <div class'action-buttons' align='center'>
                <a class='btn-secondary' href="index.php?acc=vFormAddExamenes&pid=$pid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 1110, objectHeight: 2350 } )" style="text-decoration:none;font-size:16px;"/>ABRIR FORMULARIO</a>
            </div>
            ESTEBOTON;
            echo "<br /><br />";
        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }
    ?>
        </div>
    </div>
</div>