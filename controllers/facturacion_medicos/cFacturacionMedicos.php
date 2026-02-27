<?php
// session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<?php
//archivo de conexion
require_once("./models/conexion-latin1.php");
//archivo de modelo
require_once("./models/facturacion_medicos/mFacturacionMedicos.php");
//archivo de funciones
require_once("./controllers/functions.php");
//clase principal
$obj = new mFacturacionMedicos();
//usuario conectado
$usuario_conectado = $_SESSION['vsUser'];
//rol de usuario conectado
$idrol = $_SESSION['vsRol'];
//ROL 1 GERENCIAL
//ROL 2 ADMINISTRADOR
//ROL 9 COORDINADOR
//Consulta para traer campo facturacion en usuarios
$facturacion_permiso = $obj->validarAcceso2($conx, $usuario_conectado);
switch ($action_facturacion_medicos) {
    case 1: // index de facturas
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $facturas = $obj->seleccionarFacturas($conx, $usuario_conectado);
            } else {
                $facturas = $obj->seleccionarFacturasAdmin($conx);
            }
        } else {
            $facturas = $obj->seleccionarFacturas($conx, $usuario_conectado);
        }
        $resultadoscont = count($facturas);
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                require("./views/facturacion_medicos/vFacturas.php");
            } else {
                require("./views/facturacion_medicos/vFacturasAdmin.php");
            }
            exit;
        }

        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vFacturas.php");
        }
        break;
    case 2: // servicios de facturas
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            $servicios = $obj->seleccionarServiciosAdmin($conx);
            if ($facturacion_permiso === true) {
                $servicios = $obj->seleccionarServicios($conx, $usuario_conectado);
            } else {
                $servicios = $obj->seleccionarServiciosAdmin($conx);
            }
        } else {
            $servicios = $obj->seleccionarServicios($conx, $usuario_conectado);
        }
        // Validacion para saber quien puede modificar los servicios
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $puedeModificar = false;
            } else {
                $puedeModificar = $obj->validarModificarServicio($conx, $usuario_conectado);
            }
        }
        $resultadoscont = count($servicios);
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require("./views/facturacion_medicos/vServicios.php");
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vServicios.php");
        }
        break;
    case 3: // productos de facturas
        $productos = $obj->seleccionarProductos($conx, $usuario_conectado);
        $resultadoscont = count($productos);
        require("./views/facturacion_medicos/vProductos.php");
        break;
    case 4: // emisor de facturas
        if ($idrol == 1 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $emisores = $obj->seleccionarEmisores($conx, $usuario_conectado);
            } else {
                $emisores = $obj->seleccionarEmisoresAdmin($conx);
            }
        } else {
            $emisores = $obj->seleccionarEmisores($conx, $usuario_conectado);
        }
        $resultadoscont = count($emisores);
        if ($resultadoscont > 0) {
            $id = $emisores[0]['id'];
            $nombre = $emisores[0]['nombre'];
            $nit = $emisores[0]['nit'];
            $nrc = $emisores[0]['nrc'];
            $codigo_actividad = $emisores[0]['codigo_actividad'];
            $descripcion_actividad = $emisores[0]['descripcion_actividad'];
            $telefono = $emisores[0]['telefono'];
            $correo = $emisores[0]['correo'];
            $nombre_comercial = $emisores[0]['nombre_comercial'];
            $tipo_establecimiento = $emisores[0]['tipo_establecimiento'];
            $complemento = $emisores[0]['complemento'];
            $departamento = $emisores[0]['departamento'];
            $municipio = $emisores[0]['municipio'];
            $codigo_est_mh = $emisores[0]['codigo_est_mh'];
            $codigo_est = $emisores[0]['codigo_est'];
            $codigo_punto_venta_mh = $emisores[0]['codigo_punto_venta_mh'];
            $codigo_punto_venta = $emisores[0]['codigo_punto_venta'];
            $departamentos_nombre = $obj->seleccionarNombreDepartamento($conx, $departamento);
            $departamento2 = $departamentos_nombre['nombre'] ?? '';
            $municipios_nombre = $obj->seleccionarNombreMunicipio($conx, $departamento, $municipio);
            $municipio2 = $municipios_nombre['nombre'] ?? '';
            $tipoestablecimiento_nombre = $obj->seleccionarNombreTipoEstablecimiento($conx, $tipo_establecimiento);
            // $tipo_establecimiento = $tipoestablecimiento_nombre['nombre'] ?? '';
        } else {
            $nombre = "";
            $id = '';
            $nit = '';
            $nrc = '';
            $codigo_actividad = '';
            $descripcion_actividad = '';
            $telefono = '';
            $correo = '';
            $nombre_comercial = '';
            $tipo_establecimiento = '';
            $complemento = '';
            $departamento = '';
            $municipio = '';
            $codigo_est_mh = '';
            $codigo_est = '';
            $codigo_punto_venta_mh = '';
            $codigo_punto_venta = '';
        }
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                require("./views/facturacion_medicos/vEmisor.php");
            } else {
                require("./views/facturacion_medicos/vEmisorAdmin.php");
            }
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vEmisor.php");
        }
        break;
    case 5: // vista de modificar servicio
        $servicio = $obj->seleccionarServicioPorId($conx, $id);
        if (!$servicio) {
            echo "<script>alert('Servicio no encontrado'); window.location.href='index.php?acc=vServiciosMedicos';</script>";
            exit;
        } else {
            $id = $servicio['id'];
            $codigo = $servicio['codigo'];
            $nombre = $servicio['nombre'];
            $descripcion = $servicio['descripcion'];
            $precio = $servicio['precio'];
        }
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                require("./views/facturacion_medicos/vModificarServicio.php");
            } else {
                require("./views/facturacion_medicos/vModificarServicio.php");
            }
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vModificarServicio.php");
        }
        break;
    case 6: // eliminar servicio
        $resultado = $obj->eliminarServicio($conx, $id);
        if ($resultado) {
            echo "<script>window.location.href='index.php?acc=vServiciosFacturacionMedicos';</script>";
        } else {
            echo "<script>alert('Error al eliminar servicio'); window.location.href='index.php?acc=vServiciosFacturacionMedicos';</script>";
        }
        break;
    case 7: // agregar servicio
        $codigo_generado = $obj->generarCodigoServicioMedico($conx);
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require("./views/facturacion_medicos/vAddServicio.php");
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vAddServicio.php");
        }
        break;
    case 8: // agregar producto
        require("./views/facturacion_medicos/vAddProducto.php");
        break;
    case 9: // vista de modificar producto
        $producto = $obj->seleccionarProductoPorId($conx, $id);
        if (!$producto) {
            echo "<script>alert('Producto no encontrado'); window.location.href='index.php?acc=vProductosMedicos';</script>";
            exit;
        } else {
            $id = $producto['id'];
            $codigo = $producto['codigo'];
            $nombre = $producto['nombre'];
            $descripcion = $producto['descripcion'];
            $precio = $producto['precio'];
            $cantidad = $producto['cantidad'];
            $activo = $producto['activo'];
        }
        require("./views/facturacion_medicos/vModificarProducto.php");
        break;
    case 10: // eliminar producto
        $resultado = $obj->eliminarProducto($conx, $id);
        if ($resultado) {
            echo "<script>window.location.href='index.php?acc=vProductosFacturacionMedicos';</script>";
        } else {
            echo "<script>alert('Error al eliminar producto'); window.location.href='index.php?acc=vProductosMedicos';</script>";
        }
        break;
    case 11: // desactivar producto
        $resultado = $obj->desactivarProducto($conx, $id);
        if ($resultado) {
            echo "<script>window.location.href='index.php?acc=vProductosFacturacionMedicos';</script>";
        } else {
            echo "<script>alert('Error al desactivar producto'); window.location.href='index.php?acc=vProductosMedicos';</script>";
        }
        break;
    case 12: // activar producto
        $resultado = $obj->activarProducto($conx, $id);
        if ($resultado) {
            echo "<script>window.location.href='index.php?acc=vProductosFacturacionMedicos';</script>";
        } else {
            echo "<script>alert('Error al activar producto'); window.location.href='index.php?acc=vProductosMedicos';</script>";
        }
        break;
    case 13: //agregar emisor
        //tipo de establecimiento
        $tipoestablecimientos = $obj->seleccionarTipoEstablecimientos($conx);
        $resultadoscont = count($tipoestablecimientos);
        //departamentos
        $departamentos = $obj->seleccionarDepartamentos($conx);
        $resultadoscont2 = count($departamentos);
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            // require("./views/facturacion_medicos/vAddEmisor.php");
            require("./views/facturacion_medicos/vAddEmisor.php");
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vAddEmisor.php");
        }

        break;
    case 14: // vista de modificar emisor
        $emisor = $obj->seleccionarEmisorPorId($conx, $id);
        if (!$emisor) {
            echo "<script>alert('Emisor no encontrado'); window.location.href='index.php?acc=vEmisorFacturacionMedicos';</script>";
            exit;
        } else {
            $id = $emisor['id'] ?? '';
            $nombre = $emisor['nombre'] ?? '';
            $nit = $emisor['nit'] ?? '';
            $nrc = $emisor['nrc'] ?? '';
            $codigo_actividad = $emisor['codigo_actividad'] ?? '';
            $descripcion_actividad = $emisor['descripcion_actividad'] ?? '';
            $telefono = $emisor['telefono'] ?? '';
            $correo = $emisor['correo'] ?? '';
            $nombre_comercial = $emisor['nombre_comercial'] ?? '';
            $tipo_establecimiento = $emisor['tipo_establecimiento'] ?? '';
            $complemento = $emisor['complemento'] ?? '';
            $departamento = $emisor['departamento'] ?? '';
            $municipio = $emisor['municipio'] ?? '';
            $codigo_est_mh = $emisor['codigo_est_mh'] ?? '';
            $codigo_est = $emisor['codigo_est'] ?? '';
            $codigo_punto_venta_mh = $emisor['codigo_punto_venta_mh'] ?? '';
            $codigo_punto_venta = $emisor['codigo_punto_venta'] ?? '';
            $ambiente = $emisor['ambiente'] ?? '';
            //traer el nombre del tipo de establecimiento
            $tipos_establecimientos = $obj->seleccionarTipoEstablecimientos($conx);
            $departamentos = $obj->seleccionarDepartamentos($conx);
            $municipios = $obj->seleccionarMunicipiosPorDepartamento($conx, $departamento);
        }
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require("./views/facturacion_medicos/vModificarEmisor.php");
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vModificarEmisor.php");
        }
        break;
    case 15: // eliminar emisor
        $resultado = $obj->eliminarEmisor($conx, $id);
        if ($resultado) {
            echo "<script>window.location.href='index.php?acc=vEmisorFacturacionMedicos';</script>";
        } else {
            echo "<script>alert('Error al eliminar emisor'); window.location.href='index.php?acc=vEmisorFacturacionMedicos';</script>";
        }
        break;
    case 16: //vista para crear factura esta redirecciona a la accion 17
        //insertar primera factura vacia y traer el id
        $id_factura = '';
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if ($facturacion_permiso === true) {
            $id_factura = $obj->insertarFacturaVacia($conx, $usuario_conectado);
        } else {
            if (!$validarPermiso) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
                exit;
            } else {
                $id_factura = $obj->insertarFacturaVacia($conx, $usuario_conectado);
            }
        }
        if (!$id_factura) {
            echo "<script>alert('Error al crear factura'); window.location.href='index.php?acc=vFacturasMedicos';</script>";
            exit;
        }
        //traer datos de la factura
        $factura = $obj->seleccionarFacturaPorId($conx, $id_factura);
        $resultadoscont = count($factura);
        if ($resultadoscont > 0) {
            $ultimo_id = $factura['id'] ?? '';
        }
        echo <<<esto
        <script>
            window.location.href = "index.php?acc=EditarFacturaMedicos&factura=$ultimo_id";
        </script>
        esto;
        break;
    case 17: //vista para crear factura
        $factura = $obj->seleccionarFacturaPorId($conx, $factura);
        $resultadoscont = count($factura);
        if ($resultadoscont > 0) {
            $ultimo_id = $factura['id'] ?? '';
            $cliente = $factura['cliente'] ?? '';
            $tipocliente = $factura['tipocliente'] ?? '';
            $paciente = $factura['paciente'] ?? '';
            $pid = $factura['pid'] ?? '';
            $pagada = $factura['pagada'] ?? '';
            //traer nombre del cliente
            if ($tipocliente == "np") {
                $mostrarcliente = $obj->seleccionarCliente($conx, $cliente);
            } else if ($tipocliente == "p") {
                $mostrarcliente = $obj->seleccionarPaciente($conx, $cliente);
            } else {
                $mostrarcliente = "No seleccionado";
            }

            if (($pid != '' && $pid != 0) || ($paciente != '' && $paciente != 0)) {
                $idPaciente = ($pid != '' && $pid != 0) ? $pid : $paciente;
                $mostrarpaciente = $obj->seleccionarPaciente($conx, $idPaciente);
            } else {
                $mostrarpaciente = "No seleccionado";
                $paciente = "No seleccionado";
            }
            if ($cliente == 0 && $tipocliente == "") {
                $mostrarcliente = $mostrarpaciente;
            }
            $tipofactura = $factura['tipofactura'] ?? '';
            $tipopago = $factura['tipopago'] ?? '';
            $descuento = $factura['descuento'] ?? 0;
            // if ($descuento == null || $descuento == 0) {
            //     $descuento = '';
            // }
            // $descuento = '1000';
            $fecha = $factura['fechaimpresion'] ?? '';
            $usuario = $factura['usuario'] ?? '';
            $retencion = $factura['retencion'] ?? 0;
            $depositada = $factura['depositada'] ?? 'n';
            $pagada = $factura['pagada'] ?? 'n';
            $dte_procesado = $factura['dte_procesado'] ?? '';
        } else {
            echo "<script>alert('Factura no encontrada'); window.location.href='index.php?acc=vFacturasMedicos';</script>";
            exit;
        }
        //traer las tarjetas, cuentas de banco
        // $tarjetas = $obj->seleccionarTarjetas($conx);
        // $resultadoscont2 = count($tarjetas);
        // 
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                require("./views/facturacion_medicos/vCrearFactura.php");
            }
            exit;
        }
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vCrearFactura.php");
        }
        break;
    case 18: //pagar factura
        $idfactura = $_GET['idfactura'] ?? '';
        $tipopago = $_GET['tipopago'] ?? '';
        // echo "tipo pago es: $tipopago";
        if ($tipopago == "Tarjeta" || $tipopago == "Transferencia") {
            $depositada = 's';
        } else {
            $depositada = 'n';
        }
        $pagar = $obj->pagarFacturaMedicos($conx, $idfactura, $depositada);
        if ($pagar) {
            // echo "<script>alert('Factura pagada correctamente'); window.location.href='index.php?acc=EditarFacturaMedicos&factura=" . $idfactura . "';</script>";
            echo "1";
        } else {
            // echo "<script>alert('Error al pagar factura'); window.location.href='index.php?acc=vFacturacionMedicos';</script>";
        }
        break;
    case 19: //eliminar factura y registros
        $idfactura = $_GET['idfactura'] ?? '';
        $resultado = $obj->eliminarFacturaMedicos($conx, $idfactura);
        if ($resultado) {
            echo "<script>alert('Factura eliminada correctamente'); window.location.href='index.php?acc=vFacturacionMedicos';</script>";
        } else {
            echo "<script>alert('Error al eliminar factura'); window.location.href='index.php?acc=vFacturacionMedicos';</script>";
        }
        break;
    case 20:
        $idfactura = $_GET['idfactura'];
        $resultado = $obj->cargarContenidoFactura($conx, $idfactura);
        $resultadoscont = count($resultado);
        //facturacion_medicos
        $facturas = $obj->seleccionarFacturaPorId($conx, $idfactura);
        $resultadoscont2 = count($facturas);
        if ($resultadoscont2 > 0) {
            $id_factura = $facturas['id'];
            $cliente = $facturas['cliente'];
            $tipocliente = $facturas['tipocliente'];
            $paciente = $facturas['paciente'];
            $pid = $facturas['pid'];
            $tipofactura = $facturas['tipofactura'];
            $tipopago = $facturas['tipopago'];
            $descuento = $facturas['descuento'];
            $fecha = $facturas['fechaimpresion'];
            $usuario = $facturas['usuario'];
            $retencion = $facturas['retencion'];
            $depositada = $facturas['depositada'];
            $pagada = $facturas['pagada'];
            $mostrartipo = '';
            if ($cliente == 0 && $tipocliente == "") {
                $cliente = $paciente;
                $mostrartipo = "<b style='color:brown;'>Paciente</b>";
            } else {
                $cliente = $obj->seleccionarCliente($conx, $cliente);
                $mostrartipo = "<b style='color:brown;'>Cliente</b>";
            }
        } else {
            echo "error en mostrar los datos";
        }
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require("./views/facturacion_medicos/vDetallesFactura.php");
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vDetallesFactura.php");
        }
        break;
    case 21: // editar factura
        $factura = $_GET['idfactura'];
        $factura = $obj->seleccionarFacturaPorId($conx, $factura);
        $resultadoscont = count($factura);
        if ($resultadoscont > 0) {
            $ultimo_id = $factura['id'] ?? '';
            $cliente = $factura['cliente'] ?? '';
            $tipocliente = $factura['tipocliente'] ?? '';
            $paciente = $factura['paciente'] ?? '';
            $pid = $factura['pid'] ?? '';
            $pagada = $factura['pagada'] ?? '';
            //traer nombre del cliente
            if ($tipocliente == "np") {
                $mostrarcliente = $obj->seleccionarCliente($conx, $cliente);
            } else if ($tipocliente == "p") {
                $mostrarcliente = $obj->seleccionarPaciente($conx, $cliente);
            } else {
                $mostrarcliente = "No seleccionado";
            }

            if (($pid != '' && $pid != 0) || ($paciente != '' && $paciente != 0)) {
                $idPaciente = ($pid != '' && $pid != 0) ? $pid : $paciente;
                $mostrarpaciente = $obj->seleccionarPaciente($conx, $idPaciente);
            } else {
                $mostrarpaciente = "No seleccionado";
                $paciente = "No seleccionado";
            }
            if ($cliente == 0 && $tipocliente == "") {
                $mostrarcliente = $mostrarpaciente;
            }
            $tipofactura = $factura['tipofactura'] ?? '';
            $tipopago = $factura['tipopago'] ?? '';
            $descuento = $factura['descuento'] ?? 0;

            $fecha = $factura['fechaimpresion'] ?? '';
            $usuario = $factura['usuario'] ?? '';
            $retencion = $factura['retencion'] ?? 0;
            $depositada = $factura['depositada'] ?? 'n';
            $pagada = $factura['pagada'] ?? 'n';
            $procesada = $factura['dte_procesado'] ?? 'n';
        } else {
            echo "<script>alert('Factura no encontrada'); window.location.href='index.php?acc=vFacturasMedicos';</script>";
            exit;
        }
        //traer las tarjetas, cuentas de banco
        $tarjetas = $obj->seleccionarTarjetas($conx);
        $resultadoscont2 = count($tarjetas);
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require('./views/facturacion_medicos/vEditarFactura.php');
            exit;
        }
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require('./views/facturacion_medicos/vEditarFactura.php');
        }

        break;
    case 22: //vista de clientes privados
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $clientes = $obj->seleccionarClientesPrivados($conx, $usuario_conectado);
            } else {
                $clientes = $obj->seleccionarClientesPrivadosAdmin($conx);
            }
        } else {
            $clientes = $obj->seleccionarClientesPrivados($conx, $usuario_conectado);
        }
        //saber si puede modificar el cliente
        $puedeModificar = $obj->validarModificarServicio($conx, $usuario_conectado);
        $resultadoscont = count($clientes);
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require('./views/facturacion_medicos/vClientesPrivados.php');
            exit;
        }
        //consulta para validar si tienen permiso a acceder al area de facturacion de medicos
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vClientesPrivados.php");
        }
        break;
    case 23: // vista agregar clientes privados
        $prefijos = $obj->seleccionarPrefijosTelefonicos($conx);
        $resultadoscont = count($prefijos);
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require('./views/facturacion_medicos/vAddClientePrivado.php');
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require('./views/facturacion_medicos/vAddClientePrivado.php');
        }
        break;
    case 24: //eliminar cliente privado
        $id = $_GET['id'] ?? '';
        $resultado = $obj->eliminarClientePrivado($conx, $id);
        if ($resultado) {
            echo "<script>window.location.href='index.php?acc=vClientesPrivadosMedicos';</script>";
        } else {
            echo "<script>alert('Error al eliminar cliente'); window.location.href='index.php?acc=vClientesPrivadosMedicos';</script>";
        }
        break;
    case 25: // vista modificar clientes privados
        $id = $_GET['id'] ?? '';
        $cliente = $obj->seleccionarClientePrivadoPorId($conx, $id);
        if (!$cliente) {
            echo "<script>alert('Cliente no encontrado'); window.location.href='index.php?acc=vClientesPrivadosMedicos';</script>";
            exit;
        } else {
            $id = $cliente['id'] ?? '';
            $nombre = $cliente['nombre'] ?? '';
            $registro = $cliente['registro'] ?? '';
            $nit = $cliente['nit'] ?? '';
            $giro = $cliente['giro'] ?? '';
            $codigo_actividad = $cliente['codigo_actividad'] ?? '';
            $actividad_economica =  $cliente['actividad_economica'] ?? '';
            $prefijo1 = $cliente['prefijo1'] ?? '';
            $telefono1 = $cliente['tel1'] ?? '';
            $prefijo2 = $cliente['prefijo2'] ?? '';
            $telefono2 = $cliente['tel2'] ?? '';
            $direccion = $cliente['direccion'] ?? '';
            $ciudad = $cliente['ciudad'] ?? '';
            $departamento = $cliente['departamento'] ?? '';
            $cod_municipio = $cliente['cod_municipio'] ?? '';
            $cod_departamento = $cliente['cod_departamento'] ?? '';
            $pais = $cliente['pais'] ?? '';
            $prefijo3 = $cliente['prefijo3'] ?? '';
            $telefono_contacto = $cliente['telefono_contacto'] ?? '';
            $email = $cliente['email'] ?? '';
            $email_facturacion = $cliente['email_facturacion'] ?? '';
            $fecha = $cliente['fecha'] ?? '';
            $dui = $cliente['dui'] ?? '';
            $pasaporte = $cliente['pasaporte'] ?? '';
            $documento_ca = $cliente['documento_ca'] ?? '';
            $tipo_persona = $cliente['tipo_persona'] ?? '';
            $tipo_documento = $cliente['tipo_documento'] ?? '';
            $nombre_contacto = $cliente['nombre_contacto'] ?? '';
        }
        //departamentos
        $departamentos = $obj->seleccionarDepartamentos($conx);
        //municipios
        $municipios = $obj->seleccionarMunicipiosPorDepartamento($conx, $cod_departamento);
        $prefijos = $obj->seleccionarPrefijosTelefonicos($conx);
        $resultadoscont3 = count($prefijos);
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require('./views/facturacion_medicos/vModificarClientePrivado.php');
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require('./views/facturacion_medicos/vModificarClientePrivado.php');
        }

        break;
    case 26: //vista para de lupa para ver emisor para admins
        $id = $_GET['id'] ?? '';
        $emisor = $obj->seleccionarEmisorPorId($conx, $id);
        if (!$emisor) {
            echo "<script>alert('Emisor no encontrado'); window.location.href='index.php?acc=vEmisorFacturacionMedicos';</script>";
        } else {
            $tipo_establecimiento = $emisor['tipo_establecimiento'] ?? '';
            $departamento = $emisor['departamento'] ?? '';
            $municipio = $emisor['municipio'] ?? '';
            $tipoestablecimiento_nombre = $obj->seleccionarNombreTipoEstablecimiento($conx, $tipo_establecimiento);
            $departamentos_nombre = $obj->seleccionarNombreDepartamento($conx, $departamento);
            $departamento2 = $departamentos_nombre['nombre'] ?? '';
            $municipios_nombre = $obj->seleccionarNombreMunicipio($conx, $departamento, $municipio);
            $municipio2 = $municipios_nombre['nombre'] ?? '';
        }
        require("./views/facturacion_medicos/vDetallesEmisor.php");
        break;
    case 27:    // vista de lupa de clientes privados
        $id = $_GET['id'] ?? '';
        $cliente = $obj->seleccionarClientePrivadoPorId($conx, $id);
        if (!$cliente) {
            echo "<script>alert('Cliente no encontrado'); window.location.href='index.php?acc=vClientesPrivadosMedicos';</script>";
            exit;
        }
        //Cargar vista directamente para roles 1,2 y 9
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require("./views/facturacion_medicos/vDetalleClientePrivado.php");
            exit;
        }
        //Consulta para verificar si puede acceder a la vista
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vDetalleClientePrivado.php");
        }
        break;
    case 28: //Notas de credito
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $notas = $obj->seleccionarNotasCredito($conx, $usuario_conectado);
                require('./views/facturacion_medicos/vNotasCredito.php');
            } else {
                $notas = $obj->seleccionarNotasCreditoAdmin($conx);
                require('./views/facturacion_medicos/vNotasCreditoAdmin.php');
            }
        } else {
            $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
            if (!$validarPermiso) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
                exit;
            } else {
                $notas = $obj->seleccionarNotasCredito($conx, $usuario_conectado);
                require('./views/facturacion_medicos/vNotasCredito.php');
            }
        }
        break;
    case 29:
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $notas = $obj->seleccionarNotasDebito($conx, $usuario_conectado);
                require('./views/facturacion_medicos/vNotasDebito.php');
            } else {
                $notas = $obj->seleccionarNotasDebitoAdmin($conx);
                require('./views/facturacion_medicos/vNotasDebitoAdmin.php');
            }
        } else {
            $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
            if (!$validarPermiso) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
                exit;
            } else {
                $notas = $obj->seleccionarNotasDebito($conx, $usuario_conectado);
                require('./views/facturacion_medicos/vNotasDebito.php');
            }
        }
        break;
    case 30:
        $credenciales = $obj->seleccionarCredencialesMedicos($conx);
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            } else {
                $acceso = $obj->validarAccionesCredenciales($conx, $usuario_conectado);
                require('./views/facturacion_medicos/vCredencialesMedicos.php');
            }
        } else {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
        }
        break;
    case 31: // Vista de agregar credenciales medicos de API
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require('./views/facturacion_medicos/vAddCredenciales.php');
            exit;
        } else {
            $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
            if (!$validarPermiso) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
                exit;
            } else {
                require('./views/facturacion_medicos/vAddCredenciales.php');
            }
        }
        break;
    case 32: //Logica de insertar los datosen bdd
        $usuario = $_POST['usuario'] ?? '';
        $medico_login = $_POST['medico_login'] ?? '';
        $medico_password = $_POST['pwd'] ?? '';
        // $medico_password = password_hash($medico_password, PASSWORD_DEFAULT);
        //validar que no exista el usuario
        $validarUsuario = $obj->validarUsuarioCredenciales($conx, $medico_login);
        if ($validarUsuario >= 1) {
            echo "<script>alert('Este usuario ya tiene un registro'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
            exit;
        }
        $obj->insertarCredencialesMedicos($conx, $usuario, $medico_password, $medico_login);
        if ($obj) {
            echo "<script>alert('Credenciales agregadas correctamente'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
        } else {
            echo "<script>alert('Error al agregar credenciales'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
        }
        break;
    case 33: //Vista de modificar credenciales
        $id = $_GET['id'] ?? '';
        $credencial = $obj->seleccionarCredencialPorId($conx, $id);
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            require('./views/facturacion_medicos/vModificarCredenciales.php');
            exit;
        } else {
            $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
            if (!$validarPermiso) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
                exit;
            } else {
                if (!$credencial) {
                    echo "<script>alert('Credencial no encontrada'); window.location.href='index.php?acc=vCredencialesMedicos';</script>";
                    exit;
                } else {
                    $id = $credencial['id'] ?? '';
                    $usuario = $credencial['usuario'] ?? '';
                    $medico_login = $credencial['medico'] ?? '';
                    $medico_password = $credencial['pwd'] ?? '';
                    require('./views/facturacion_medicos/vModificarCredenciales.php');
                }
            }
        }
        break;
    case 34: //Logica para modificar credenciales
        $usuario = $_POST['usuario'] ?? '';
        $medico_password = $_POST['pwd'] ?? '';
        $rpt_pwd = $_POST['pwd_confirm'] ?? '';
        $id = $_POST['id'] ?? '';
        // echo 'imprimiendo id de credencial ' . $id;
        if ($pwd != '' && $rpt_pwd != '') {
            if ($pwd === $rpt_pwd) {
                // $medico_password = password_hash($pwd, PASSWORD_DEFAULT);
                $obj->modificarCredencialesMedicos($conx, $id, $usuario, $medico_password);
            } else {
                echo "<script>alert('Las contraseñas no coinciden'); window.location.href='index.php?acc=vModificarCredenciales&id=$id';</script>";
                exit;
            }
        } else {
            //si no se cambio la contraseña
            $obj->modificarCredencialesMedicosSinPassword($conx, $id, $usuario);
        }
        if ($obj) {
            echo "<script>alert('Credenciales modificadas correctamente'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
        } else {
            echo "<script>alert('Error al modificar credenciales'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
        }
        break;
    case 35: //Eliminar credenciales
        $id = $_GET['id'] ?? '';
        $eliminar = $obj->eliminarCredencialesMedicos($conx, $id);
        if ($eliminar) {
            echo "<script>alert('Credenciales eliminadas correctamente'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
        } else {
            echo "<script>alert('Error al eliminar credenciales'); window.location.href='index.php?acc=vCredencialesMedicosAPI';</script>";
        }
        break;
    case 36: //Vista de facturas invalidadas
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                $facturas = $obj->seleccionarFacturasInvalidadas($conx, $usuario_conectado);
                $resultadoscont = count($facturas);
                require("./views/facturacion_medicos/vFacturasInvalidadas.php");
                exit;
            } else {
                $facturas = $obj->seleccionarFacturasInvalidadasAdmin($conx);
                $resultadoscont = count($facturas);
                require("./views/facturacion_medicos/vFacturasInvalidadasAdmin.php");
            }
            exit;
        }
        $facturas = $obj->seleccionarFacturasInvalidadas($conx, $usuario_conectado);
        $resultadoscont = count($facturas);
        $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
        if (!$validarPermiso) {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            exit;
        } else {
            require("./views/facturacion_medicos/vFacturasInvalidadas.php");
        }
        // require("./views/facturacion_medicos/vFacturasInvalidadas.php");
        break;
    case 37: //Vista de reportes de medicos
        if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
            if ($facturacion_permiso === true) {
                require("./views/facturacion_medicos/vReportesMedicos.php");
            } else {
                require("./views/facturacion_medicos/vReportesMedicosAdmin.php");
            }
            exit;
        } else {
            $validarPermiso = $obj->validarAccesoFacturacionMedicos($conx, $usuario_conectado);
            if (!$validarPermiso) {
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
                exit;
            } else {
                require("./views/facturacion_medicos/vReportesMedicos.php");
            }
        }

        break;
    case 38: //Vista de usuarios con acceso a facturacion
        if ($idrol == 1) {
            if ($facturacion_permiso === true) {
                //Vista normal
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            } else {
                //Vista administrador
                $usuariosFacturacion = $obj->seleccionarUsuarios($conx);
                require("./views/facturacion_medicos/vUsuariosFacturacion.php");
            }
            exit;
        } else {
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
        }
        break;
    case 39: // Vista de modificar acceso a crear facturas
        $id = $_GET['id'] ?? '';
        if ($idrol == 1) {
            if ($facturacion_permiso === true) {
                //Vista normal
                echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
            } else {
                //Vista administrador
                $facturacion = $obj->seleccionarFacturacionUsuario($conx, $id);
                require("./views/facturacion_medicos/vModificarAcceso.php");
            }
        } else {
            //Vista normal
            echo "<script>alert('Actualmente, no posee los permisos necesarios para acceder a esta área. Para solicitar el acceso, le pedimos amablemente ponerse en contacto con el departamento de Administración o Atención a Médicos'); window.location.href='index.php?acc=inicio';</script>";
        }
        break;
    case 40: //Logica para modificar acceso a facturacion
        $id = $_POST['id_usuario'] ?? '';
        $facturacion = $_POST['facturacion'];
        $obj->updateAccesoFacturacion($conx, $facturacion, $id);
        if ($obj) {
            echo "<script>alert('Permisos actualizados correctamente'); top.location.href='index.php?acc=vUsuariosFacturacion';</script>";
        }
        break;
    default:
        echo "Accion no encontrada";
        break;
}
?>

