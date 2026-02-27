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
    require_once("./models/conexion-latin1.php");
    require("./models/pte_privados/mPrivados.php");

    $obj = new PtePrivados();

    switch ($ac_pte_privado) {
        case 1://Vista del listado de pte privados.
            $medico_asoc = $_SESSION['vsIdMedico'];
            $rol = $_SESSION['vsRol'];
            $user = $_SESSION['vsUser'];

            if($rol == 1 || $rol == 2 || $rol == 9 || $rol == 10 || $rol == 12 || $rol == 15 || $rol == 16 || ($rol == 11 && ($medico_asoc == 0 || $medico_asoc == ""))){
                $resultado1 = $obj->ObtenerPacientesPrivados($conx);
                $resultado2 = $obj->ObtenerCantPacientesPrivados($conx);

                require("./views/pte_privados/vListado1.php");
            }else if($rol == 11 && ($medico_asoc != 0 && $medico_asoc != "")){
                $resultado4 = $obj->ObtenerCantPacientesMedico($conx, $medico_asoc);
                $resultado5 = $obj->ObtenerPacientesMedico($conx, $medico_asoc);

                require("./views/pte_privados/vListado2.php");
            }else if($rol == 5 || $rol == 6){
                $resultado9 = $obj->ObtenerUsuarioMedico($conx, $user);
                while ($data = $resultado9->fetch_array()) {
                    $id_medico = $data['id'];
                }

                $resultado6 = $obj->ObtenerCantPacientesMedico($conx, $id_medico);
                $resultado7 = $obj->ObtenerPacientesMedico($conx, $id_medico);

                require("./views/pte_privados/vListado3.php");
            }
            break;
        default:
            # code...
            break;
    }
?>