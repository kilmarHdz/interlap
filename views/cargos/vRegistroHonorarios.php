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

    <title>INTERLAP | Honorarios</title>

    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/honorariosnew.css">
    <script type="text/javascript" src="./assets/js/cargos/borrar_honorario.js"></script>
</head>
<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
                if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                    $id = trim($_GET['id']);
                    $id = (int)($id);

                    $pid = trim($_GET['pid']);
                    $pid = (int)($pid);

                    if ($respexistencia == 0) {
                        echo "<div class='form-label'>Lo sentimos, no existe este paciente.</div>";
                    } else {
                        $nombrepaciente = $resultado2->fetch_array();

                        $nombre1 = $nombrepaciente['nombre1'];
                        $nombre2 = $nombrepaciente['nombre2'];
                        $apellido1 = $nombrepaciente['apellido1'];
                        $apellido2 = $nombrepaciente['apellido2'];
                    }

                    if ($countCuenta == 0) {
                        echo "<div class='form-label'>Lo sentimos, no existe este cargo.</div>";
                    } else {
                        $cuenta = $resultado3->fetch_array();
                        $tipodecirugia = $cuenta['tipodecirugia'];
                        $estado = $cuenta['activo'];
                    }
                    $total = 0;
                    $hoy = date("Y-m-d");
            
                    echo <<<CONTENT
                        <div class="contenidoarriba">
                            <div class="form-title">Registro de honorarios - Pacientes ingresados</div>
                            <div class="form-label" align='center'>Cargos de <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div>
                            <div class="form-label" align='center'>Procedimiento $tipodecirugia</div>
                            <div class="action-buttons">
                                <a href="index.php?acc=vCargosPteExp&id=$id" class="btn-primary">REGRESAR</a>
                                <a href="index.php?acc=vFormAddHonorario&id=$id&pid=$pid" class="btn-secondary">Registro de Hono.</a>
                            </div>
                        </div>
                        <div class="contenidobajo">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Paciente</th>
                                        <th>Medico</th>
                                        <th>Especialidad</th>
                                        <th>Tratamiento</th>
                                        <th>Seguro Medico</th>
                                        <th>Monto</th>
                                        <th>Agregado Por</th>
                    CONTENT;
                                        //if ($estado == 's' && ($usuarioconectado == 'gerencia' || $usuarioconectado == 'drarias' || $usuarioconectado == 'jortega' || $usuarioconectado == 'aarias')) {
                                        if ($estado == 's' && ($rol == 1 || $rol == 2 || $rol == 9)) {
                                            echo "<th width='130px'>Accion</th>";
                                        }
                    echo <<<CONTENT
                                    </tr>
                                </thead>
                                <tbody>
                    CONTENT;
                                    function obtenerNombreApellido($nombreCompleto){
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

                                    if ($countHonorarios > 0) {
                                        while ($row = $resultado1->fetch_array()) {
                                            $idregistro = $row['id'];
                                            $fecha = fechanice($row['fecha']);
                                            $paciente = $row['nombre'];
                                            $medico = $row['medicoid'];
                                            $nombredoctor = $row['nombre_doctor'];
                                            $especialidad = $row['especialidad'];
                                            $procedimiento = $row['procedimiento'];
                                            $monto = number_format((float)$row['monto'], 2, '.', '');
                                            $entrega = $row['seguro_medico'];
                                            $agregado_por = $row['agregado_por'];
                                            $por_paciente = $row['porcentaje_paciente'];
                                            $por_aseguradora = $row['porcentaje_aseguradora'];
                                            $total = $total + $monto;
                                            $showNombre = explode(" ", $paciente);

                                            echo "<tr>";
                                                echo "<td>$fecha</td>";
                                                echo "<td>$showNombre[0] $showNombre[2]</td>";
                                                echo "<td> Dr. " . $nombredoctor . "</td>";
                                                echo "<td>$especialidad</td>";
                                                echo "<td>$procedimiento</td>";
                                                echo "<td>$entrega</td>";
                                                echo "  <td>$ $monto</td>";
                                                echo "  <td>" . obtenerNombreApellido($agregado_por) . "</td>";

                                                //if ($estado == 's' && ($user == 'gerencia' || $user == 'drarias' || $user == 'jortega' || $user == 'aarias')) {
                                                if ($estado == 's' && ($rol == 1 || $rol == 9)) {
                                                    echo <<<esto
                                                        <td>
                                                            <span>
                                                                <a href="index.php?acc=vFormModHonorario&id=$idregistro" class="btn-modificar"><img src='assets/img/boton-editar.png' width="20px" height="20px" border='0'/></a>
                                                            </span>
                                                            <span>
                                                                <a onclick="deleteHonorario('{$idregistro}', '{$id}', '{$pid}')" class='btn-borrar'><img src='assets/images/trash2.png' width="20px" height="20px" border='0'/></a>
                                                            </span>
                                                        </td>
                                                    esto;
                                                } else if ($user == 'aarias' || $user == 'rirojas') {
                                                    echo <<<esto
                                                        <td>
                                                            <span>
                                                                <a onclick="deleteHonorario('{$idregistro}', '{$id}', '{$pid}')" class='btn-borrar'><img src='assets/images/trash2.png' width="20px" height="20px" border='0'/></a>
                                                            </span>
                                                        </td>
                                                    esto;
                                                }else if($estado == "s" && ($rol == 2)){
                                                    echo <<<esto
                                                        <td>
                                                            <span>
                                                                <a href="index.php?acc=vFormModHonorario&id=$idregistro" class="btn-modificar"><img src='assets/img/boton-editar.png' width="20px" height="20px" border='0'/></a>
                                                            </span>
                                                        </td>
                                                    esto;
                                                }
                                            echo "</tr>";
                                        }

                                        $total = number_format((float)$total, 2, '.', '');
                                    } else {
                                        echo "<tr>";
                                            echo "<td colspan='9'>No hay registros de honorarios para esta cuenta</td>";
                                        echo "</tr>";
                                    }

                                    echo "<tr>";
                                        echo "<td colspan='6'>Total:</td>";
                                        echo "<td>$ $total</td>";
                                    echo "</tr>";
                    echo <<<CONTENT
                                </tbody>
                            </table>
                            <div id="resultado"></div>
                        </div>
                    CONTENT;
                }
            ?>
        </div>
    </div>
</body>

</html>