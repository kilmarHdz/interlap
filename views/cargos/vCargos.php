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
    <script type="text/javascript" src="./assets/js/cargos/borrar_cuenta_cargos_exp.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/cargosnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <?php
                $pid = $_GET['pid'];
                $nombre_paciente = $obj->ObtenerPacienteExpID($conx, $pid);
                while ($datoss = $nombre_paciente->fetch_array()) {
                    $nombre1 = $datoss['nombre1'];
                    $nombre2 = $datoss['nombre2'];

                    $apellido1 = $datoss['apellido1'];
                    $apellido2 = $datoss['apellido2'];
                }
                ?>
                <div class="form-title">Cargos de <b><?php echo "$nombre1 $apellido1"; ?></b></div>
                <div class="action-buttons">
                    <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                    <a href='index.php?acc=vFormAddGrupoCuentaPTE&pid=<?php echo $pid ?>' class="btn-secondary">CREAR CUENTA</a>
                </div>
                <?php if ($resgetcuestionarios == 0) { ?>
                    <div class="form-title">Sin Cuentas para este paciente</div>
                <?php } else {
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
                        $activo2 = $activo == 's' ? 'Abierta' : 'Cerrada';
                        echo '<div class="contenedoraca">';
                        echo '<div class="tarjeta">';
                        echo '  <div class="btn">';
                        echo "      <a href='index.php?acc=vCargosPteExp&id=$idcirugia'>$contadorr - Cuenta del $fechayabuena (ID: $idcirugia)</a>";
                        echo '  </div>';
                        echo '  <div class="btn">';
                        echo "      <a href='index.php?acc=vFormModGrupoCuentaPTE&id=$idcirugia'><img src='./assets/images/editmini.png'/></a>";
                        $revisar = unresmas(mysqli_query($conx, "select count(id) from cargos2 where cuenta='$idcirugia'"), 0);
                        $revisar2 = unresmas(mysqli_query($conx, "select count(id) from devoluciones where cuenta='$idcirugia'"), 0);
                        $revisar3 = unresmas(mysqli_query($conx, "select count(id) from cargos3 where cuenta='$idcirugia'"), 0);
                        if ($revisar < 1 && $revisar2 < 1 && $revisar3 < 1) {
                            if ($user == "drarias" || $user == "gerencia" || $user == "aarias" || $user == "admin") {
                                echo " <a href='javascript: void(0);' onclick=borrar_cuenta_de_cargos_exp('$contadorr','$idcirugia')>
                                    <img src='./assets/images/trash.png'/>
                                </a> ";
                            }
                        }
                        echo <<<botones
                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Azul2&id=$idcirugia', 'imprdetallefact',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                <img src='./assets/images/printmini.png' border='0'/>
                            </a>
                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Roja2&id=$idcirugia', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                <img src='./assets/images/printmini2.png' border='0'/>
                            </a>
                            <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Verde2&id=$idcirugia', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                <img src='./assets/images/printmini3.png' border='0'/>
                            </a> 
                        botones;
                        if ($user == "dmendez" || $user == "jmendez") {
                            echo $activo2;
                        } else {
                            if ($activo == "s") {
                                echo <<<botones2
                                    <a href="index.php?acc=vCambiar_Estado_Cuenta_Exp&id=$idcirugia&num=$contadorr" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })" style="color:#000000;"/>
                                        $activo2
                                    </a>
                                botones2;
                            } else {
                                if ($user == "drarias" || $user == "gerencia" || $user == "amiranda" || $user == "admin" || $user == "srodriguez" || $user == "aarias") {
                                    echo <<<botones3
                                        <a href="./views/cargos/vModEstado.php?id=$idcirugia&num=$contadorr" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 850, minHeight: 500 })" style="color:#000000;"/>
                                            $activo2
                                        </a>
                                    botones3;
                                }
                            }
                        }
                        echo '  </div>';
                        echo '</div>';
                        echo "<div class='form-label'>$tipodecirugia</div>";
                        echo '</div>';
                        $contadorr--;
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>
<script>
    // Función para abrir un iframe responsivo con highslide
    function openResponsiveHighslide(element, options) {
        // Calcular tamaño basado en la ventana actual
        const screenWidth = window.innerWidth;
        const screenHeight = window.innerHeight;

        // Ajustar el tamaño a porcentajes de la pantalla
        const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
        const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

        // Abrir el iframe con los nuevos valores
        return hs.htmlExpand(element, {
            objectType: options.objectType || 'iframe',
            width: width,
            height: height
        });
    }
</script>

</html>