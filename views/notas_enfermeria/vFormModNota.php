<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<link rel="stylesheet" href="./assets/css/general.css">
<link rel="stylesheet" href="./assets/css/notas_enfermeria/addnota_new.css">
<div align='center' class="contenido2">
    <?php
        if(array_key_exists('id',$_GET) && $_GET['id'] != ""){
            if($resgetinfo < 1){
                echo "No existe este Grupo<br /><br />";
            }else{
                while($datoss = $resultado1->fetch_array()){
                    $pid = $datoss['pid'];
                    $fechacirugia = $datoss['fechacirugia'];
                    $tipodecirugia = $datoss['tipodecirugia'];
                    $fechayabuena = fechaok($fechacirugia);
                    $habitacion = $datoss['habitacion'];
                }

                $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
                while($info = $resultado2->fetch_array()){
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                    $fechanac = $info['fechanac'];
                }
                $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

                date_default_timezone_set('America/El_Salvador');

                if($rescheckindicaciones < 1){
                    echo "Esta Nota de Enfermería no está relacionada con este Procedimiento <br /><br />";
                }else{
                    echo <<<CONTENT
                        <div class="contenedor2">
                            <div class="form-title title2">
                                EDITAR NOTA DE ENFERMERÍA <br> <b>$nombrepaciente</b><br /><br />
                                <label class="form-label">Grupo de Notas de Enfermería del $fechayabuena</label>
                            </div>
                        </div>
                    CONTENT;

                    while($data = $resultado3->fetch_array()){
                        $estafecha = $data['fecha_manual'];
                        $estahora = $data['hora_manual'];
                        $estecontenido = $data['contenido'];
                    }

                    $mostrarestahora = substr($estahora,0,5);

                    echo <<<FORMULARIO
                        <div class="contenedor3">
                            <form name='mod_notas_pte' id='mod_notas_pte' action='index.php?acc=update_notas_pte' method='POST' class="formulario">
                                <label class="form-label">Fecha</label>
                    FORMULARIO;
                                if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 3){
                                    echo <<<TIME
                                        <input id="fecha" name="fecha" type="text" value="$estafecha" onclick="scwShow(this,event);" class="form-input" readonly />
                                    TIME;
                                }else{
                                    echo <<<TIME
                                        <input id="fecha" name="fecha" type="text" value="$estafecha" readonly class="form-input" readonly />
                                    TIME;
                                }
                    echo <<<FORMULARIO
                                <label class="form-label">Hora</label>
                    FORMULARIO;
                                    if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 3){
                                        echo <<<TIME
                                            <input type="text" name="hora" id="hora" size="5" value="$mostrarestahora" class="form-input" />
                                        TIME;
                                    }else{
                                        echo <<<TIME
                                            <input type="text" name="hora" id="hora" size="5" value="$mostrarestahora" class="form-input" readonly />
                                        TIME;
                                    }
                    echo <<<FORMULARIO
                                <label class="form-label">Nota de Enfermería</label>
                                <textarea name="contenido" id="contenido" rows="5" class="form-input textarea">$estecontenido</textarea>

                                <br />
                                <input type="hidden" name="esteid" id="esteid" value="$notaid">
                                <input type="hidden" name="esteproced" id="esteproced" value="$proced">
                                <input type="submit" name="botonpagar" id="botonpagar" value="ACTUALIZAR NOTA" class="submit-button">

                            </form><br />
                            <div id="notadiv"></div>
                        </div>
                        <br /><br />
                    FORMULARIO;

                    echo "<div id='pagodiv' style='color:#ffffff;'></div>";
                }
            }
        }
    ?>
    <script>
        $("#hora").timePicker({step: 5});
    </script>
</div>
<script type="text/javascript" src="./assets/js/notas_enfermeria/validar_modNota.js"></script>