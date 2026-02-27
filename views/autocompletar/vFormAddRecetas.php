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
    <title>INTERLAP | Agregar Recetas</title>
    <script type="text/javascript" src="./assets/js/autocompletar/auto_recetas.js"></script>

    <script type="text/javascript" src="./assets/js/autocompletar/medico_receta.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/addnew.css">
</head>

<body <?php
        if ($rol == 5 || $rol == 6) {
            echo 'onload="autorecetas_user(\'' . $user . '\');"';
        } else if ($rol == 1 || $rol == 2 || $rol == 9) {
            echo 'onload="autorecetas();"';
        }
        ?>>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Agregar una Receta Rápida</span>
                </div>
                <div class="action-buttons">
                    <a href='index.php?acc=vRecetas' class="btn-primary">Lista de Recetas Rápidas</a>
                </div>
            </div>
            <div class="contenedorform">
                <form name='add_receta' id='add_receta' action='index.php?acc=insert_receta' method='POST'>

                    <label for="" class="form-label">Nombre de la Receta</label>

                    <input type="text" name="nombre" id="nombre" size="45" class="form-input">

                    <label for="" class="form-label">Detalle</label>

                    <textarea name="detalle" id="detalle" class="form-input"></textarea>



                    <label for="" class="form-label">Especialidad</label>

                    <select name='categoria' id='categoria' class="form-select">

                        <?php

                        if ($rol == 1 || $rol == 2 || $rol == 9) {

                            echo "<option value=''>TODOS</option>";

                            $resultado = $obj->ObtenerEspecialidadesGeneral($conx);

                            while ($datos = $resultado->fetch_array()) {

                                $id_categoria = $datos['id'];

                                $nom_categoria = $datos['nom_especialidad'];

                                echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                            }
                        } elseif ($rol == 5 || $rol == 6) {

                            $resultado2 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

                            while ($datos2 = $resultado2->fetch_array()) {

                                $id_especialidad = $datos2['id_especialidad'];



                                $resultado3 = $obj->ObtenerEspecialidadesID($conx, $id_especialidad);

                                while ($datos3 = $resultado3->fetch_array()) {

                                    $id_categoria = $datos3['id'];

                                    $nom_categoria = $datos3['nom_especialidad'];

                                    echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                                }
                            }
                        }

                        ?>

                    </select>

                    <br /><br />

                    <?php

                    if ($rol == 1 || $rol == 2 || $rol == 9) {
                        echo <<<MEDICO

                            <div >
                                Para Médico:

                                <select name="receta_med" id="receta_med" onchange="dReceta(this)" class='form-select'>

                                    <option value="No">No</option>

                                    <option value="Si">Si</option>

                                </select>
                                <div id="label_nombre_med" style="visibility: hidden;">

                                    <label class='form-label'>Nombre del Médico</label>

                                    <input type="text" size="30" value="" name="creado_por_nombre" id="creado_por_nombre" 
                                    onkeyup="lookup_medico_receta(this.value);" onblur="fill_medico_receta(this.value);" class='form-input'/>

                                    <input type="hidden" name="creado_por" id="creado_por">

                                </div>

                                <div class="suggestionsBox" id="suggestions_medico_receta" style="display: none;">
                                    <div class="suggestionList" id="autoSuggestionsList_medico_receta">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>

                        MEDICO;
                    } else {
                        echo "<input type='hidden' name='creado_por' id='creado_por' value='$user'>";
                    }

                    ?>

                    <br /><br />

                    <input type="hidden" name="rol" id="rol" value="<?php echo $rol ?>">

                    <div class="divspar">
                        <input type="submit" value="Agregar Receta" name="addboton" id="addboton" class="btn-primary large">

                        <input type="reset" value="Limpiar" class="btn-secondary large" name="limpiarboton" id="limpiarboton">
                    </div>
                </form>
                <div id="recetadiv"></div>
                <div class="recetas">
                    <label for="" class="form-label">Recetas Rápidas Existentes</label>
                    <div id="autorecetas" class="recuadrotecnicas"></div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/autocompletar/validar_addRecetas.js"></script>
</body>

</html>