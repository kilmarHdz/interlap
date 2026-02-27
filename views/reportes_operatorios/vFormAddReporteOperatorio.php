<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>INTERLAP | Agregar Reporte Operatorio</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/reportes_operatorios/addnew.css">
</head>

<body>
    <div class="contenedor">
        <?php
        $pid = $_GET['pid'];
        ?>

        <?php
        if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {

            date_default_timezone_set('America/El_Salvador');
            $fecha_actual = date('Y-m-d');
            $fecha_un_dia_antes = date('Y-m-d', strtotime($fecha_actual . ' -3 day'));
            $registros_pruebas = $obj->obtenerCirugiasPorPaciente($conx, $pid, $fecha_un_dia_antes, $fecha_actual);
            while ($info = $resultado1->fetch_array()) {
                $nombre1 = $info['nombre1'];
                $nombre2 = $info['nombre2'];
                $apellido1 = $info['apellido1'];
                $apellido2 = $info['apellido2'];
                $fechanac = $info['fechanac'];
                $sistemanum = $info['sistemanum'];
                $estaturacm0 = $info['estaturacm0'];
                $pesoactuallbs0 = $info['pesoactuallbs0'];
                $estaturapies = $info['estaturapies'];
                $estaturapulgadas = $info['estaturapulgadas'];
                $pesoactuallbs = $info['pesoactuallbs'];
                $estaturacm = $info['estaturacm'];
                $pesoactualkg = $info['pesoactualkg'];
                $pesoideal = $info['pesoideal'];
                $porcentajedegrasa = $info['porcentajedegrasa'];
                $nuevocuestionarioid = $info['nuevocuestionarioid'];
            }
            $edad = calcage($fechanac);
            if ($edad == 0) {
                $mostraredad = "Menos de 1 año";
            } else {
                if ($edad < 0) {
                    $mostraredad = "No def.";
                } else {
                    $mostraredad = $edad . " Años";
                }
            }
            echo "<div class='form-title'>Agregar Reporte Operatorio - Cirugía <b>$nombre1 $nombre2 $apellido1 $apellido2 - $mostraredad</b></div>";
            echo <<<btn
            <div class="action-buttons">
                <a href="index.php?acc=vReportes_Operatorios&pid=$pid" class="btn-primary">Regresar</a>
            </div>
            btn;
            // crear array, y guardar las cirugias en el
            $cirugias = array();
            while ($data_prueba = $registros_pruebas->fetch_array()) {
                $cirugias[] = $data_prueba;
            }
            $num_cirugias = count($cirugias);
            echo "<label>Seleccione la cirugía:</label>";
            echo "<select name='cirugia_seleccionada' id='cirugia_seleccionada' class='form-select'>";
            echo "<option value=''>-- Seleccione una cirugía --</option>";
            foreach ($cirugias as $data_prueba) {
                $id_cirugia = $data_prueba['id'];
                $tipodecirugia = $data_prueba['tipodecirugia'];
                $nombre_especifico = $data_prueba['nombre_especifico'];
                $fechacirugia = $data_prueba['fechacirugia'];
                $selected = ($num_cirugias == 1) ? "selected" : "";
                echo "<option value='$id_cirugia' $selected>Fecha: $fechacirugia | Tipo: $tipodecirugia | $nombre_especifico</option>";
            }
            echo "</select>";
            echo "<div id='formulario_cirugia'></div>"; // Div donde se carga el form
            // cargar el form auto, si solo hay 1 cirugia
            if ($num_cirugias == 1) {
                $id_cirugia = $cirugias[0]['id'];
                echo "<script>$(document).ready(function(){\n";
                echo "$.ajax({\n";
                echo "url: './views/reportes_operatorios/cargar_formulario_cirugia.php',\n";
                echo "type: 'POST',\n";
                echo "data: {id_cirugia: '$id_cirugia', pid: '$pid'},\n";
                echo "beforeSend: function() {\n";
                echo "$('#formulario_cirugia').html('<p>Cargando datos...</p>');\n";
                echo "},\n";
                echo "success: function(respuesta) {\n";
                echo "$('#formulario_cirugia').html(respuesta);\n";
                echo "}\n";
                echo "});\n";
                echo "});</script>";
            }
        }
        ?>
    </div>
    <!-- script de cargar el formulario -->
    <script>
        $(document).ready(function() {
            $('#cirugia_seleccionada').change(function() {
                var id_cirugia = $(this).val();
                var pid = '<?php echo $pid; ?>';
                if (id_cirugia != '') {
                    $.ajax({
                        url: './views/reportes_operatorios/cargar_formulario_cirugia.php',
                        type: 'POST',
                        data: {
                            id_cirugia: id_cirugia,
                            pid: pid
                        },
                        beforeSend: function() {
                            $('#formulario_cirugia').html('<p>Cargando datos...</p>');
                        },
                        success: function(respuesta) {
                            $('#formulario_cirugia').html(respuesta);
                        }
                    });
                } else {
                    $('#formulario_cirugia').html('');
                }
            });
        });
    </script>
</body>

</html>