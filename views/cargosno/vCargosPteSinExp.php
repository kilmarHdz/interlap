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
    <title>Document</title>
    <script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type="text/javascript" src="./assets/js/cargosno/autoload_cargos.js"></script>
    <script type="text/javascript" src="./assets/js/cargosno/show_insumos_cargos.js"></script>
    <script type="text/javascript" src="./assets/js/cargosno/add_cargosno.js"></script>
    <script type="text/javascript" src="./assets/js/cargosno/borrar_cargosno_cuenta.js"></script>

    <script type="text/javascript" src="./assets/js/cargosno/show_insumos_cargos2.js"></script>
    <script type="text/javascript" src="./assets/js/cargosno/add_cargosno2.js"></script>

    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/cuentasnew.css">
</head>

<body onload="contenido_cuenta_sin_exp('<?php echo $id; ?>', '<?php echo $user; ?>')">
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
                echo <<<SC
                    <script type="text/javascript">
                        hs.graphicsDir = './assets/highslide/graphics/';
                        hs.outlineType = 'rounded-white';
                        hs.wrapperClassName = 'no-footer no-move';
                        hs.allowSizeReduction = false;
                        hs.showCredits = false;
                        hs.preserveContent = false;
                        hs.align = 'center';
                        hs.lang = {closeText: 'CERRAR',loadingText: 'Cargando...'};

                        hs.Expander.prototype.onAfterClose = function() {        
                            contenido_cuenta_sin_exp('$id', '$user');
                        };
                    </script>
                SC;

                if ($numinfo == 0) {
                    echo "<div class='form-label' align='center'>No existe esta Cuenta</div>";
                } else {
                    $nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
                    $edad = calcage($fechanac);

                    if ($edad == 0) {
                        $mostraredad = "Menos de un año";
                    } else {
                        if ($edad < 0) {
                            $mostraredad = "No definida";
                        } else {
                            $mostraredad = $edad . " Años";
                        }
                    }
                    
                    echo <<<CONTENT
                        <div class="contenidoarriba">
                            <div class="barra1">
                    CONTENT;
                                if ($activo == 's') {
                                    echo <<<CONTENT
                                        <div class='barra2'>
                                            <a href="index.php?acc=vDevolucionesCuentaCargosNo&id=$id"  onclick = "return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 900, minHeight: 550 })" />
                                                <b>
                                                    <span style="color:#990000;"><img src='./assets/img/devolucion-de-dinero.png' width='35px'></span>
                                                </b>
                                            </a>
                                            <span class='textoazul'>
                                                <a href="index.php?acc=vVerAbonosCargosNo&id=$id" onclick = "return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 900, minHeight: 550 })" />
                                                    <img src='./assets/img/bolsa-de-dinero.png' width='35px'>
                                                </a>
                                            </span>
                                        </div>
                                    CONTENT;
                                }
                    echo <<<CONTENT
                            </div>
                            <div class="form-title">Cuenta de <b>$nombrepaciente</b></div>
                            <div class="esto">
                                <div class="form-label" align='center'>Cuenta del $fechayabuena</div>
                                    <div class="btns">
                    CONTENT;
                                        if ($activo == 's') {
                                            if ($user == "drarias" || $user == "gerencia" || $user == "amiranda" || $user == "admin" || $user == "srodriguez" || $user == "mmedrano" || $user == "kreyes" || $user == "lsermeno" || $user == "rmajano" || $user == "gzamora" || $user == "jortega" || $user == "rirojas" || $user == "aarias" || $user == "ycruz" || $user == "hmontecinos" || $user == "rurquilla" || $user == "smaria" || $user == "amena" || $user == "kportillo") {
                                                echo <<<CONTENT
                                                    <a href="index.php?acc=vFormAddDescuentosCargosNo&id=$id" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 627, minHeight: 500 })">
                                                        <img src='./assets/images/editmini.png' border='0'>
                                                    </a>
                                                CONTENT;
                                            }
                                        }

                                        if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 15){
                                            echo <<<CONTENT
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Azul1&id=$id', 'imprdetallefact',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                    <img src='./assets/images/printmini.png' border='0'/>
                                                </a>
                                                <a href="views/cargosno/vObtenerExcelCargosNo.php?id=$id" target="_blank" />
                                                    <img src='./assets/images/excel.png' border='0'/>
                                                </a>
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Roja1&id=$id', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                    <img src='./assets/images/printmini2.png' border='0'/>
                                                </a>
                                                <a href="javascript:void(0)" onclick="window.open('index.php?acc=vImprimir_Verde1&id=$id', 'impcuenta',  'width=750,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" />
                                                    <img src='./assets/images/printmini3.png' border='0'/>
                                                </a>
                                            CONTENT;
                                        }
                    echo <<<CONTENT
                                    </div>
                                </div>
                                <div class="sector1">
                                    <div align='center'><b>Contenido de esta cuenta</b></div>
                                    <input type="hidden" id="estaactiva" name="estaactiva" value="$activo">
                                    <div class="action-buttons">
                                        <a href="index.php?acc=vCargosNo&pid=$pid" class="btn-primary">REGRESAR</a>
                                    </div>
                    CONTENT;
                                    if ($activo == 's') {
                                        if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 15) { //Gerencia, Administrador, Coordinador y Botiquín.
                                            echo <<<CONTENT
                                                <div class="contenidobajo" align='center'>
                                                    <label for="cantidad">Medicamento, Insumo o Alimento</label>
                                                    <div class='flex'>
                                                        <select id="cantidad2b" name="cantidad2b" class="form-select small">
                                            CONTENT;
                                                            for ($i = 1; $i <= 20; $i++) {
                                                                echo "<option value='{$i}'>{$i}</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" value="" id="inputString_insumos_cargos2" onkeyup="lookup_insumos_cargos2(this.value);" onblur="fill_insumos_cargos2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_cargos2" style="display: none;">
                                                            <div class="suggestionList" id="autoSuggestionsList_insumos_cargos2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidadd2" name="cantidadd2" value="1" class="form-input small">
                                                        <input type="text" size="30" value="" id="inputString_equipo_cargos2" onkeyup="lookup_equipo_cargos2(this.value);" onblur="fill_equipo_cargos2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_equipo_cargos2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidad3b" name="cantidad3b" value="1" class="form-input small">
                                                        <select id="area2" name="area2" class="form-input medium">
                                            CONTENT;
                                                            $resultado1b = $obj->ObtenerAreaInsumosDependientes($conx);
                                                            while ($data1b = $resultado1b->fetch_array()) {
                                                                $id_area = $data1b['id'];
                                                                $nombre_area = $data1b['area'];

                                                                echo "<option value='$id_area'>$nombre_area</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" id="inputString_insumos_pres_exp2" onkeyup="lookup_insumos_pres_exp2(this.value);" onblur="fill_insumos_pres_exp2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                    <input type="hidden" name="user" id="user" value="$user">
                                                </div>
                                            CONTENT;
                                        }else if($rol == 3){ //Enfermería.
                                            echo <<<CONTENT
                                                <div class="contenidobajo" align='center'>
                                                    <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidadd2" name="cantidadd2" value="1" class="form-input small">
                                                        <input type="text" size="30" value="" id="inputString_equipo_cargos2" onkeyup="lookup_equipo_cargos2(this.value);" onblur="fill_equipo_cargos2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_equipo_cargos2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidad3b" name="cantidad3b" value="1" class="form-input small">
                                                        <select id="area2" name="area2" class="form-input medium">
                                            CONTENT;
                                                            $resultado1b = $obj->ObtenerAreaInsumosDependientes2($conx);
                                                            while ($data1b = $resultado1b->fetch_array()) {
                                                                $id_area = $data1b['id'];
                                                                $nombre_area = $data1b['area'];

                                                                echo "<option value='$id_area'>$nombre_area</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" id="inputString_insumos_pres_exp2" onkeyup="lookup_insumos_pres_exp2(this.value);" onblur="fill_insumos_pres_exp2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                    <input type="hidden" name="user" id="user" value="$user">
                                                </div>
                                            CONTENT;
                                        }else if($rol == 11){ //Secretarial.
                                            echo <<<CONTENT
                                                <div class="contenidobajo" align='center'>
                                                    <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidadd2" name="cantidadd2" value="1" class="form-input small">
                                                        <input type="text" size="30" value="" id="inputString_equipo_cargos2" onkeyup="lookup_equipo_cargos2(this.value);" onblur="fill_equipo_cargos2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_equipo_cargos2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidad3b" name="cantidad3b" value="1" class="form-input small">
                                                        <select id="area2" name="area2" class="form-input medium">
                                            CONTENT;
                                                            $resultado1b = $obj->ObtenerAreaInsumosDependientes3($conx);
                                                            while ($data1b = $resultado1b->fetch_array()) {
                                                                $id_area = $data1b['id'];
                                                                $nombre_area = $data1b['area'];

                                                                echo "<option value='$id_area'>$nombre_area</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" id="inputString_insumos_pres_exp2" onkeyup="lookup_insumos_pres_exp2(this.value);" onblur="fill_insumos_pres_exp2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                    <input type="hidden" name="user" id="user" value="$user">
                                                </div>
                                            CONTENT;
                                        }else if($rol == 4){ //Laboratorio.
                                            echo <<<CONTENT
                                                <div class="contenidobajo" align='center'>
                                                    <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidadd2" name="cantidadd2" value="1" class="form-input small">
                                                        <input type="text" size="30" value="" id="inputString_equipo_cargos2" onkeyup="lookup_equipo_cargos2(this.value);" onblur="fill_equipo_cargos2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_equipo_cargos2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidad3b" name="cantidad3b" value="1" class="form-input small">
                                                        <select id="area2" name="area2" class="form-input medium">
                                            CONTENT;
                                                            $resultado1b = $obj->ObtenerAreaInsumosDependientes4($conx);
                                                            while ($data1b = $resultado1b->fetch_array()) {
                                                                $id_area = $data1b['id'];
                                                                $nombre_area = $data1b['area'];

                                                                echo "<option value='$id_area'>$nombre_area</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" id="inputString_insumos_pres_exp2" onkeyup="lookup_insumos_pres_exp2(this.value);" onblur="fill_insumos_pres_exp2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                    <input type="hidden" name="user" id="user" value="$user">
                                                </div>
                                            CONTENT;
                                        }else if($rol == 14){ //Rayos X.
                                            echo <<<CONTENT
                                                <div class="contenidobajo" align='center'>
                                                    <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidadd2" name="cantidadd2" value="1" class="form-input small">
                                                        <input type="text" size="30" value="" id="inputString_equipo_cargos2" onkeyup="lookup_equipo_cargos2(this.value);" onblur="fill_equipo_cargos2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_equipo_cargos2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidad3b" name="cantidad3b" value="1" class="form-input small">
                                                        <select id="area2" name="area2" class="form-input medium">
                                            CONTENT;
                                                            $resultado1b = $obj->ObtenerAreaInsumosDependientes5($conx);
                                                            while ($data1b = $resultado1b->fetch_array()) {
                                                                $id_area = $data1b['id'];
                                                                $nombre_area = $data1b['area'];

                                                                echo "<option value='$id_area'>$nombre_area</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" id="inputString_insumos_pres_exp2" onkeyup="lookup_insumos_pres_exp2(this.value);" onblur="fill_insumos_pres_exp2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                    <input type="hidden" name="user" id="user" value="$user">
                                                </div>
                                            CONTENT;
                                        }else if($rol == 16){ //Limpieza.
                                            echo <<<CONTENT
                                                <div class="contenidobajo" align='center'>
                                                    <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                    <div class="flex">
                                                        <input type="text" size="2" id="cantidad3b" name="cantidad3b" value="1" class="form-input small">
                                                        <select id="area2" name="area2" class="form-input medium">
                                            CONTENT;
                                                            $resultado1b = $obj->ObtenerAreaInsumosDependientes6($conx);
                                                            while ($data1b = $resultado1b->fetch_array()) {
                                                                $id_area = $data1b['id'];
                                                                $nombre_area = $data1b['area'];

                                                                echo "<option value='$id_area'>$nombre_area</option>";
                                                            }
                                            echo <<<CONTENT
                                                        </select>
                                                        <input type="text" size="30" id="inputString_insumos_pres_exp2" onkeyup="lookup_insumos_pres_exp2(this.value);" onblur="fill_insumos_pres_exp2();" class="form-input">
                                                    </div>
                                                    <div class="prueba">
                                                        <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp2" style="display: none;">
                                                            <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp2">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                    <input type="hidden" name="user" id="user" value="$user">
                                                </div>
                                            CONTENT;
                                        }else{ //El resto de roles.

                                        }
                                    }
                    echo <<<CONTENT
                                    <br />
                                    <div id="ticketactualdiv" class="pedido"></div>
                                </div>
                    CONTENT;

                                if ($activo == 's') {
                                    if ($rol == 1 || $rol == 2 || $rol == 9 || $rol == 15) { //Gerencia, Administrador, Coordinador y Botiquín.
                                        echo <<<CONTENT
                                            <div class="contenidobajo" align='center'>
                                                <label for="cantidad">Medicamento, Insumo o Alimento</label>
                                                <div class='flex'>
                                                    <select id="cantidad" name="cantidad" class="form-select small">
                                        CONTENT;
                                                        for ($i = 1; $i <= 20; $i++) {
                                                            echo "<option value='{$i}'>{$i}</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" value="" id="inputString_insumos_cargos" onkeyup="lookup_insumos_cargos(this.value);" onblur="fill_insumos_cargos();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_cargos" style="display: none;">
                                                        <div class="suggestionList" id="autoSuggestionsList_insumos_cargos">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>

                                                <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidadd" name="cantidadd" value="1" class="form-input small">
                                                    <input type="text" size="30" value="" id="inputString_equipo_cargos" onkeyup="lookup_equipo_cargos(this.value);" onblur="fill_equipo_cargos();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_equipo_cargos" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>

                                                <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidad3" name="cantidad3" value="1" class="form-input small">
                                                    <select id="area" name="area" class="form-input medium">
                                        CONTENT;
                                                        $resultado1 = $obj->ObtenerAreaInsumosDependientes($conx);
                                                        while ($data1 = $resultado1->fetch_array()) {
                                                            $id_area = $data1['id'];
                                                            $nombre_area = $data1['area'];

                                                            echo "<option value='$id_area'>$nombre_area</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" id="inputString_insumos_pres_exp" onkeyup="lookup_insumos_pres_exp(this.value);" onblur="fill_insumos_pres_exp();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                <input type="hidden" name="user" id="user" value="$user">
                                            </div>
                                        CONTENT;
                                    }else if($rol == 3){ //Enfermería.
                                        echo <<<CONTENT
                                            <div class="contenidobajo" align='center'>
                                                <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidadd" name="cantidadd" value="1" class="form-input small">
                                                    <input type="text" size="30" value="" id="inputString_equipo_cargos" onkeyup="lookup_equipo_cargos(this.value);" onblur="fill_equipo_cargos();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_equipo_cargos" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>

                                                <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidad3" name="cantidad3" value="1" class="form-input small">
                                                    <select id="area" name="area" class="form-input medium">
                                        CONTENT;
                                                        $resultado1 = $obj->ObtenerAreaInsumosDependientes2($conx);
                                                        while ($data1 = $resultado1->fetch_array()) {
                                                            $id_area = $data1['id'];
                                                            $nombre_area = $data1['area'];

                                                            echo "<option value='$id_area'>$nombre_area</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" id="inputString_insumos_pres_exp" onkeyup="lookup_insumos_pres_exp(this.value);" onblur="fill_insumos_pres_exp();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                <input type="hidden" name="user" id="user" value="$user">
                                            </div>
                                        CONTENT;
                                    }else if($rol == 11){ //Secretarial.
                                        echo <<<CONTENT
                                            <div class="contenidobajo" align='center'>
                                                <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidadd" name="cantidadd" value="1" class="form-input small">
                                                    <input type="text" size="30" value="" id="inputString_equipo_cargos" onkeyup="lookup_equipo_cargos(this.value);" onblur="fill_equipo_cargos();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_equipo_cargos" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>

                                                <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidad3" name="cantidad3" value="1" class="form-input small">
                                                    <select id="area" name="area" class="form-input medium">
                                        CONTENT;
                                                        $resultado1 = $obj->ObtenerAreaInsumosDependientes3($conx);
                                                        while ($data1 = $resultado1->fetch_array()) {
                                                            $id_area = $data1['id'];
                                                            $nombre_area = $data1['area'];

                                                            echo "<option value='$id_area'>$nombre_area</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" id="inputString_insumos_pres_exp" onkeyup="lookup_insumos_pres_exp(this.value);" onblur="fill_insumos_pres_exp();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                <input type="hidden" name="user" id="user" value="$user">
                                            </div>
                                        CONTENT;
                                    }else if($rol == 4){ //Laboratorio.
                                        echo <<<CONTENT
                                            <div class="contenidobajo" align='center'>
                                                <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidadd" name="cantidadd" value="1" class="form-input small">
                                                    <input type="text" size="30" value="" id="inputString_equipo_cargos" onkeyup="lookup_equipo_cargos(this.value);" onblur="fill_equipo_cargos();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_equipo_cargos" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>

                                                <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidad3" name="cantidad3" value="1" class="form-input small">
                                                    <select id="area" name="area" class="form-input medium">
                                        CONTENT;
                                                        $resultado1 = $obj->ObtenerAreaInsumosDependientes4($conx);
                                                        while ($data1 = $resultado1->fetch_array()) {
                                                            $id_area = $data1['id'];
                                                            $nombre_area = $data1['area'];

                                                            echo "<option value='$id_area'>$nombre_area</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" id="inputString_insumos_pres_exp" onkeyup="lookup_insumos_pres_exp(this.value);" onblur="fill_insumos_pres_exp();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                <input type="hidden" name="user" id="user" value="$user">
                                            </div>
                                        CONTENT;
                                    }else if($rol == 14){ //Rayos X.
                                        echo <<<CONTENT
                                            <div class="contenidobajo" align='center'>
                                                <label for="cantidadd" class="form-label">Renta de equipo, Servicio o Exámen:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidadd" name="cantidadd" value="1" class="form-input small">
                                                    <input type="text" size="30" value="" id="inputString_equipo_cargos" onkeyup="lookup_equipo_cargos(this.value);" onblur="fill_equipo_cargos();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_equipo_cargos" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_equipo_cargos">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>

                                                <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidad3" name="cantidad3" value="1" class="form-input small">
                                                    <select id="area" name="area" class="form-input medium">
                                        CONTENT;
                                                        $resultado1 = $obj->ObtenerAreaInsumosDependientes5($conx);
                                                        while ($data1 = $resultado1->fetch_array()) {
                                                            $id_area = $data1['id'];
                                                            $nombre_area = $data1['area'];

                                                            echo "<option value='$id_area'>$nombre_area</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" id="inputString_insumos_pres_exp" onkeyup="lookup_insumos_pres_exp(this.value);" onblur="fill_insumos_pres_exp();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                <input type="hidden" name="user" id="user" value="$user">
                                            </div>
                                        CONTENT;
                                    }else if($rol == 16){ //Limpieza.
                                        echo <<<CONTENT
                                            <div class="contenidobajo" align='center'>
                                                <label for="cantidadd" class="form-label">Insumos para Prestación de Servicios:</label>
                                                <div class="flex">
                                                    <input type="text" size="2" id="cantidad3" name="cantidad3" value="1" class="form-input small">
                                                    <select id="area" name="area" class="form-input medium">
                                        CONTENT;
                                                        $resultado1 = $obj->ObtenerAreaInsumosDependientes6($conx);
                                                        while ($data1 = $resultado1->fetch_array()) {
                                                            $id_area = $data1['id'];
                                                            $nombre_area = $data1['area'];

                                                            echo "<option value='$id_area'>$nombre_area</option>";
                                                        }
                                        echo <<<CONTENT
                                                    </select>
                                                    <input type="text" size="30" id="inputString_insumos_pres_exp" onkeyup="lookup_insumos_pres_exp(this.value);" onblur="fill_insumos_pres_exp();" class="form-input">
                                                </div>
                                                <div class="prueba">
                                                    <div class="suggestionsBoxx" id="suggestions_insumos_pres_exp" style="display: none;">
                                                        <div class="suggestionListt" id="autoSuggestionsList_insumos_pres_exp">
                                                            &nbsp;
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <input type="hidden" name="cuenta" id="cuenta" value="$id">
                                                <input type="hidden" name="user" id="user" value="$user">
                                            </div>
                                        CONTENT;
                                    }else{ //El resto de roles.

                                    }

                                    $contadorr = 0;
                                    echo <<<ESTOO
                                        <div class='action-buttons'>
                                            <a href="index.php?acc=vCambiar_Estado_Cuenta_Sin_Exp&id=$id&num=$contadorr" class="btn-secondary" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 700, objectHeight: 400 } )" style="color:#FFFFF;"/>CERRAR CUENTA</a>
                                        </div><br />
                                    ESTOO;
                                }

                            echo "</div>";
                }
            ?>
        </div>
    </div>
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
</body>
</html>