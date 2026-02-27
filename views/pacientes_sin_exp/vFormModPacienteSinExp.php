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
    <title>INTERLAP | Modificar Paciente sin Exp</title>
    <script type="text/javascript" src="./assets/js/pacientes/apprise-1.5.full.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/pacientes/add_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    Modificar al paciente <b><?php echo $nombre1 . " " . $nombre2 . " " . $apellido1 . " " . $apellido2; ?></b>
                </div>
                <div class="action-buttons">
                    <a href="index.php?acc=vExpediente_Pte_Sin_Exp&pid=<?php echo $pid; ?>" class="btn-primary">Ver Expediente</a>
                </div>
            </div>
            <div class="contenidoabajo">
                <form method="post" name="mod_pte_sin_exp" id="mod_pte_sin_exp" action='index.php?acc=update_mod_pte_sin_exp' method='POST' class="form2">
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" id="apellidos" size="40" value="<?php echo $apellido1; ?>" class="form-input">
                            <div id="apellido1div"></div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Nombres</label>
                            <input type="text" name="nombres" id="nombres" size="40" value="<?php echo $nombre1; ?>" class="form-input">
                            <div id="nombre1div"></div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Fecha de Nacimiento</label>
                            <input id="fechanac" name="fechanac" id="fechanac" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechanac; ?>" readonly class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Correo Electrónico</label>
                            <input type="text" name="email" id="email" size="40" value="<?php echo $email; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="" class="form-label">Celular</label>
                            <input type="text" name="celular" id="celular" size="40" value="<?php echo $celular; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <?php

                            if ($rol == 1 || $rol == 2 || $rol == 10) {
                            ?>

                                <div class="flex">
                                    <div class="primero">
                                        <label for="" class="form-label">Limite de credito</label>
                                        <input type='text' name='limite' id='limite' maxlength='8' size='8' value="<?php echo $limite; ?>" class="form-input">
                                    </div>
                                    <div class="primero">
                                        <label for="" class="form-label">Plazo Máximo</label>
                                        <?php
                                        $opcintentobajar = array();

                                        $opcintentobajar[0] = "";

                                        $opcintentobajar[1] = "30";

                                        $opcintentobajar[2] = "60";

                                        $opcintentobajar[3] = "90";

                                        $opcintentobajar[4] = "120";

                                        $mostrarintentobajar = "<select name='plazomaximo' id='plazomaximo' class='form-select'>";

                                        for ($i = 0; $i < 5; $i++) {



                                            if ($plazomaximo == $opcintentobajar[$i]) {

                                                $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "' selected>" . $opcintentobajar[$i] . "</option>";
                                            } else {

                                                $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "'>" . $opcintentobajar[$i] . "</option>";
                                            }
                                        } // del for



                                        $mostrarintentobajar = $mostrarintentobajar . "</select>";



                                        // -----------------------------------------------------



                                        echo $mostrarintentobajar;
                                        ?>
                                    </div>
                                </div>
                            <?php
                            } else {
                            ?>
                                <div class="primero padding">
                                    <lable class="form-label">Límite de Crédito: <?php echo $limite; ?></lable>
                                    <label for="" class="form-label">Plazo Máximo: <?php echo $plazomaximo; ?></label>
                                    <input type='hidden' name='limite' id='limite' value="<?php echo $limite; ?>">
                                    <input type='hidden' name='plazomaximo' id='plazomaximo' value="<?php echo $plazomaximo; ?>">
                                </div>
                            <?php
                            }

                            ?>
                        </div>
                    </div>
                    <div class="primero">
                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid; ?>">
                        <input type="hidden" name="saldoactual" id="saldoactual" value="<?php echo $saldoactual; ?>">


                        <span id="mensajes"></span>
                        <span id="mensajes2" style="color:black;"></span>
                        <span id="mensajes3"></span>
                    </div>
                    <input type="submit" value="Modificar" name="modboton" id="modboton" class="submit-button2">
                </form>
            </div>
        </div>
    </div>
</body>

</html>