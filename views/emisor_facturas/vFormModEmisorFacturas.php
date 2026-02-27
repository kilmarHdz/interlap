<?php
    // Verifica si la variable de sesión está definida

use PhpOffice\PhpSpreadsheet\Writer\Ods\Content;

    if (!isset($_SESSION['vsUser'])) {
        // Muestra un script para redirigir mediante JavaScript
        echo '<script type="text/javascript">
            window.location.href = "../../index.php?acc=vlogin"; 
        </script>';
        exit; // Detiene la ejecución
    }
?>
<!-- css -->
<link rel="stylesheet" href="assets/css/emisor_facturas/emisor_facturas.css">
<link rel="stylesheet" href="assets/css/registro-caja/entregar_hono_medicos.css">
<!-- js -->
<script type="text/javascript" src="assets/js/emisor_facturas/emisor_facturas.js"></script>
<script type="text/javascript" src="assets/js/emisor_facturas/mod_emisor_facturas.js"></script>

<body onload="domunicipios();">
    <div id="dvrightpanel">
        <div class="tituloverde" align="center">Modificar Emisor de Facturas</div><br /><br />

        <div align="center" class="recuadrogris">
            <?php
                $tipoestablecimiento = "<select name='tipo_establecimiento' id='tipo_establecimiento'>";
                
                for($i=0;$i<count($array_codigo);$i++){
                    if($tipo_establecimiento == $array_codigo[$i]){
                        $tipoestablecimiento = $tipoestablecimiento."<option value='".$array_codigo[$i]."' selected>".$array_nombre[$i]."</option>";
                    }else{
                        $tipoestablecimiento = $tipoestablecimiento."<option value='".$array_codigo[$i]."'>".$array_nombre[$i]."</option>";
                    }
                }
                
                $tipoestablecimiento = $tipoestablecimiento."</select>";

                $departamentos = "<select name='departamento' id='departamento' onchange='domunicipios();'>";
                
                for($i=0;$i<count($array_codigo_depto);$i++){
                    if($departamento == $array_codigo_depto[$i]){
                        $departamentos = $departamentos."<option value='".$array_codigo_depto[$i]."' selected>".$array_nombre_depto[$i]."</option>";
                    }else{
                        $departamentos = $departamentos."<option value='".$array_codigo_depto[$i]."'>".$array_nombre_depto[$i]."</option>";
                    }
                }
                
                $departamentos = $departamentos."</select>";

                echo <<<CONTENT
                    <a href="index.php?acc=vEmisorFact" class="new_btn_principal" />Regresar</a><br /><br /><br />

                    <table border='0' cellpadding='0' cellspacing='0' class="tabla_emisor">
                        <tr>
                            <td align='center' class="td_title">Nombre:</td>
                            <td align='center' class="td_content">
                                <input id="nombre" name="nombre" size="40" value="$nombre" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">NIT:</td>
                            <td align='center' class="td_content">
                                <input id="nit" name="nit" value="$nit" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">NRC:</td>
                            <td align='center' class="td_content">
                                <input id="nrc" name="nrc" value="$nrc" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Código de Actividad:</td>
                            <td align='center' class="td_content">
                                <input id="cod_actividad" name="cod_actividad" value="$codigo_actividad" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Descripción de Actividad:</td>
                            <td align='center' class="td_content">
                                <textarea id="descripcion_act" name="descripcion_act" style="width: 310px; height: 60px; resize: none;">$descripcion_actividad</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Telefono:</td>
                            <td align='center' class="td_content">
                                <input id="telefono" name="telefono" value="$telefono" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Correo:</td>
                            <td align='center' class="td_content">
                                <input id="correo" name="correo" value="$correo" size="40" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Nombre Comercial:</td>
                            <td align='center' class="td_content">
                                <input id="nombre_comercial" name="nombre_comercial" value="$nombre_comercial" size="40" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Tipo de Establecimiento:</td>
                            <td align='center' class="td_content">
                                $tipoestablecimiento
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Dirección:</td>
                            <td align='center' class="td_content">
                                <textarea id="direccion" name="direccion" style="width: 310px; height: 40px; resize: none;">$complemento</textarea>
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Departamento:</td>
                            <td align='center' class="td_content">
                                $departamentos
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">
                                <div id="divmunicipio" style='display: none;'>
                                    Municipio:
                                </div>
                            </td>
                            <td align='center' class="td_content">
                                
                CONTENT;
                                echo "<div id='ahuachapan' style='display: none;'>";
                                    echo "<select name='municipio1' id='municipio1'>";
                                        echo "<option value=''></option>";
                                        $resultado3 = $obj->ObtenerMunicipiosDte($conx, 1);
                                        while ($datos3 = $resultado3->fetch_array()) {
                                            $codigo = $datos3['codigo'];
                                            $nombre = $datos3['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "01")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='santaana' style='display: none;'>";
                                    echo "<select name='municipio2' id='municipio2'>";
                                        echo "<option value=''></option>";
                                        $resultado4 = $obj->ObtenerMunicipiosDte($conx, 2);
                                        while ($datos4 = $resultado4->fetch_array()) {
                                            $codigo = $datos4['codigo'];
                                            $nombre = $datos4['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "02")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sonsonate' style='display: none;'>";
                                    echo "<select name='municipio3' id='municipio3'>";
                                        echo "<option value=''></option>";
                                        $resultado5 = $obj->ObtenerMunicipiosDte($conx, 3);
                                        while ($datos5 = $resultado5->fetch_array()) {
                                            $codigo = $datos5['codigo'];
                                            $nombre = $datos5['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "03")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='chalatenango' style='display: none;'>";
                                    echo "<select name='municipio4' id='municipio4'>";
                                        echo "<option value=''></option>";
                                        $resultado6 = $obj->ObtenerMunicipiosDte($conx, 4);
                                        while ($datos6 = $resultado6->fetch_array()) {
                                            $codigo = $datos6['codigo'];
                                            $nombre = $datos6['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "04")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='lalibertad' style='display: none;'>";
                                    echo "<select name='municipio5' id='municipio5'>";
                                        echo "<option value=''></option>";
                                        $resultado7 = $obj->ObtenerMunicipiosDte($conx, 5);
                                        while ($datos7 = $resultado7->fetch_array()) {
                                            $codigo = $datos7['codigo'];
                                            $nombre = $datos7['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "05")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sansalvador' style='display: none;'>";
                                    echo "<select name='municipio6' id='municipio6'>";
                                        echo "<option value=''></option>";
                                        $resultado8 = $obj->ObtenerMunicipiosDte($conx, 6);
                                        while ($datos8 = $resultado8->fetch_array()) {
                                            $codigo = $datos8['codigo'];
                                            $nombre = $datos8['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "06")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='cuscatlan' style='display: none;'>";
                                    echo "<select name='municipio7' id='municipio7'>";
                                        echo "<option value=''></option>";
                                        $resultado9 = $obj->ObtenerMunicipiosDte($conx, 7);
                                        while ($datos9 = $resultado9->fetch_array()) {
                                            $codigo = $datos9['codigo'];
                                            $nombre = $datos9['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "07")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='lapaz' style='display: none;'>";
                                    echo "<select name='municipio8' id='municipio8'>";
                                        echo "<option value=''></option>";
                                        $resultado10 = $obj->ObtenerMunicipiosDte($conx, 8);
                                        while ($datos10 = $resultado10->fetch_array()) {
                                            $codigo = $datos10['codigo'];
                                            $nombre = $datos10['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "08")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='cabanas' style='display: none;'>";
                                    echo "<select name='municipio9' id='municipio9'>";
                                        echo "<option value=''></option>";
                                        $resultado11 = $obj->ObtenerMunicipiosDte($conx, 9);
                                        while ($datos11 = $resultado11->fetch_array()) {
                                            $codigo = $datos11['codigo'];
                                            $nombre = $datos11['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "09")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sanvicente' style='display: none;'>";
                                    echo "<select name='municipio10' id='municipio10'>";
                                        echo "<option value=''></option>";
                                        $resultado12 = $obj->ObtenerMunicipiosDte($conx, 10);
                                        while ($datos12 = $resultado12->fetch_array()) {
                                            $codigo = $datos12['codigo'];
                                            $nombre = $datos12['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "10")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='usulutan' style='display: none;'>";
                                    echo "<select name='municipio11' id='municipio11'>";
                                        echo "<option value=''></option>";
                                        $resultado13 = $obj->ObtenerMunicipiosDte($conx, 11);
                                        while ($datos13 = $resultado13->fetch_array()) {
                                            $codigo = $datos13['codigo'];
                                            $nombre = $datos13['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "11")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='sanmiguel' style='display: none;'>";
                                    echo "<select name='municipio12' id='municipio12'>";
                                        echo "<option value=''></option>";
                                        $resultado3 = $obj->ObtenerMunicipiosDte($conx, 12);
                                        while ($datos3 = $resultado3->fetch_array()) {
                                            $codigo = $datos3['codigo'];
                                            $nombre = $datos3['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "12")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='morazan' style='display: none;'>";
                                    echo "<select name='municipio13' id='municipio13'>";
                                        echo "<option value=''></option>";
                                        $resultado3 = $obj->ObtenerMunicipiosDte($conx, 13);
                                        while ($datos3 = $resultado3->fetch_array()) {
                                            $codigo = $datos3['codigo'];
                                            $nombre = $datos3['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "13")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";

                                echo "<div id='launion' style='display: none;'>";
                                    echo "<select name='municipio14' id='municipio14'>";
                                        echo "<option value=''></option>";
                                        $resultado3 = $obj->ObtenerMunicipiosDte($conx, 14);
                                        while ($datos3 = $resultado3->fetch_array()) {
                                            $codigo = $datos3['codigo'];
                                            $nombre = $datos3['nombre'];

                                            if(($codigo == $municipio) && ($departamento == "14")){
                                                echo "<option value='".$codigo."' selected>".$nombre."</option>";
                                            }else{
                                                echo "<option value='".$codigo."'>".$nombre."</option>";
                                            }
                                        }
                                    echo "</select>";
                                echo "</div>";
                echo <<<CONTENT
                                
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Código Establecimiento MH:</td>
                            <td align='center' class="td_content">
                                <input id="cod_est_mh" name="cod_est_mh" value="$codigo_est_mh" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Código Establecimiento:</td>
                            <td align='center' class="td_content">
                                <input id="cod_est" name="cod_est" value="$codigo_est" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Código punto de venta MH:</td>
                            <td align='center' class="td_content">
                                <input id="cod_punto_venta_mh" name="cod_punto_venta_mh" value="$codigo_punto_venta_mh" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' class="td_title">Código punto de venta:</td>
                            <td align='center' class="td_content">
                                <input id="cod_punto_venta" name="cod_punto_venta" value="$codigo_punto_venta" />
                            </td>
                        </tr>
                        <tr>
                            <td align='center' colspan="2">
                            <input type="hidden" id="id_emisor" name="id_emisor" value="$id" />
                                <input type='button' name='botonemisor' id='botonemisor' value='Modificar Datos' class='new_btn_principal' onclick='domodemisorfact();'>
                            </td>
                        </tr>
                    </table><br />
                    <div id="divmessage"></div>
                CONTENT;
            ?>
        </div>
    </div>
</body>