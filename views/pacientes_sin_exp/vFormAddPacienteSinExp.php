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
    <title>INTERLAP | Agregar Paciente sin Expediente</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/pacientes/add_new.css">
    <script type="text/javascript" src="./assets/js/pacientes/apprise-1.5.full.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <h2 align="center" class="form-title prueba">Agregar un nuevo PTE Sin Expediente</h2>
            <div class="contenedor2">
                <form name="add_pte_sin_exp" id="add_pte_sin_exp" action='index.php?acc=insert_add_pte_sin_exp' method='POST' class="form-principal">
                    <div class="primeropar">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" name="apellidos" id="apellidos" size="30" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="nombres" class="form-label">Nombres</label>
                        <input type="text" name="nombres" id="nombres" size="30" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="fechanac" class="form-label">Fecha de Nacimiento</label>
                        <input id="fechanac" name="fechanac" id="fechanac" type="text" size="9" onclick='scwShow(this,event);' readonly class="form-input" />
                    </div>
                    <div class="primeropar">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="text" name="email" id="email" size="30" class="form-input">
                    </div>
                    <div class="primeropar">
                        <label for="celular" class="form-label">Celular</label>
                        <input type="text" name="celular" id="celular" size="30" class="form-input">
                    </div>
                    <div class="primeropar buttons">
                        <input type="submit" value="Agregar PTE sin Exp" name="addboton" id="addboton" class="submit-button">
                        <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">

                    </div>
                    <div class="primeropar">
                        <span id="mensajes"></span><span id="mensajes2" style="color:#fff;"></span><span id="mensajes3"></span>
                    </div>
                </form>
                <div class="ultimospacientes">
                    <b class="form-label" align='center'>Ultimos 10 clientes agregados</b>
                    <?php
                    $resultado1 = $obj->ObtenerUltimosPacientesSinExp($conx);
                    $resultcinco = $obj->ObtenerCantUltimosPacientesSinExp($conx);
                    if ($resultcinco < 1) {
                        echo "<span class='form-label'>Sin PTE's sin Expediente registrados.</span>";
                    } else {
                        while ($datos = $resultado1->fetch_array()) {
                            $pid = $datos['pid'];
                            $nombre1 = $datos['nombre1'];
                            $apellido1 = $datos['apellido1'];
                            $nombre2 = $datos['nombre2'];
                            $apellido2 = $datos['apellido2'];
                            echo "<div class='imprimiresto'>";
                            echo "  <span>$nombre1 $nombre2 $apellido1</span>";
                            echo "  <a href='index.php?acc=vFormModPacienteSinExp&pid=" . $pid . "'>
                                <img src='./assets/images/recetas_modif.png' border='none' width='17px' height='17px'/>
                            </a>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>