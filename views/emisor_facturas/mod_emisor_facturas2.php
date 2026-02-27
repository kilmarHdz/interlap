<?php
    session_start();
    if (array_key_exists('nombre', $_POST)) {
        
        require('../../models/conexion-latin1.php');
        require('../../models/emisor_facturas/mEmisorFacturas.php');
        require('../../controllers/functions.php');
        $obj = new EmisorFacturas($conx);

        $fecha = date("Y-m-d");
        $user = $_SESSION['vsUser'];

        // Campos obligatorios
        $nombre = trim($_POST['nombre']);
        $nit = trim($_POST['nit']);
        $nrc = trim($_POST['nrc']);
        $cod_actividad = trim($_POST['cod_actividad']);
        $descripcion_act = trim($_POST['descripcion_act']);
        $telefono = trim($_POST['telefono']);
        $correo = trim($_POST['correo']);
        $nombre_comercial = trim($_POST['nombre_comercial']);
        $tipo_establecimiento = trim($_POST['tipo_establecimiento']);
        $direccion = trim($_POST['direccion']);
        $departamento = trim($_POST['departamento']);
        $municipio = trim($_POST['municipio']);
        $cod_est_mh = trim($_POST['cod_est_mh']);
        $cod_est = trim($_POST['cod_est']);
        $cod_punto_venta_mh = trim($_POST['cod_punto_venta_mh']);
        $cod_punto_venta = trim($_POST['cod_punto_venta']);
        $id_emisor = trim($_POST['id_emisor']);

        if ($nombre == "") {
            echo "<div class='mensajeerror'>El Nombre es obligatorio.</div>";
            exit();
        }

        if ($nit == "") {
            echo "<div class='mensajeerror'>El NIT es obligatorio.</div>";
            exit();
        }

        if ($nit != "") {
            if(!preg_match('/^[0-9]{14}$/', $nit)){
                echo "<div class='mensajeerror'>El NIT solo permite catorce digitos, sin guiones ni espacios.</div>";
                exit();
            }
        }

        if ($nrc == "") {
            echo "<div class='mensajeerror'>El NRC es obligatorio.</div>";
            exit();
        }

        if ($nrc != "") {
            if (!preg_match('/^[0-9]{1,14}$/', $nrc)) {
                echo "<div class='mensajeerror'>El NRC solo permite números, sin guiones ni espacios, y un máximo de 14 dígitos.</div>";
                exit();
            }
        }

        if ($cod_actividad == "") {
            echo "<div class='mensajeerror'>El Código de Actividad es obligatorio.</div>";
            exit();
        }

        if ($cod_actividad != "") {
            if (!preg_match('/^[0-9]{1,10}$/', $cod_actividad)) {
                echo "<div class='mensajeerror'>El NRC solo permite números, sin guiones ni espacios, y un máximo de 10 dígitos.</div>";
                exit();
            }
        }

        if ($descripcion_act == "") {
            echo "<div class='mensajeerror'>La Descripción es obligatorio.</div>";
            exit();
        }

        if ($telefono == "") {
            echo "<div class='mensajeerror'>El Telefono es obligatorio.</div>";
            exit();
        }

        if ($telefono != "") {
            if(!preg_match('/^[0-9]{8}$/', $telefono)){
                echo "<div class='mensajeerror'>El Telelfono solo permite ocho digitos, sin guiones ni espacios.</div>";
                exit();
            }
        }

        if ($correo == "") {
            echo "<div class='mensajeerror'>El Correo es obligatorio.</div>";
            exit();
        }

        if ($correo != "") {
            // Expresión regular para validar el formato del correo electrónico
            $emailRegex = '/^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/';
            
            // Validar el correo electrónico
            if (!preg_match($emailRegex, $correo)) {
                echo "<div class='mensajeerror'>Formato de Correo Electrónico inválido. Utilice el formato: nombre@dominio.com</div>";
                exit();
            }
        }

        if ($nombre_comercial == "") {
            echo "<div class='mensajeerror'>El Nombre Comercial es obligatorio.</div>";
            exit();
        }

        if ($tipo_establecimiento == "") {
            echo "<div class='mensajeerror'>El Tipo de Establecimiento es obligatorio.</div>";
            exit();
        }

        if ($direccion == "") {
            echo "<div class='mensajeerror'>La Dirección es obligatorio.</div>";
            exit();
        }

        if ($departamento == "") {
            echo "<div class='mensajeerror'>El Departamento es obligatorio.</div>";
            exit();
        }

        if ($municipio == "") {
            echo "<div class='mensajeerror'>El Municipio es obligatorio.</div>";
            exit();
        }

        $obj->ModificarDatosEmisorFacturas($conx, $nombre, $nit, $nrc, $cod_actividad, $descripcion_act, $telefono, $correo, $nombre_comercial, $tipo_establecimiento, $departamento, $municipio, $direccion, $cod_est_mh, $cod_est, $cod_punto_venta_mh, $cod_punto_venta, $id_emisor);

        echo "1";

        exit();
    } else {
        header('location: ../../index.php');
    }
?>