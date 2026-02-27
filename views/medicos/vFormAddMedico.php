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
    <title>INTERLAP | Agregar Medicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/medicos/addnew.css">
    <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/js/multi-select-tag.js"></script>

</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Agregar Médico INTERLAP</span>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=vMedicos" class="btn-primary">VER MÉDICOS</a>
                </div>
            </div>
            <div class="contenidoabajo">
                <form name="addmedico" id="addmedico" enctype="multipart/form-data" action="index.php?acc=insert_med" method="post">
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Apellidos del Médico</label>
                            <input type="text" name="apellidos" id="apellidos" size="35" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Nombres del Médico</label>
                            <input type="text" name="nombres" id="nombres" size="35" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Nombre de Usuario</label>
                            <input type="text" name="usuariorandom" id="usuariorandom" size="20" maxlength="15" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Contraseña</label>
                            <input type="text" name="pwd" id="pwd" value="<?php echo $contrasenaGenerada; ?>" class="form-input" readonly>
                        </div>
                    </div>

                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Fecha de Nacimiento</label>
                            <input id="fechanac" name="fechanac" type="text" size="9" onclick='scwShow(this,event);' readonly class="form-input" />
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Dui</label>
                            <input type="text" name="dui" id="dui" class="form-input">
                        </div>
                    </div>

                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Nit</label>
                            <input id="nit" name="nit" type="text" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Dirección</label>
                            <input type="text" name="direccion" id="direccion" size="38" class="form-input">
                        </div>
                    </div>

                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Celular</label>
                            <input type="text" name="telefono1" id="telefono1" size="20" maxlength="8" placeholder="Sólo 8 dígitos" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Teléfono</label>
                            <input type="text" name="telefono2" id="telefono2" size="20" maxlength="8" placeholder="Sólo 8 dígitos" class="form-input">
                        </div>
                    </div>

                    <label for="" class="form-label">Correo Electrónico</label>
                    <input type="text" name="email" id="email" size="30" class="form-input">

                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">JVPM</label>
                            <input type="text" name="jvpm" id="jvpm" size="20" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Especialidad</label>
                            <select name="cat[]" id="cat[]" multiple class="form-select">
                                <?php
                                while ($datos = $resultado1->fetch_array()) {
                                    $id_categoria = $datos['id'];
                                    $nom_categoria = $datos['nom_especialidad'];
                                    echo "<option value='" . $id_categoria . "'>" . $nom_categoria . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Institución Bancaria</label>
                            <select id="inst_bancaria" name="inst_bancaria" class="form-select">
                                <option value=""></option>
                                <option value="Banco Agricola">Banco Agricola</option>
                                <option value="Banco Cuscatlan de El Salvador">Banco Cuscatlan de El Salvador</option>
                                <option value="Banco Davivienda Salvadoreño">Banco Davivienda Salvadoreño</option>
                                <option value="Banco Hipotecario de El Salvador">Banco Hipotecario de El Salvador</option>
                                <option value="Banco de Fomento Agropecuario">Banco de Fomento Agropecuario</option>
                                <option value="Banco Promerica">Banco Promerica</option>
                                <option value="Banco de America Central">Banco de America Central</option>
                                <option value="Banco ABANK">Banco ABANK</option>
                                <option value="Banco Industrial El Salvador">Banco Industrial El Salvador</option>
                                <option value="Banco Atlantida El Salvador">Banco Atlantida El Salvador</option>
                                <option value="Banco Azul de El Salvador">Banco Azul de El Salvador</option>
                            </select>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">N° Cuenta Bancaria</label>
                            <input type="text" name="num_cuenta" id="num_cuenta" size="40" class="form-input">
                        </div>
                    </div>

                    <label for="" class="form-label">Tipo de Cuenta</label>
                    <select id="tipo_cuenta" name="tipo_cuenta" class="form-select">
                        <option value=""></option>
                        <option value="AHORRO">AHORRO</option>
                        <option value="CORRIENTE">CORRIENTE</option>
                    </select>
                    <div class="flex">
                        <input type="hidden" name="contrasenarandom" id="contrasenarandom" value="<?php echo $contrasenaGenerada; ?>">
                        <div class="primero">
                            <input type="submit" value="Agregar Medico" name="addboton" id="addboton" class="btn-primary large">
                        </div>

                        <div class="primero">
                            <input type="reset" value="Limpiar" class="btn-secondary large" name="limpiarboton" id="limpiarboton">
                        </div>
                    </div>
                </form><br />
                <div id="directoriodiv"></div>
            </div><br />
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/medicos/validaciones_addMedico.js"></script>
    <script>
        new MultiSelectTag('cat[]')
    </script>
    <script>
        //function para escribir lo mismo del dui en el nit
        document.getElementById('dui').addEventListener('input', function() {
            document.getElementById('nit').value = this.value;
        });
    </script>
</body>

</html>