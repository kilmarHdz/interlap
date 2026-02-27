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
    <title>INTERLAP | Modificar Tecnicos</title>

    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/medicos/vmodmedicosnew.css">

    <script type="text/javascript" src="./assets/js/tecnicos/tecnicos.js"></script>
</head>

<body onload="dotipotecnico();">
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($data = $resultado1->fetch_array()) {
                $nombre = $data['nombre'];
                $direccion = $data['direccion'];
                $telefono1 = $data['telefono1'];
                $telefono2 = $data['telefono2'];
                $email = $data['email'];
                $jvpm = $data['jvpm'];
                $login = $data['login'];
                $pwd = $data['pwd'];
                $nit = $data['nit'];
                $dui = $data['dui'];
                $fechanac = $data['fechanac'];
                $cat = $data['cat'];
                $tipo = $data['tipo'];
                $categoria = $data['categoria'];
                $banco = $data['banco'];
                $numero_cuenta = $data['numero_cuenta'];
                $tipo_cuenta = $data['tipo_cuenta'];
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">Modificar Técnico Institucional <b><?php echo $nombre; ?></b></div>
                    <div class="action-buttons">
                        <a href="index.php?acc=vTecnicosIns" class="btn-primary">Listado de Técnicos</a>
                        <a href="index.php?acc=vFormAddTecnico" class="btn-secondary">Agregar Técnicos</a>
                    </div>
                    <div class="contenidobajo">
                        <form name="modtecnico" id="modtecnico" action="index.php?acc=update_tecnico" method="POST">
                            <div class="flex">
                                <div class="primero">
                                    <label for="nombre" class="form-label">Nombre del Técnico</label>
                                    <input type="text" name="nombre" id="nombre" size="37" value="<?php echo $nombre; ?>" class="form-input">
                                    <span><?php echo "Usuario: $login Contraseña: $pwd"; ?></span>
                                </div>
                                <div class="primero">
                                    <label for="fechanac" class="form-label">Fecha de nacimiento</label>
                                    <input id="fechanac" name="fechanac" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechanac; ?>" readonly class="form-input">
                                </div>
                            </div>
                            <div class="flex">
                                <div class="primero">
                                    <label for="direccion" class="form-label">Dirección</label>
                                    <input type="text" name="direccion" id="direccion" size="40" value="<?php echo $direccion; ?>" class="form-input">
                                </div>
                                <div class="primero">
                                    <label for="telefono1" class="form-label">Celular</label>
                                    <input type="text" name="telefono1" id="telefono1" size="40" maxlength="8" value="<?php echo $telefono1; ?>" placeholder="8 digitos" class="form-input">
                                </div>
                            </div>
                            <div class="flex">
                                <div class="primero">
                                    <label for="telefono2" class="form-label">Teléfono</label>
                                    <input type="text" name="telefono2" id="telefono2" size="40" maxlength="8" value="<?php echo $telefono2; ?>" placeholder="8 digitos" class="form-input">
                                </div>
                                <div class="primero">
                                    <label for="email" class="form-label">Correo Electrónico</label>
                                    <input type="text" name="email" id="email" size="40" value="<?php echo $email; ?>" class="form-input">
                                </div>
                            </div>
                            <div class="flex">
                                <div class="primero">
                                    <label for="jvpm" class="form-label">JVPM</label>
                                    <input type="text" name="jvpm" id="jvpm" size="40" value="<?php echo $jvpm; ?>" class="form-input">
                                </div>
                                <div class="primero">
                                    <label for="nit" class="form-label">NIT</label>
                                    <input type="text" name="nit" id="nit" size="40" value="<?php echo $nit; ?>" class="form-input">
                                </div>
                            </div>
                            <div class="flex">
                                <div class="primero">
                                    <label for="dui" class="form-label">DUI</label>
                                    <input type="text" name="dui" id="dui" size="40" value="<?php echo $dui; ?>" class="form-input">
                                </div>
                                <div class="primero">
                                    <label for="cat" class="form-label">Especialidad</label>
                                    <?php
                                        $cuantos = $resgetcat + 1;
                                        $categ = array();
                                        $categ[0] = "";
                                        while ($estacat = $resultado2->fetch_array()) {
                                            $categ[] = $estacat['nom_tipo_tecnico'];
                                        }

                                        $categoria = "<select name='cat' id='cat' class='form-select' onchange='dotipotecnico();'>";
                                            for ($i = 0; $i < $cuantos; $i++) {
                                                if ($cat == $categ[$i]) {
                                                    $categoria = $categoria . "<option value='" . $categ[$i] . "' selected>" . $categ[$i] . "</option>";
                                                } else {
                                                    $categoria = $categoria . "<option value='" . $categ[$i] . "'>" . $categ[$i] . "</option>";
                                                }
                                            }
                                        $categoria = $categoria . "</select>";

                                        echo $categoria;
                                    ?>
                                </div>
                            </div>
                            <div class="flex">
                                <div class="primero" style="display: none;" id="divtipo">
                                    <label for="" class="form-label">Tipo</label>
                                    <?php
                                        $tipo1 = array();
                                        $tipo1[0] = "";
                                        $tipo1[1] = "1";
                                        $tipo1[2] = "2";
                                        $tipo1[3] = "3";

                                        $tipo2 = array();
                                        $tipo2[0] = "";
                                        $tipo2[1] = "Técnico en Enfermería";
                                        $tipo2[2] = "Tecnólogo en Enfermería";
                                        $tipo2[3] = "Licenciado en Enfermería";

                                        $estedoc = "<select name='tipo' id='tipo' class='form-select'>";

                                        for ($i = 0; $i < 4; $i++) {
                                            if ($tipo == $tipo1[$i]) {
                                                $estedoc = $estedoc . "<option value='" . $tipo1[$i] . "' selected>" . $tipo2[$i] . "</option>";
                                            } else {
                                                $estedoc = $estedoc . "<option value='" . $tipo1[$i] . "'>" . $tipo2[$i] . "</option>";
                                            }
                                        }
                                        $estedoc = $estedoc . "</select>";

                                        echo $estedoc;
                                    ?>
                                </div>
                                <div class="primero">
                                    <label for="inst_bancaria" class="form-label">Institución Bancaria</label>
                                    <select name="inst_bancaria" id="inst_bancaria" class="form-select">
                                        <?php
                                        $arrayBancos = array(
                                            "",
                                            "Banco Agricola",
                                            "Banco Cuscatlan de El Salvador",
                                            "Banco Davivienda Salvadoreño",
                                            "Banco Hipotecario de El Salvador",
                                            "Banco de Fomento Agropecuario",
                                            "Banco Promerica",
                                            "Banco de America Central",
                                            "Banco ABANK",
                                            "Banco Industrial El Salvador",
                                            "Banco Atlantida El Salvador",
                                            "Banco Azul de El Salvador"
                                        );
                                        for ($i = 0; $i < count($arrayBancos); $i++) {
                                            if ($banco == $arrayBancos[$i]) {

                                                echo "<option value='" . $arrayBancos[$i] . "' selected>" . $arrayBancos[$i] . "</option>";
                                            } else {

                                                echo "<option value='" . $arrayBancos[$i] . "'>" . $arrayBancos[$i] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="flex">
                                <div class="primero">
                                    <label for="num_cuenta" class="form-label">N° Cuenta Bancaria</label>
                                    <input type="text" name="num_cuenta" id="num_cuenta" size="40" value="<?php echo $numero_cuenta; ?>" class="form-input">
                                </div>
                                <div class="primero">
                                    <label for="tipo_cuenta" class="form-label">Tipo de cuenta</label>
                                    <select name="tipo_cuenta" id="tipo_cuenta" class="form-select">
                                        <?php
                                        $arrayTipo = array("", "AHORRO", "CORRIENTE");
                                        for ($i = 0; $i < count($arrayTipo); $i++) {

                                            if ($tipo_cuenta == $arrayTipo[$i]) {

                                                echo "<option value='" . $arrayTipo[$i] . "' selected>" . $arrayTipo[$i] . "</option>";
                                            } else {

                                                echo "<option value='" . $arrayTipo[$i] . "'>" . $arrayTipo[$i] . "</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="id" id="id" value="<?php echo $id; ?>">

                            <input type="hidden" name="login" id="login" value="<?php echo $login; ?>">

                            <input type="submit" value="Modificar Médico" name="modboton" id="modboton" class="submit-button">
                        </form>
                        <div id="directoriodiv"></div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/tecnicos/validaciones_modTecnico.js"></script>
</body>

</html>