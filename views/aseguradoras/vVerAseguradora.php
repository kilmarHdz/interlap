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
    <title>INTERLAP | Ver Aseguradora</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias/vernew.css">
</head>

<body>
    <div class="contenedor">
        <div class="contenedorarriba">
            <div class="form-title">Aseguradora <?php echo $nombre_aseguradora; ?></div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">Nombre de Contacto</span>
                </div>
                <div class="uno">
                    <span><?php echo $nombre_contacto; ?></span>
                </div>
            </div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">Teléfono Horas Hábiles</span>
                </div>
                <div class="uno">
                    <span><?php echo $telefono_habiles; ?></span>
                </div>
            </div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">Teléfono Horas No Hábiles</span>
                </div>
                <div class="uno">
                    <span><?php echo $telefono_nohabiles; ?></span>
                </div>
            </div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">Email</span>
                </div>
                <div class="uno">
                    <span><?php echo $email; ?></span>
                </div>
            </div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">Dirección</span>
                </div>
                <div class="uno">
                    <span><?php echo $direccion; ?></span>
                </div>
            </div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">N° de Registro Fiscal</span>
                </div>
                <div class="uno">
                    <span><?php echo $num_reg_fiscal; ?></span>
                </div>
            </div>
            <div class="paciente">
                <div class="uno">
                    <span class="form-label">Nit</span>
                </div>
                <div class="uno">
                    <span><?php echo $nit; ?></span>
                </div>
            </div>
        </div>
    </div>
</body>

</html>