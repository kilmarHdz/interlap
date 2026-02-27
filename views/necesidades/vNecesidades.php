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
    <title>INTERLAP | Necesidades</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/necesidades/necesidadesnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            //funcion de nombres
            function obtenerNombreApellido($nombreCompleto)
            {
                $partes = explode(" ", trim($nombreCompleto));
                if (empty($partes)) {
                    return "";
                }
                $nombre = $partes[0];
                $apellido = isset($partes[1]) ? $partes[1] : "";
                if (count($partes) >= 3) {
                    $apellido = $partes[2];
                }
                if (empty($apellido) && isset($partes[1])) {
                    $apellido = $partes[1];
                }
                return "$nombre $apellido";
            }
            //termina funcion de nombres
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = $_GET['pid'];
                $pid = (int)($pid);
                if ($respexistencia == 0) {
                    echo "<div class='form-label' align='center'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
                } else {
                    //nmbre de paciente
                    while ($info = $resultado1->fetch_array()) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">Necesidades no cubiertas de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2"; ?></b></div>
                        <div class="action-buttons">
                            <a href="index.php?acc=exp&pid=<?php echo $pid; ?>" class="btn-primary">VER EXPEDIENTE</a>
                            <a href="index.php?acc=vFormAddNecesidad&pid=<?php echo $pid; ?>" class="btn-secondary">AGREGAR NECESIDADES</a>
                        </div>
                    </div>
                    <?php
                    if ($count_data == 0) {
                        echo '<div class="form-label" align="center">No se reportaron necesidades</div>';
                    } else {
                    ?>
                        <div class="contenedortable">
                            <div class="form-title">Equipo e Instrumental</div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Médico</th>
                                        <th>Equipo e instrumental</th>
                                        <th>Cant</th>
                                        <th>Descripción</th>
                                        <th>Agregado por</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($datos3 = $resultado2->fetch_array()) {
                                        $login = $datos3['agregado_por'];
                                        $nombremedico = $obj->nameMedico($conx, $login);
                                        echo '<tr>';
                                        echo "  <td>" . $datos3['fecha'] . "</td>";
                                        echo "  <td>" . $datos3['medico'] . "</td>";
                                        echo "  <td>" . $datos3['nombre_equipo'] . "</td>";
                                        echo "  <td>" . $datos3['cant_equipo'] . "</td>";
                                        echo "  <td>" . $datos3['descripcion_equipo'] . "</td>";
                                        echo "  <td> Enf. " . obtenerNombreApellido($nombremedico) . "</td>";
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="contenedortable">
                            <div class="form-title">Insumos y Medicamentos</div>
                            <table>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Médico</th>
                                        <th>Equipo y Medicamentos</th>
                                        <th>Código</th>
                                        <th>Cant</th>
                                        <th>Proveedor</th>
                                        <th>Descripción</th>
                                        <th>Agregado por</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($datos7 = $resultado3->fetch_array()) {
                                        $login2 = $datos7['agregado_por'];
                                        $nombremedico2 = $obj->nameMedico($conx, $login2);
                                        $mediconame1 = $datos7['medico'];
                                        $mediconame_impr = explode(' ', trim($mediconame1));
                                        $conteo = count($mediconame_impr);
                                        $name1 = '';
                                        $ape1 = '';
                                        if ($conteo >= 1) {
                                            $name1 = $mediconame_impr[0];
                                            
                                            if ($conteo >= 2) {
                                                $ape1 = $mediconame_impr[1];
                                            } 
                                            
                                            if ($conteo >= 3 && empty($mediconame_impr[1])) {
                                                $ape1 = $mediconame_impr[2];
                                            }
                                        }
                                        echo '<tr>';
                                        echo "  <td>" . $datos7['fecha'] . "</td>";
                                        echo "  <td>Dr. $name1 $ape1</td>";
                                        echo "  <td>" . $datos7['nombre_insumo'] . "</td>";
                                        echo "  <td>" . $datos7['codigo'] . "</td>";
                                        echo "  <td>" . $datos7['cant_insumo'] . "</td>";
                                        echo "  <td>" . $datos7['proveedor'] . "</td>";
                                        echo "  <td>" . $datos7['descripcion_insumo'] . "</td>";
                                        echo "  <td> Enf." . obtenerNombreApellido($nombremedico2) . "</td>";
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    }
                    ?>
            <?php

                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</body>

</html>