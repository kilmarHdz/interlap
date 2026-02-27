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
    require_once("./models/emisor_facturas/mEmisorFacturas.php");

    $obj = new EmisorFacturas();

    switch ($ac_emisor_fact) {
        case 1: //Mostrar la vista del Emisor de Facturas.
            $resultado = $obj->ObtenerDatosEmisorFacturas($conx);
            $resdatos = $obj->ObtenerCantDatosEmisorFacturas($conx);
            require("./views/emisor_facturas/vEmisorFacturas.php");
            break;
        case 2: //Formulario para agregar datos del Emisor de Facturas.
            require("./views/emisor_facturas/vFormAddEmisorFacturas.php");
            break;
        case 3: //Formulario para modificar datos del Emisor de Facturas.
            $id = $_GET['id'];

            $resultado1 = $obj->ObtenerDatosEmisorFacturasID($conx, $id);
            while ($data = $resultado1->fetch_array()) {
                $nombre = $data['nombre'];
                $nit = $data['nit'];
                $nrc = $data['nrc'];
                $codigo_actividad = $data['codigo_actividad'];
                $descripcion_actividad = $data['descripcion_actividad'];
                $telefono = $data['telefono'];
                $correo = $data['correo'];
                $nombre_comercial = $data['nombre_comercial'];
                $tipo_establecimiento = $data['tipo_establecimiento'];
                $complemento = $data['complemento'];
                $departamento = $data['departamento'];
                $municipio = $data['municipio'];
                $codigo_est_mh = $data['codigo_est_mh'];
                $codigo_est = $data['codigo_est'];
                $codigo_punto_venta_mh = $data['codigo_punto_venta_mh'];
                $codigo_punto_venta = $data['codigo_punto_venta'];
            }

            $array_codigo = array();
            $array_nombre = array();
            $i = 0;

            $resultado2 = $obj->ObtenerTipoEstablecimiento($conx);
            while ($data2 = $resultado2->fetch_array()) {
                $array_codigo[$i] = $data2['codigo'];
                $array_nombre[$i] = $data2['nombre'];
                $i++;
            }

            $array_codigo_depto = array();
            $array_nombre_depto = array();
            $j = 0;

            $resultado3 = $obj->ObtenerDepartamentosDte($conx);
            while ($data3 = $resultado3->fetch_array()) {
                $array_codigo_depto[$j] = $data3['codigo'];
                $array_nombre_depto[$j] = $data3['nombre'];
                $j++;
            }

            require("./views/emisor_facturas/vFormModEmisorFacturas.php");
            break;
        default:
            # code...
            break;
    }
?>