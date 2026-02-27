<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
    require_once('./models/conexion-latin1.php');
    require_once('./models/signos_vitales/mSignosVitales.php');
    require_once('./controllers/functions.php');

    $signosVitales = new signosVitales();

    switch($acSignos) {
        case 1:
            $pid = $_GET['pid'];
            $pid = (int)($pid);

            $existenciaPaciente = $signosVitales->obtenerDatosPaciente($conx, $pid);
            $resExitenciaPaciente = $signosVitales->obtenerFilasDatosPaciente($conx, $pid);

            require_once('./views/signos_vitales/vGruposSignos.php');
            break;
        case 2:
            $pid = $_GET['pid'];
            $pid = (int)($pid);

            $existenciaPaciente = $signosVitales->obtenerDatosPaciente($conx, $pid);
            $resExitenciaPaciente = $signosVitales->obtenerFilasDatosPaciente($conx, $pid);
            $resultado1 = $signosVitales->ObtenerNumeroHabitaciones($conx);

            $getHab = $signosVitales->ObtenerHabitacionIngresoID($conx, $pid);
            $resGetHab = $signosVitales->ObtenerCantHabitacionIngresoID($conx, $pid);

            if($resGetHab < 1) {
                $id_hab = "";
            } else {
                $id_hab = unresmas($getHab,0);
            }

            $ids = array('');
            $numeros = array('');
            while ($data = $resultado1->fetch_array()) {
                $id_habitacion = $data['id'];
                $nom_habitacion = $data['numero'];

                $ids[] = $id_habitacion;
                $numeros[] = $nom_habitacion;
            }

            require_once('./views/signos_vitales/vAddGrupo.php');
            break;
        case 3:
            $idGrupoSignos = trim($_GET['proced']);
            $idGrupoSignos = (int)($idGrupoSignos);

            $infoGrupo = $signosVitales->obtenerDatosGrupoSignos($conx, $idGrupoSignos);
            $numInfoGrupo = $signosVitales->obtenerFilaDatosGrupoSignos($conx, $idGrupoSignos);

            require_once('./views/signos_vitales/vDetalleGrupoSignos.php');
            break;
        case 4:
            if(array_key_exists('id',$_GET) && $_GET['id']!="") {
                $id = $_GET['id'];
                $id = (int)($id);

                $resIdGrupo = $signosVitales->obtenerIDGrupoSignos($conx, $id);
                $idGrupoSignos = unresmas($resIdGrupo,0);

                $signosVitales->eliminarSignosVitales($conx, $id);

                $CUATRO = <<<CUATRO
                    <script language="JavaScript" type="text/javascript">
                        <!--
                            window.location="./index.php?acc=vDetalleGrupoSignos&proced=$idGrupoSignos";
                        -->
                    </script>
                CUATRO;

                echo $CUATRO;
            }
            break;
        case 5:
            if(array_key_exists('id',$_GET) && $_GET['id'] != "") {
                $idGrupoSignos = $_GET['id'];
                $idGrupoSignos = (int)($idGrupoSignos);

                $grupoSignos = $signosVitales->obtenerDatosGrupoSignos($conx, $idGrupoSignos);
                $resGrupoSignos =  $signosVitales->obtenerFilaDatosGrupoSignos($conx, $idGrupoSignos);

                require_once('./views/signos_vitales/vModGrupo.php');
            }
            break;
        case 6:
            $id = $_GET['id'];
            $id = (int)($id);

            $resPid = $signosVitales->obtenerPidXGrupoSignos($conx, $id);
            $pid = unresmas($resPid,0);

            $signosVitales->eliminarSignosVitalesXGrupo($conx, $id);
            $signosVitales->eliminarGrupoSignos($conx, $id);

            $CUATRO = <<<CUATRO
                <script language="JavaScript" type="text/javascript">
                    <!--
                        window.location="./index.php?acc=vGruposSignos&pid=$pid";
                    -->
                </script>
            CUATRO;

            echo $CUATRO;
            break;
        default:
            # code...
            break;
    }

?>