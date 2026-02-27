
<?php
    // session_start();
    // if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    //     // header("Location: index.php?acc=vlogin");
    //     echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    //     exit;
    // }
?>
<?php
    if (array_key_exists('id', $_POST) && array_key_exists('activo', $_POST)) {
        // include("../functions/functions.php");
        // $conx = connectx();
        require('../../models/conexion-latin1.php');
        require('../../models/cargos/mCargos.php');
        require('../../controllers/functions.php');
        $obj = new Cargos($conx);
        $id = trim($_POST['id']);
        $pid = trim($_POST['pid']);
        $activo = trim($_POST['activo']);

        if ($id == "") {
            exit();
        }

        $hoy = date("Y-m-d");
        //$actual = $obj->ObtenerActivo($conx, $id);
        $resultado1 = $obj->ObtenerActivo($conx, $id);
        while ($a = $resultado1->fetch_array()) {
            $actual = $a['activo'];
        }
        
        $actualizar = $obj->ModificarEstadoCuenta($conx, $activo, $id);


        if ($actual == 's') {
            if ($activo == 'n') {
                $actualizar = $obj->ModificarFechaCuenta($conx, $hoy, $id);
            }
        }

        // disconnectx($conx);

        echo <<<LLEVAR
                <script language="javascript" type="text/javascript">
                    <!--
                        top.location.href='../../index.php?acc=vCargos&pid=$pid';
                    -->
                </script>
            LLEVAR;
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>
