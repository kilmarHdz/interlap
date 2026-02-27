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
    <title>INTERLAP | Importar Datos</title>
    <link rel="stylesheet" href="./assets/css/quirofanos/importarnew.css">
</head>

<body>
    <div class="principal">
        <?php
        if ($resgetinfo < 1) {
        ?>
            <div class="contenido">
                <div class="form-label" align='center'>
                    <span>IMPORTAR DATOS DE CIRUGÍA A PANTALLA DE PROCEDIMIENTOS</span>
                </div>
                <div class="form-label-secondary" align='center'>
                    <span>CIRUGÍAS DEL DIA DE HOY</span>
                </div>
                <div align='center'>
                    <span>No hay cirugías programadas para el día de hoy</span>
                </div>
            </div>
        <?php
        } else {
        ?>
            <div class="contenedorform">
                <form name='import_datos_cirugia3' id='import_datos_cirugia3' action='index.php?acc=update_screen_procedimientos' method='POST' class="formulario">
                    <div class="form-label-secondary">
                        <span>CIRUGIAS DEL DIA DE HOY</span>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label-secondary">
                            Seleccione
                        </label>
                        <br>
                        <select name="estacirugia" id="estacirugia" class="form-select">
                            <?php
                            while ($datos = $resultado1->fetch_array()) {
                                $esteid = $datos['id'];
                                $estepid = $datos['pid'];
                                $estetipo = $datos['tipodecirugia'];
                                $resultado2 = $obj->ObtenerNombrePaciente($conx, $estepid);
                                while ($info = $resultado2->fetch_array()) {
                                    $estepacientenombre = $info['nombre1'] . " " . $info['nombre2'] . " " . $info['apellido1'] . " " . $info['apellido2'];
                                }
                                echo "<option value='$esteid'>$estepacientenombre - $estetipo</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="primero">
                        <input type='submit' value='Importar Datos' name='selecboton' id='selecboton' class='new_btn_principal'>
                        <div id='mensajes' style='color:#fff;'></div>
                    </div>
                </form>
            </div>
        <?php
        }
        ?>
    </div>
</body>

</html>