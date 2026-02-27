<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/tecnicos/tecnicos.js"></script>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Tecnicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/medicos/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Agregar Técnico Institucional INTERLAP</span>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=vTecnicosIns" class="btn-primary">VER TÉCNICOS</a>
                </div>
            </div>
            <div class="contenidoabajo">
                <form name="addtecnico" id="addtecnico" action="index.php?acc=insert_tecnico" method="POST">
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Apellidos del Técnico</label>
                            <input type="text" name="apellidos" id="apellidos" size="35" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Nombres del Técnico</label>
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
                            <input type="text" name="pwd" id="pwd" class="form-input" value="<?php echo $contrasenaGenerada; ?>" readonly>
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
                            <input type="text" name="nit" id="nit" class="form-input">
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
                            <select name="cat" id="cat" class="form-select" onchange="dotipotecnico();">
                                <option value="">--Seleccione--</option>
                                <?php
                                while ($datos = $resultado1->fetch_array()) {

                                    $nom_categoria = $datos['nom_tipo_tecnico'];

                                    echo "<option value='" . $nom_categoria . "'>" . $nom_categoria . "</option>";
                                }
                                ?>

                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero" style="display: none;" id="divtipo">
                            <label for="" class="form-label">Tipo</label>
                            <select id="tipo" name="tipo" class="form-select">
                                <option value=""></option>
                                <option value="1">Técnico en Enfermería</option>
                                <option value="2">Tecnólogo en Enfermería</option>
                                <option value="3">Licenciado en Enfermería</option>
                            </select>
                        </div>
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
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">N° Cuenta Bancaria</label>
                            <input type="text" name="num_cuenta" id="num_cuenta" size="40" class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Tipo de Cuenta</label>
                            <select id="tipo_cuenta" name="tipo_cuenta" class="form-select">
                                <option value=""></option>
                                <option value="AHORRO">AHORRO</option>
                                <option value="CORRIENTE">CORRIENTE</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <input type="hidden" name="contrasenarandom" id="contrasenarandom" value="<?php echo $contrasenaGenerada; ?>">
                        <div class="primero">
                            <input type="submit" value="Agregar Técnico" name="addboton" id="addboton" class="btn-primary large">
                        </div>

                        <div class="primero">
                            <input type="reset" value="Limpiar" class="btn-secondary large" name="limpiarboton" id="limpiarboton">
                        </div>
                    </div>
                </form><br />
                <div id="directoriodiv"></div><br />
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/tecnicos/validaciones_addTecnicos.js"></script>
    <script>
        //function para escribir lo mismo del dui en el nit
        document.getElementById('dui').addEventListener('input', function() {
            document.getElementById('nit').value = this.value;
        });
    </script>
</body>

</html>