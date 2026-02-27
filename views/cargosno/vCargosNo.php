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
    <title>INTERLAP | Cargos</title>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
    <script type="text/javascript" src="./assets/js/cargosno/borrar_cuenta_de_cargos_sin_exp.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/cargosnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($respexistencia == 0) {
                echo "<div class='form-label' align='center'>Lo sentimos, no existe este paciente.</div>";
            } else {
                while ($info = $resultado1->fetch_array()) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                } //fin while
            ?>
                <div class="form-title">Cargos de <b><?php echo "$nombre1 $apellido1"; ?></b></div>
                <div class="action-buttons">
                    <a href='index.php?acc=vExpediente_Pte_Sin_Exp&pid=<?php echo $pid; ?>' class="btn-primary">VER EXPEDIENTE</a>
                    <a href='index.php?acc=vFormAddGrupoCuenta&pid=<?php echo $pid; ?>' class="btn-secondary">NUEVA CUENTA</a>
                </div>
                <?php
                if ($resgetcuestionarios == 0) {
                    echo "<div class='form-label' align='center'>Sin Cuentas para este paciente</div>";
                } else {
                ?>
                    <div class="form-label" align='center'>Mostrando <?php echo $resgetcuestionarios; ?> Cuenta(s) para esta paciente</div>
                    <?php
                    $contadorr = $resgetcuestionarios;
                    while ($datoss = $resultado2->fetch_array()) {
                        $idcirugia = $datoss['id'];
                        $fechacirugia = $datoss['fechacirugia'];
                        $tipodecirugia = $datoss['tipodecirugia'];
                        $fechayabuena = fechaok($fechacirugia);
                        $activo = $datoss['activo'];
                        if ($activo == "s") {
                            $mostraractivo = "Abierta";
                        } else {
                            $mostraractivo = "Cerrada";
                        }
                        echo "<div class='contenedoraca'>";
                        echo "  <div class='tarjeta'>";
                        echo "      <div class='btn'>";
                        echo "          <a href='index.php?acc=vCargosPteSinExp&id=$idcirugia'>$contadorr - Cuenta del $fechayabuena (ID: $idcirugia)</a>";
                        
                        echo "<a href='index.php?acc=vFormModGrupoCuenta&id=$idcirugia'><img src='./assets/images/editmini.png'/></a>";
                        
                                        $revisar = unresmas(mysqli_query($conx,"select count(id) from cargosno2 where cuenta='$idcirugia'"),0); 
                                        $revisar2 = unresmas(mysqli_query($conx,"select count(id) from devolucionesno where cuenta='$idcirugia'"),0); 
                                        $revisar3 = unresmas(mysqli_query($conx,"select count(id) from cargosno3 where cuenta='$idcirugia'"),0);
                                        if ($revisar < 1 && $revisar2 < 1 && $revisar3 < 1) {
                                            if ($user == "drarias" || $user == "gerencia" || $user == "aarias" || $user == "admin") {
                                                echo " <a href='javascript: void(0);' onclick=borrar_cuenta_de_cargos_sin_exp('$contadorr','$idcirugia')>
                                                    <img src='./assets/images/trash.png'/>
                                                </a> ";
                                            }
                                        }
                                        echo <<<botones
                                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Azul1&id=$idcirugia', 'imprdetallefact',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                <img src='./assets/images/printmini.png' border='0'/>
                                            </a>
                                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Roja1&id=$idcirugia', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                <img src='./assets/images/printmini2.png' border='0'/>
                                            </a> 
                                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Verde1&id=$idcirugia', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                <img src='./assets/images/printmini3.png' border='0'/>
                                            </a>
                                        botones;
                                        if($user == "dmendez" || $user == "jmendez"){
                                            echo "$mostraractivo";
                                        }else{
                                            if($activo == "s"){
                                                echo <<<ESTOO
                                                    <a href="index.php?acc=vCambiar_Estado_Cuenta_Sin_Exp&id=$idcirugia&num=$contadorr" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 500 } )" style="color:#000000;"/>$mostraractivo</a>
                                                ESTOO;
                                            }else{
                                                if($user == "drarias" || $user == "gerencia" || $user == "amiranda" || $user == "admin" || $user == "srodriguez" || $user == "aarias"){
                                                    echo <<<ESTOO
                                                        <a href="./views/cargosno/vModEstado.php?id=$idcirugia&num=$contadorr" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 400, objectHeight: 225 } )" style="color:#000000;"/>$mostraractivo</a>
                                                    ESTOO;
                                                }
                
                                            }
                                        }
                        echo "      </div>";
                        echo "  </div>";
                        echo "<div class='form-label'>$tipodecirugia</div>";
                        echo "</div>";
                        $contadorr--;
                    }
                    ?>
                <?php
                }
                ?>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>