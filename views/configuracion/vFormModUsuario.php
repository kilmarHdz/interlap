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
    <title>INTERLAP | Modificar Usuarios</title>
    <script type="text/javascript" src="./assets/js/configuracion/actualizarUser.js"></script>
    <script type="text/javascript" src="./assets/js/configuracion/configuracion.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/configuracion/newconfig.css">
</head>

<body onload="domedico();">
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Usuario</div>
            <div class="action-buttons">
                <a href='index.php?acc=vConfiguracion' class="btn-primary">CONFIGURACION</a>
                <a href='index.php?acc=vListadoUsuarios' class="btn-secondary">VER USUARIOS</a>
            </div>
            <div class="partebaja2">
                <form>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Apellidos</label>
                            <input type='text' name='apellido' id='apellido' size='50' value="<?php echo $apellidos; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Nombres</label>
                            <input type='text' name='nombre' id='nombre' size='50' value="<?php echo $nombres; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Usuario</label>
                            <input type='text' name='login' id='login' size='50' value="<?php echo $login; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Nueva Contraseña</label>
                            <input type='password' name='npwd' id='npwd' size='50' class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Repetir Contraseña</label>
                            <input type='password' name='rnpwd' id='rnpwd' size='50' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type='text' name='fechanac' size='9' onclick='scwShow(this,event);' value="<?php echo $fechanac; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Email Institucional</label>
                            <input type='text' name='email' id='email' maxlength='100' size='50' value="<?php echo $email; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Email Personal</label>
                            <input type='text' name='email2' id='email2' maxlength='100' size='50' value="<?php echo $email2; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Teléfono</label>
                            <input type='text' name='telefono' id='telefono' value="<?php echo $telefono; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Celular 1</label>
                            <input type='text' name='cel1' id='cel1' maxlength='100' size='50' value="<?php echo $cel1; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Celular 2</label>
                            <input type='text' name='cel2' id='cel2' value="<?php echo $cel2; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Dirección</label>
                            <input type='text' name='direccion' id='direccion' maxlength='100' size='50' value="<?php echo $direccion; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">No. de Documento</label>
                            <input type='text' name='numdoc' id='numdoc' value="<?php echo $numdoc; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">No. de NIT</label>
                            <input type='text' name='nit' id='nit' maxlength='100' size='50' value="<?php echo $nit; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">No. de AFP</label>
                            <input type='text' name='afp' id='afp' value="<?php echo $afp; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">No. Seguro Social</label>
                            <input type='text' name='isss' id='isss' maxlength='100' size='50' value="<?php echo $isss; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Limite de Crédito ($)</label>
                            <input type='text' name='limite' id='limite' value="<?php echo $limite; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Plazo Máximo (Días)</label>
                            <?php echo $plazo_max; ?>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Rol</label>
                            <select name='rol' id='rol' onchange='domedico();' class="form-select">
                                <option value=""></option>
                                <?php
                                for ($i = 0; $i < count($id_roles); $i++) {
                                    if ($rol == $id_roles[$i]) {
                                        echo "<option value='" . $id_roles[$i] . "' selected>" . $roles[$i] . "</option>";
                                    } else {
                                        echo "<option value='" . $id_roles[$i] . "'>" . $roles[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <div id="med1" style="display:none;" class="form-label">
                                Médico a asignar:
                            </div>
                            <div id="med2" style="display:none;">
                                <?php
                                if ($id_medico == 0 || $id_medico == "") {
                                    echo <<<FORM
                                        <input type="text" size="30" value="" name="medico_nombre" id="medico_nombre" onkeyup="lookup_medico_asoc(this.value);" onblur="fill_medico_asoc(this.value);"  class='form-input'>
                                        <input type="hidden" name="medico_id" id="medico_id">
                                    <div class='primero'>
                                    <div class="suggestionsBox" id="suggestions_medico_asoc" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_asoc">
                                            &nbsp;
                                        </div>
                                    </div>
                                    </div>
                                FORM;
                                } else {
                                    echo <<<FORM
                                        <input type="text" size="30" value="$medico" name="medico_nombre" id="medico_nombre" onkeyup="lookup_medico_asoc(this.value);" onblur="fill_medico_asoc(this.value);" class='form-input'>

                                        <input type="hidden" name="medico_id" id="medico_id" value="$id_medico">
                                    <div class='primero'>
                                        <div class="suggestionsBox" id="suggestions_medico_asoc" style="display: none;">
                                            <div class="suggestionList" id="autoSuggestionsList_medico_asoc">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                FORM;
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <input type='hidden' name='id' id='id' value='<?php echo $id; ?>'>
                        <input type='button' name='modboton' id='modboton' value='Modificar Usuario' class='submit-button' onclick="updateuser(this.form);">
                    </div><br />
                    <div id="moddiv"></div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>