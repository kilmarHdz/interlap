<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<script type="text/javascript" src="./assets/highslide/highslide-full.js"></script>
<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
<script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
<script type="text/javascript" src="./assets/js/examenes/examenes.js"></script>
<link rel="stylesheet" href="./assets/css/general.css">
<link rel="stylesheet" href="./assets/css/examenes/examennew.css">
<div class="rightdiv2">
    <div class="contenedor">
        <div class="contenidoarriba">
            <?php
            if (array_key_exists('ordenid', $_GET) && $_GET['ordenid'] != "") {
                $datos = "select * from laboratorio2 where ordenid='$ordenid'";
                $resdatos = mysqli_num_rows($datos2);
                if ($resdatos < 1) {
                    $regenerar = <<<REGEN
                    No existe esta Orden de Laboratorio<br /><br />
                REGEN;
                    echo $regenerar;
                    exit();
                } else {
                    while ($data = mysqli_fetch_array($datos2)) {
                        $fecha = $data['fecha'];
                        $pid = $data['pid'];
                        $orden_id = $data['ordenid'];
                        $protocolo = $data['protocolo'];
                        $tipo_muestra = $data['tipo_muestra'];
                        $doctor = $data['doctor'];
                        $esteuser = $data['usuario'];
                        $nombreusuario = "select nombre,apellido from usuarios where login='$esteuser'";
                        $nombreusuario2 = mysqli_query($conx, $nombreusuario);
                        $resnombreusuario = mysqli_num_rows($nombreusuario2);
                        if ($resnombreusuario > 0) {
                            while ($esteusuario = mysqli_fetch_array($nombreusuario2)) {
                                $nombre = $esteusuario['nombre'];
                                $apellido = $esteusuario['apellido'];
                                $mostrarusuario = $nombre . " " . $apellido;
                            }
                        } else {
                            $mostrarusuario = "";
                        }

                        $mostrarfecha = fechaok($data['fecha']);

                        $elpaciente = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");
                        while ($info = mysqli_fetch_array($elpaciente)) {
                            $nombre1 = $info['nombre1'];
                            $nombre2 = $info['nombre2'];
                            $apellido1 = $info['apellido1'];
                            $apellido2 = $info['apellido2'];
                        }

                        $regenerar = <<<REGEN
                        <div align="center" class="form-title">Resultados de Exámenes de <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div><br />
                        <div class="action-buttons" align="center">
                            <a href="index.php?acc=exp&pid=$pid" class="btn-primary">VER ESTE EXPEDIENTE</a>
                            <a href="index.php?acc=vExamenes&pid=$pid" class="btn-secondary">VER ORDENES DE LAB.</a>
                        </div><br />
                        <div class="primero" align="center"><b>Orden de Laboratorio creada el $mostrarfecha</b> por $mostrarusuario ($esteuser)</div><br />
                    REGEN;
                        echo $regenerar;

                        $exam = mysqli_query($conx, "select  * from resultados_exams where ordenid='$ordenid' and pid='$pid' order by id desc");
                        $exam2 = mysqli_num_rows($exam);
                        if ($exam2 != 0) {
                            $contador = 1;
                            // Array para almacenar los resultados agrupados por grupoid
                            $resultadosAgrupados = [];
                            // Recorremos las filas de la consulta
                            while ($row = mysqli_fetch_assoc($exam)) {
                                $grupoId = $row['grupoid']; // Obtenemos el grupoid de la fila
                                // Agrupamos las filas en el array según su grupoid 
                                $resultadosAgrupados[$grupoId][] = $row;
                            }
                            // Mostrar los resultados agrupados
                            foreach ($resultadosAgrupados as $grupoId => $resultados) {
                                $ConsultaGrupo = mysqli_query($conx, "select nombre from grup_exam_laboratorio where id='$grupoId' ");
                                $NombreGrupo = unresmas($ConsultaGrupo, 0);
                                echo "<div class='primero'>";
                                echo "<b>" . $contador . "- Resultados de Laboratorio para grupo $NombreGrupo del " . fechaok($fecha) . "</b><br />";
                                if ($rol != 11 && $rol != 2) {
                                    echo "<a href='index.php?acc=vModificarRespuestas&ordenid=" . $ordenid . "&grupoid=" . $grupoId . "'><img src='./assets/images/recetas_modif.png'/></a>";
                                }
                                $IMP = <<<IMP1
                                <a href="javascript:void(0)" onclick="window.open('views/examenes/vImprimirExamenes.php?grupoid=$grupoId&ordenid=$ordenid&pid=$pid', 'impordlab',  'width=730,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=300,top=10')" /><img src='./assets/images/print2.png' width='25' height='25' border='0'/></a>
                                IMP1;
                                echo $IMP;
                                $contador++;
                                echo "</div><br>";
                            }
                        } else {
                            echo "<div class='primero' align='center'>Esta Orden no posee ningún Examen Agregado.</div><br>";
                        }
                    }
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            ?>
        </div>
    </div>
</div>