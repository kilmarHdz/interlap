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
    <title>INTERLAP | Agregar necesidades</title>
    <script type="text/javascript" src="./assets/js/necesidades/necesidades.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/necesidades/necesidadesnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = $_GET['pid'];

                $pid = (int)($pid);
                if ($respexistencia == 0) {

                    echo "<div class='form-label' align='center'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
                } else {
                    while ($info = $resultado1->fetch_array()) {

                        $nombre1 = $info['nombre1'];

                        $nombre2 = $info['nombre2'];

                        $apellido1 = $info['apellido1'];

                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">Agregar Necesidades de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2"; ?></b></div>
                        <div class="action-buttons">
                            <a href="index.php?acc=exp&pid=<?php echo $pid; ?>" class="btn-primary">VER EXPEDIENTE</a>
                            <a href="index.php?acc=vNecesidades&pid=<?php echo $pid; ?>" class="btn-secondary">VER NECESIADES</a>
                            <input type='button' value='No reportar necesidades' onclick='d4();' class="btn-primary">
                        </div>
                        <div align="center" name='texto' id='texto' style="display:none;">
                            <label>No se reportaron Necesidades.</label>
                        </div>
                    </div>
                    <div name='formnec' id='formnec' style="visibility: visible; display:inline;">
                        <form name='add_necesidad_paciente' id='add_necesidad_paciente' action='index.php?acc=insert_necesidad_paciente' method='POST' class="form">
                            <input type='hidden' name='usuario' id='usuario' value='<?php echo $user; ?>'>
                            <input type='hidden' name='pid' id='pid' value='<?php echo $pid; ?>'>
                            <label class="form-label">Fecha</label>
                            <input type="text" name="fechacita" id="fechacita" size="9" onclick='scwShow(this,event);' readonly class="form-input">
                            <label class="form-label">Médico</label>
                            <div class="prueba">
                                <input type="text" size="30" value="" name="medico_necesidad" id="medico_necesidad" onkeyup="lookup_medico_necesidad(this.value);" onblur="fill_medico_necesidad(this.value);" class="form-input">
                                <div class="suggestionsBox" id="suggestions_medico_necesidad" style="display: none;">
                                    <div class="suggestionList" id="autoSuggestionsList_medico_necesidad">
                                        &nbsp;
                                    </div>
                                </div>
                            </div>
                            <div class="form-title">Equipos e Instrumental</div>

                            <div class="flex">
                                <div class="primero">
                                    <label class="form-label">Nombre</label>
                                    <input type='text' name='nom_equipo' id='nom_equipo' class="form-input">
                                </div>
                                <div class="primero">
                                    <label  class="form-label">Cantidad</label>
                                    <select name='cant_equipo' id='cant_equipo' class="form-select">
                                        <?php
                                        for ($i = 1; $i <= 20; $i++) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <label  class="form-label">Descripción</label>
                            <textarea name="descripcion_equipo" id="descripcion_equipo" rows="5" cols="50" class="form-input textarea"></textarea>
                            <div class="form-title">Insumos y Medicamentos</div>
                            <div class="flex">
                                <div class="primero">
                                    <label  class="form-label">Código</label>
                                    <select name='codigo' id='codigo' onchange="code_ins_med(this);" class="form-select">
                                        <option value=''></option>
                                        <option value='No'>No</option>
                                        <option value='Si'>Si</option>
                                    </select>
                                </div>
                                <div class="prueba2">
                                    <label  class="form-label">Nombre</label>
                                    <input type="text" size="30" value="" name="med_ins_necesidad" id="med_ins_necesidad" onkeyup="lookup_med_ins_necesidad(this.value);" onblur="fill_med_ins_necesidad(this.value);" class="form-input">
                                    <div class="suggestionsBox2" id="suggestions_med_ins_necesidad" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_med_ins_necesidad">
                                            &nbsp;
                                        </div>
                                </div>
                                </div>

                            </div>
                            <label  class="form-label">Cantidad</label>
                            <select name="cant_insumo" id="cant_insumo" class="form-select">
                                <?php
                                for ($i = 1; $i <= 20; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <div class="ocultos">
                                <label name='nom_prveedor' id='nom_proveedor' style="visibility: hidden;" class='form-label'>Proveedor:</label>
                                <input type='text' name='proveedor' id='proveedor' style="visibility: hidden;" class='form-input'>
                                <label name='nom_descripcion' id='nom_descripcion' style="visibility: hidden;" class="form-label">Descripción:</label>
                                <textarea name="descripcion_insumo" id="descripcion_insumo" rows="5" cols="50" style="visibility: hidden;" class="form-input textarea"></textarea>

                            </div>
                            <div class="primero">
                                <input type='submit' class="submit-button" name='btnAgregar' id='addnecesidad' value='Agregar'>
                                <span id="necesidadesdiv" align="left"></span>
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