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
<link rel="stylesheet" href="assets/css/rotativos/ver.css">
<link rel="stylesheet" href="assets/css/registro-caja/entregar_hono_medicos.css">
<!-- js -->


<div id="dvrightpanel">
    <div class="tituloverde" align="center">Datos del Emisor de Facturas</div><br /><br />

    <div align="center" class="recuadrogris">
        <?php
            if($resdatos == 0){
                echo "<a href='index.php?acc=vFormAddEmisorFacturas' class='new_btn_principal' />Agregar Datos</a><br /><br /><br /><br />";
                echo "No hay datos del emisor de facturas registrados.";
            }else{
                echo <<<CONTENT
                    <table border='0' cellpadding='0' cellspacing='0'>
                        <tr>
                            <td width='200' align='center'><b>Campo</b></td>
                            <td width='400' align='center'><b>Contenido</b></td>
                        </tr>
                        <tr>
                CONTENT;
                            while($datos = $resultado->fetch_array()){
                                $id = $datos['id'];
                                $nombre = $datos['nombre'];
                                $nit = $datos['nit'];
                                $nrc = $datos['nrc'];
                                $codigo_actividad = $datos['codigo_actividad'];
                                $descripcion_actividad = $datos['descripcion_actividad'];
                                $telefono = $datos['telefono'];
                                $correo = $datos['correo'];
                                $nombre_comercial = $datos['nombre_comercial'];
                                $tipo_establecimiento = $datos['tipo_establecimiento'];
                                $complemento = $datos['complemento'];
                                $departamento = $datos['departamento'];
                                $municipio = $datos['municipio'];
                                $codigo_est_mh = $datos['codigo_est_mh'];
                                $codigo_est = $datos['codigo_est'];
                                $codigo_punto_venta_mh = $datos['codigo_punto_venta_mh'];
                                $codigo_punto_venta = $datos['codigo_punto_venta'];

                                if($codigo_est_mh == 0){
                                    $codigo_est_mh = "-";
                                }

                                if($codigo_est == 0){
                                    $codigo_est = "-";
                                }

                                if($codigo_punto_venta_mh == 0){
                                    $codigo_punto_venta_mh = "-";
                                }

                                if($codigo_punto_venta == 0){
                                    $codigo_punto_venta = "-";
                                }

                                $resultado2 = $obj->ObtenerTipoEstablecimientoCodigo($conx, $tipo_establecimiento);
                                while ($data2 = $resultado2->fetch_array()) {
                                    $nombre_establecimiento = $data2['nombre'];
                                }

                                $resultado3 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                                while ($data3 = $resultado3->fetch_array()) {
                                    $id_depto = $data3['id'];
                                    $nombre_depto = $data3['nombre'];
                                }

                                $resultado4 = $obj->ObtenerMunicipiosDteCodigo($conx, $municipio, $id_depto);
                                while ($data4 = $resultado4->fetch_array()) {
                                    $nombre_muni = $data4['nombre'];
                                }

                                echo "<tr>";
                                    echo "<td class='establa'>Nombre:</td>";
                                    echo "<td class='establa'>$nombre</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>NIT:</td>";
                                    echo "<td class='establa'>$nit</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>NRC:</td>";
                                    echo "<td class='establa'>$nrc</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Código de Actividad:</td>";
                                    echo "<td class='establa'>$codigo_actividad</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Descripción de Actividad:</td>";
                                    echo "<td class='establa'>$descripcion_actividad</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Telefono:</td>";
                                    echo "<td class='establa'>$telefono</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Correo:</td>";
                                    echo "<td class='establa'>$correo</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Nombre Comercial:</td>";
                                    echo "<td class='establa'>$nombre_comercial</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Tipo de Establecimiento:</td>";
                                    echo "<td class='establa'>$nombre_establecimiento</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Dirección:</td>";
                                    echo "<td class='establa'>$complemento</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Departamento:</td>";
                                    echo "<td class='establa'>$nombre_depto</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Municipio:</td>";
                                    echo "<td class='establa'>$nombre_muni</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Código Establecimiento MH:</td>";
                                    echo "<td class='establa'>$codigo_est_mh</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Código Establecimiento:</td>";
                                    echo "<td class='establa'>$codigo_est</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Código punto de venta MH:</td>";
                                    echo "<td class='establa'>$codigo_punto_venta_mh</td>";
                                echo "</tr>";
                                echo "<tr>";
                                    echo "<td class='establa'>Código punto de venta:</td>";
                                    echo "<td class='establa'>$codigo_punto_venta</td>";
                                echo "</tr>";
                            }
                echo <<<CONTENT
                        </tr>
                    </table><br />
                    <a href="index.php?acc=vFormModEmisorFacturas&id=$id" class="new_btn_principal" />Modificar Emisor</a><br /><br />
                CONTENT;
            }
        ?>
    </div>
</div>