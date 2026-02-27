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
    <title>INTERLAP | Agregar Hallazgos</title>
    <script type="text/javascript" src="./assets/js/autocompletar/auto_hallazgos.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/addnew.css">
</head>

<body <?php
        if ($rol == 5 || $rol == 6) {
            echo 'onload="autohallazgos_user(\'' . $user . '\');"';
        } else if ($rol == 1 || $rol == 2 || $rol == 9) {
            echo 'onload="autohallazgos();"';
        }
        ?>>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Agregar un Hallazgo Operatorio</span>
                </div>
                <div class="action-buttons">
                    <a href='index.php?acc=vHallazgos' class="btn-primary">Lista de Hallazgos</a>
                </div>
            </div>
            <div class="contenedorform">
                <form name='add_hallazgo' id='add_hallazgo' action='index.php?acc=insert_hallazgo' method='POST' class="form">
                    <label for="" class="form-label">Nombre del Hallazgo Operatorio</label>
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

                    <input type="hidden" name="rol" id="rol" value="<?php echo $rol ?>">

                    <input type="hidden" name="creado_por" id="creado_por" value="<?php echo $user ?>">

                    <div class="divspar">
                        <input type="submit" value="Agregar Hallazgo" name="addboton" id="addboton" class="btn-primary large">
                        <input type="reset" value="Limpiar" class="btn-secondary large" name="limpiarboton" id="limpiarboton">
                    </div>
                </form>
                <div id="recetadiv"></div>
                <div class="recetas">
                    <label for="" class="form-label">Hallazgos Operatorios Existentes</label>
                    <div id="autohallazgos" class="recuadrotecnicas"></div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>