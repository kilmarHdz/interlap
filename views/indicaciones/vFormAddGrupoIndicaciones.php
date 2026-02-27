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
    <title>INTERLAP | Agregar Indicaciones</title>
    
    <script type="text/javascript" src="./assets/js/indicaciones/indicaciones.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/indicaciones/add_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                if ($respexistencia == 0) {
                    echo "<label class='form-label'>Lo sentimos, no existe este paciente. Intente una</label><a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a><br /><br />";
                } else {
                    while ($info = $resultado1->fetch_array()) {

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div align='center' class="form-title">Agregar Grupo de Indicaciones para <?php echo "<b>$nombre1 $nombre2 $apellido1 $apellido2</b>"; ?></div>
                    <div class="action-buttons">
                        <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                        <a href='index.php?acc=vIndicaciones&pid=<?php echo $pid ?>' class="btn-secondary">INDICE DE GRUPOS</a>
                    </div>
                    <?php
                    $fechahoy = date("Y-m-d");
                    if ($resget < 1) {
                        $estacirugia = "";
                    } else {
                        $estacirugia = unresmas($resultado2, 0);
                    }
                    $btn = '';
                    if ($rol == 5) {
                        $btn = <<<FORM
                            <input type="text" value="$medico" name="medico_indicaciones" id="medico_indicaciones" onkeyup="lookup_medico_indicaciones(this.value);" onblur="fill_medico_indicaciones(this.value);" class='form-input'/>
                        FORM;
                    } else {
                        $btn = <<<FORM
                            <input type="text" value="" name="medico_indicaciones" id="medico_indicaciones" 
                            onkeyup="lookup_medico_indicaciones(this.value);"
                            onblur="fill_medico_indicaciones(this.value);" class='form-input'/> 
                        FORM;
                    }
                    ?>
                    <div class="contenedor-form">
                        <form name='add_grupo_indicaciones' id='add_grupo_indicaciones' action='index.php?acc=insert_grupo_indicaciones' method='POST'>
                            <div class="divspar">
                                <div class="primero">
                                    <label class="form-label">Fecha</label>
                                    <input id="fechacirugia" class="form-input" name="fechacirugia" type="text" onclick='scwShow(this,event);' value="<?php echo $fechahoy ?>"
                                        readonly />
                                </div>
                                <div class="primero">
                                    <label class="form-label">Motivo</label>
                                    <input type="text" class="form-input important" name="tipodecirugia" id="tipodecirugia" class="form-input" value="<?php echo $estacirugia; ?>">
                                </div>
                            </div>

                            <div class="divspar">
                                <div class="primero">
                                    <label class="form-label medico-s">Médico</label>
                                    <?php echo $btn ?>
                                    <input type="hidden" name="medico_indicaciones_user" id="medico_indicaciones_user">
                                    <div class="suggestionsBox" id="suggestions_medico_indicaciones" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_indicaciones">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="primero">
                                    <label class="form-label">Habitación</label>
                                    <input type="text" name="habitacion" id="habitacion" class="form-input">
                                </div>
                            </div>
                            <div class="primero btns">
                                <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                                <input type="submit" value="Agregar Grupo" name="addboton" id="addboton" class="submit-button">
                            </div>
                        </form>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>

</html>