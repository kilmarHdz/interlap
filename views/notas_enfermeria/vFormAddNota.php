<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Nueva Nota</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/notas_enfermeria/addnota_new.css">
</head>

<body>
    <div class="contenido">
        <div align='center' class="contenido2">
            <?php
            date_default_timezone_set('America/El_Salvador');
            $hoy = date("Y-m-d");
            $ahorita = date("H:i");
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                if ($resgetinfo < 1) {
                    echo "<div class='form-title'>No existe este Grupo<br /><br /></div>";
                } else {
                    while ($datoss = $resultado1->fetch_array()) {
                        $pid = $datoss['pid'];
                        $fechacirugia = $datoss['fechacirugia'];
                        $tipodecirugia = $datoss['tipodecirugia'];
                        $fechayabuena = fechaok($fechacirugia);

                        $habitacion = $datoss['habitacion'];
                    }

                    $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
                    while ($info = $resultado2->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                        $fechanac = $info['fechanac'];
                    }
                    $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
            ?>
                    <div class="contenedor2">
                        <div class="form-title title2">
                            Nuevo registro de notas de enfermería <br> <b><?php echo $nombrepaciente ?></b><br>
                        </div>
                        <label class="form-label">Grupo de Notas de Enfermería del <?php echo $fechayabuena ?></label>
                    </div>
                    <div class="contenedor3">
                        <form name='add_notas_pte' id='add_notas_pte' action='index.php?acc=insert_notas_pte' method='POST' class="formulario">

                            <label class="form-label">Fecha</label>
                            <?php
                                if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 3){
                                    echo <<<TIME
                                        <input id="fecha" name="fecha" type="text" value="$hoy" onclick="scwShow(this,event);" class="form-input" readonly />
                                    TIME;
                                }else{
                                    echo <<<TIME
                                        <input id="fecha" name="fecha" type="text" value="$hoy" readonly class="form-input" readonly />
                                    TIME;
                                }
                            ?>

                            <label class="form-label">Hora</label>
                            <?php
                                if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 3){
                                    echo <<<TIME
                                        <input type="text" name="hora" id="hora" value="$ahorita" class="form-input">
                                    TIME;
                                }else{
                                    echo <<<TIME
                                        <input type="text" name="hora" id="hora" value="$ahorita" readonly class="form-input">
                                    TIME;
                                }
                            ?>

                            <label class="form-label">Nota de Enfermería</label>
                            <textarea name="contenido" id="contenido" rows="5" class="form-input textarea"></textarea>

                            <input type="hidden" name="esteid" id="esteid" value="<?php echo $id ?>">
                            <input type="submit" name="botonpagar" id="botonpagar" value="GUARDAR NOTA" class="submit-button">
                        </form>
                        <br>
                        <div id="notadiv"></div>
                        <div id='pagodiv' style='color:#ffffff;'></div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
    <script>
        $("#hora").timePicker({
            step: 5
        });
    </script>
    <script type="text/javascript" src="./assets/js/notas_enfermeria/validar_addNota.js"></script>
</body>

</html>