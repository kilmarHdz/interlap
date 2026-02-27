<?php

class mFacturacionMedicos
{
    //variable de conexion
    private $conx;
    //funcion principal
    public function seleccionarFacturas($conx, $usuario_conectado)
    {
        //query
        $query = "SELECT * FROM facturacion_medicos WHERE usuario = ? AND dte_invalidado != 's'";
        //ejecutar query
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuario_conectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        //array de resultados
        $resultadosArray = array();
        //fetch array asociativo
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        //retornar resultados
        return $resultadosArray;
    }
    public function seleccionarFacturasAdmin($conx)
    {
        //query
        $query = "SELECT * FROM facturacion_medicos WHERE dte_invalidado != 's'";
        //ejecutar query
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        //array de resultados
        $resultadosArray = array();
        //fetch array asociativo
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        //retornar resultados
        return $resultadosArray;
    }
    //seleccionar cliente
    public function seleccionarCliente($conx, $clienteid)
    {
        $query = "SELECT nombre FROM clientes_medicos WHERE id=?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $clienteid);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        if ($row) {
            return $row['nombre'];
        } else {
            return 'Cliente no encontrado';
        }
    }
    function select_clientes($conx, $id_cliente)
    {
        // Definir la consulta SQL
        $sql = "SELECT * FROM clientes_medicos WHERE id = ?";
        // Preparar la consulta
        $stmt = $conx->prepare($sql);
        // bind param
        $stmt->bind_param('s', $id_cliente);
        // Ejecutar la consulta
        $stmt->execute();
        // Obtener el resultado
        $resultado = $stmt->get_result();
        // Inicializar un array para almacenar los resultados
        $data = array();
        // Verificar si la consulta devolvió resultados
        if ($resultado->num_rows > 0) {
            // Obtener todos los resultados en un array asociativo
            $data = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        // Devolver el array con los resultados (vacío si no hay resultados)
        return $data;
    }
    function select_pacientes($conx, $pid)
    {
        // Definir la consulta SQL
        $sql = "SELECT * FROM pacientes WHERE pid = ?";
        // Preparar la consulta
        $stmt = $conx->prepare($sql);
        // bind param
        $stmt->bind_param('s', $pid);
        // Ejecutar la consulta
        $stmt->execute();
        // Obtener el resultado
        $resultado = $stmt->get_result();
        // Inicializar un array para almacenar los resultados
        $data = array();
        // Verificar si la consulta devolvió resultados
        if ($resultado->num_rows > 0) {
            // Obtener todos los resultados en un array asociativo
            $data = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        // Devolver el array con los resultados (vacío si no hay resultados)
        return $data;
    }
    //seleccionar paciente
    public function seleccionarPaciente($conx, $pacienteid)
    {
        $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pacienteid);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        if ($row) {
            $nombre = trim($row['nombre1'] . ' ' . $row['nombre2'] . ' ' . $row['apellido1'] . ' ' . $row['apellido2']);
            return $nombre;
        } else {
            return 'Paciente no encontrado';
        }
    }
    //seleccionar monto
    public function seleccionarMontoFactura($conx, $facturaid)
    {
        $query = "SELECT * FROM facturacion_medicos2 WHERE facturaid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $facturaid);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $monto = 0;
        while ($row = $resultado->fetch_assoc()) {
            $cantidad = $row['cantidad'];
            $precio = $row['precio'];
            $monto += $cantidad * $precio;
        }
        return $monto;
    }
    //seleccionar servicios
    public function seleccionarServicios($conx, $usuarioconectado)
    {
        // $query = "SELECT * FROM servicios_medicos WHERE usuario = ?";
        $query = "SELECT * FROM servicios_medicos 
            WHERE usuario = ? OR usuario IN (SELECT login FROM usuarios WHERE id_rol IN (1,2,9))";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuarioconectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar servicio por id
    public function seleccionarServicioPorId($conx, $id)
    {
        $query = "SELECT * FROM servicios_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row;
    }
    //modificar servicio
    public function modificarServicio($conx, $id, $codigo, $nombre, $descripcion, $precio)
    {
        $query = "UPDATE servicios_medicos SET codigo = ?, nombre = ?, descripcion = ?, precio = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssdi", $codigo, $nombre, $descripcion, $precio, $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //eliminar servicio
    public function eliminarServicio($conx, $id)
    {
        $query = "DELETE FROM servicios_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //agregar servicio
    public function AgregarServicioMedico($conx, $codigo, $nombre, $descripcion, $precio, $usuario)
    {
        $query = "INSERT INTO servicios_medicos (codigo, nombre, descripcion, precio, usuario) VALUES (?, ?, ?, ?, ?)";
        $consulta = $conx->prepare($query);
        // $usuario = $_SESSION['vsUser'];
        $consulta->bind_param("sssis", $codigo, $nombre, $descripcion, $precio, $usuario);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //seleccionar productos
    public function seleccionarProductos($conx, $usuarioconectado)
    {
        $query = "SELECT * FROM productos_medicos WHERE (usuario = ? OR usuario = 'gerencia') order by id desc";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuarioconectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //agregar productos
    public function AgregarProductoMedico($conx, $nombre, $proveedor, $cantidad, $stockminimo, $costo, $ventaconiva, $descripcion, $codigo, $usuario)
    {
        $query = "INSERT INTO productos_medicos (codigo, nombre, proveedor, cantidad, stockminimo, costo, precio, descripcion, usuario, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'y')";
        $consulta = $conx->prepare($query);
        // $usuario = $_SESSION['vsUser'];
        $consulta->bind_param("sssiiddss", $codigo, $nombre, $proveedor, $cantidad, $stockminimo, $costo, $ventaconiva, $descripcion, $usuario);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //seleccionar producto por id
    public function seleccionarProductoPorId($conx, $id)
    {
        $query = "SELECT * FROM productos_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row;
    }
    //modificar producto
    public function modificarProductoMedico($conx, $id, $codigo, $nombre, $descripcion, $cantidad, $stockminimo, $costo, $ventaconiva, $usuario)
    {
        $query = "UPDATE productos_medicos SET codigo = ?, nombre = ?, descripcion = ?, cantidad = ?, stockminimo = ?, costo = ?, precio = ?, modificado_por = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sssdiidsi", $codigo, $nombre, $descripcion, $cantidad, $stockminimo, $costo, $ventaconiva, $usuario, $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //eliminar producto
    public function eliminarProducto($conx, $id)
    {
        $query = "DELETE FROM productos_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //desactivar producto
    public function desactivarProducto($conx, $id)
    {
        $query = "UPDATE productos_medicos SET activo = 'n' WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //activar producto
    public function activarProducto($conx, $id)
    {
        $query = "UPDATE productos_medicos SET activo = 'y' WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //seleccionar emisor
    public function seleccionarEmisores($conx, $usuarioconectado)
    {
        $query = "SELECT * FROM emisor_mh_medicos WHERE agregado_por = ? order by id desc limit 1";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuarioconectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar tipo de establecimiento
    public function seleccionarTipoEstablecimientos($conx)
    {
        $query = "SELECT * FROM tipo_establecimiento";
        $resultado = mysqli_query($conx, $query);
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar departamentos
    public function seleccionarDepartamentos($conx)
    {
        $query = "SELECT * FROM departamentos_dte";
        $resultado = mysqli_query($conx, $query);
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar municipios segun departamento
    public function seleccionarMunicipiosPorDepartamento($conx, $departamento)
    {
        $query = "SELECT * FROM municipios_dte WHERE id_departamento = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $departamento);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //agregar emisor
    public function agregarEmisor($conx, $nombre, $nit, $nrc, $codigoactividad, $descripcionactividad, $telefono, $correo, $nombrecomercial, $tipoestablecimiento, $direccion, $departamento, $municipio, $codigoestablecimientomh, $codigoestablecimiento, $codigopuntoventamh, $codigopuntoventa, $agregador_por, $ambiente)
    {
        $query = "INSERT INTO emisor_mh_medicos (nombre, nit, nrc, codigo_actividad, descripcion_actividad, telefono, correo, nombre_comercial, tipo_establecimiento, complemento, departamento, municipio, codigo_est_mh, codigo_est, codigo_punto_venta_mh, codigo_punto_venta, agregado_por, ambiente) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssssssssssssssssss", $nombre, $nit, $nrc, $codigoactividad, $descripcionactividad, $telefono, $correo, $nombrecomercial, $tipoestablecimiento, $direccion, $departamento, $municipio, $codigoestablecimientomh, $codigoestablecimiento, $codigopuntoventamh, $codigopuntoventa, $agregador_por, $ambiente);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //seleccionar emisor por id
    public function seleccionarEmisorPorId($conx, $id)
    {
        $query = "SELECT * FROM emisor_mh_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row;
    }
    //modificar emisor
    public function modificarEmisor($conx, $nombre, $nit, $nrc, $codigoactividad, $descripcionactividad, $telefono, $correo, $nombrecomercial, $tipoestablecimiento, $complemento, $departamento, $municipio, $codigoestablecimientomh, $codigoestablecimiento, $codigopuntodeventamh, $codigopuntoventa, $ambiente, $id)
    {
        $query = "UPDATE emisor_mh_medicos SET nombre = ?, nit = ?, nrc = ?, codigo_actividad = ?, descripcion_actividad = ?, telefono = ?, correo = ?, 
        nombre_comercial = ?, tipo_establecimiento = ?, codigo_est_mh = ?, 
        codigo_est = ?, codigo_punto_venta_mh = ?, codigo_punto_venta = ?, 
        municipio = ?, departamento = ?, complemento = ?, ambiente = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param(
            "ssssssssssssssssss",
            $nombre,
            $nit,
            $nrc,
            $codigoactividad,
            $descripcionactividad,
            $telefono,
            $correo,
            $nombrecomercial,
            $tipoestablecimiento,
            $codigoestablecimientomh,
            $codigoestablecimiento,
            $codigopuntodeventamh,
            $codigopuntoventa,
            $municipio,
            $departamento,
            $complemento,
            $ambiente,
            $id
        );
        return $consulta->execute();
    }
    //eliminar emisor
    public function eliminarEmisor($conx, $id)
    {
        $query = "DELETE FROM emisor_mh_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //seleccionar nombre departamento
    public function seleccionarNombreDepartamento($conx, $id)
    {
        $query = "SELECT * FROM departamentos_dte WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row;
    }
    //seleccionar nombre municipio
    public function seleccionarNombreMunicipio($conx, $departamento, $municipio)
    {
        $query = "SELECT * FROM municipios_dte WHERE id_departamento = ? AND codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ss", $departamento, $municipio);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row;
    }
    //seleccionar nombre tipo establecimiento
    public function seleccionarNombreTipoEstablecimiento($conx, $id)
    {
        $query = "SELECT * FROM tipo_establecimiento WHERE codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['nombre'] ?? '';
    }
    //ultimo id de factura
    public function traerUltimoIdFactura($conx)
    {
        $query = "SELECT id FROM facturacion_medicos ORDER BY id DESC LIMIT 1";
        $resultado = mysqli_query($conx, $query);
        $row = mysqli_fetch_assoc($resultado);
        if ($row) {
            return $row['id'] + 1;
        }
    }
    //insertar factura vacia
    public function insertarFacturaVacia($conx, $usuario)
    {
        $query = "INSERT INTO facturacion_medicos (cliente, tipocliente, paciente, pid, tipofactura, tipopago, descuento, 
        fecha, usuario, fechaimpresion, retencion, depositada, pagada, facturareal) 
        VALUES (0, '', '', '','Consumidor Final', 'Contado','', NOW(), ?, NOW(), 'n', 'n', 'n', '')";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuario);
        $resultado = $consulta->execute();
        if ($resultado) {
            return $conx->insert_id;
        } else {
            return false;
        }
    }
    //seleccionar factura por id
    public function seleccionarFacturaPorId($conx, $id)
    {
        $query = "SELECT * FROM facturacion_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row;
    }
    //actualizar tiopofactura
    public function actualizarTipoFactura($conx, $tipofactura, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET tipofactura = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $tipofactura, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //actualizar tipopago
    public function actualizarTipoPago($conx, $tipopago, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET tipopago = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $tipopago, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //actualizar descuento
    public function actualizarDescuento($conx, $descuento, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET descuento = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("di", $descuento, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //buscar cliente para factura medicos
    public function buscarClienteFacturaMedicos($conx, $cliente, $usuarioconectado)
    {
        $like = "%" . $cliente . "%";
        // Obtener los usuarios con roles administrativos (1,2,9)
        $query_roles = "SELECT login FROM usuarios WHERE id_rol IN (1,2,9)";
        $result_roles = $conx->query($query_roles);
        $admin_users = array();
        while ($row = $result_roles->fetch_assoc()) {
            $admin_users[] = $row['login'];
        }
        // Construir placeholders para los usuarios admin
        $placeholders = implode(',', array_fill(0, count($admin_users), '?'));
        // Consulta principal: clientes del usuario conectado o de usuarios admin
        $query = "SELECT id, nombre FROM clientes_medicos WHERE nombre LIKE ? AND (usuario = ?";
        if (count($admin_users) > 0) {
            $query .= " OR usuario IN ($placeholders)";
        }
        $query .= ") LIMIT 10";
        $consulta = $conx->prepare($query);
        // Bind params dinámico
        $types = "s" . str_repeat("s", 1 + count($admin_users));
        $params = array_merge(array($like, $usuarioconectado), $admin_users);
        $consulta_params = [];
        $consulta_params[] = &$types;
        foreach ($params as $key => $value) {
            $consulta_params[] = &$params[$key];
        }
        call_user_func_array(array($consulta, 'bind_param'), $consulta_params);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    //actualizar cliente
    public function actualizarClienteFacturaMedicos($conx, $idcliente, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET cliente = ?, tipocliente = 'np' WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $idcliente, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //buscar paciente para factura medicos
    public function buscarPacienteFacturaMedicos($conx, $paciente){
        $like = "%" . $paciente . "%";
        $query = "SELECT pid AS id, 
                CONCAT(nombre1, ' ', nombre2, ' ', apellido1, ' ', apellido2) AS nombre, 
                'p' as tipo 
                FROM pacientes 
                WHERE (CONCAT(nombre1, ' ', nombre2, ' ', apellido1, ' ', apellido2) LIKE ?) OR (CONCAT(nombre1, ' ', apellido1) LIKE ?) 
                LIMIT 10";

        $consulta = $conx->prepare($query);
        
        // Solo un parámetro "s" porque solo hay un "?"
        $consulta->bind_param("ss", $like, $like);
        $consulta->execute();
        
        $resultado = $consulta->get_result();
        $resultadosArray = array();

        // Usamos el método del objeto resultado para ser consistentes
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }

        return $resultadosArray;
    }
    //actualizar paciente
    public function actualizarNombrePacienteFacturaMedicos($conx, $pacientename, $idpaciente, $tipopaciente, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET paciente = ?, pid = ?, tipocliente = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sisi", $pacientename, $idpaciente, $tipopaciente, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //actualizar fecha impresion
    public function actualizarFechaImpresion($conx, $fecha_impresion, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET fechaimpresion = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $fecha_impresion, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //actualizar retencion
    public function actualizarRetencion($conx, $retencion, $idfactura)
    {
        $query = "UPDATE facturacion_medicos SET retencion = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $retencion, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //cargar contenido de factura
    public function cargarContenidoFactura($conx, $idfactura)
    {
        $query = "SELECT * FROM facturacion_medicos2 WHERE facturaid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $idfactura);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //buscar productos o servicios para factura medicos
    public function buscarItemFacturaMedicos($conx, $item, $usuarioconectado)
    {
        $like = "%" . $item . "%";
        $query = "
            SELECT 's' AS tipoitem, id, codigo, nombre, precio 
            FROM servicios_medicos 
            WHERE (nombre LIKE ? OR codigo LIKE ?) 
                AND (usuario = ? OR usuario IN (SELECT login FROM usuarios WHERE id_rol IN (1,2,9)))
            LIMIT 10
        ";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("sss", $like, $like, $usuarioconectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = mysqli_fetch_assoc($resultado)) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    //funcion de buscar servicios en factura para rol 1 y 9
    public function buscarItemFacturaMedicosAdmin($conx, $item)
    {
        $like = "%" . $item . "%";
        $query = "
            SELECT 's' AS tipoitem, id, codigo, nombre, precio 
            FROM servicios_medicos 
            WHERE (nombre LIKE ? OR codigo LIKE ?)
            LIMIT 10
        ";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ss", $like, $like);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    //insertar en facturacion_medicos2
    public function insertarDatosFacturacionMedicos2($conx, $idfactura, $codigoproducto, $tipoitem, $fila, $precio)
    {
        //verificar si el producto o servicio ya existe en la factura
        $query = "SELECT * FROM facturacion_medicos2 WHERE facturaid = ? AND codigo = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("is", $idfactura, $codigoproducto);
        $consulta->execute();
        $resultado = $consulta->get_result();
        if ($resultado->num_rows > 0) {
            //si existe, actualizar cantidad
            $row = $resultado->fetch_assoc();
            $nuevacantidad = $row['cantidad'] + 1;
            $queryupdate = "UPDATE facturacion_medicos2 SET cantidad = ? WHERE id = ?";
            $consultaupdate = $conx->prepare($queryupdate);
            $consultaupdate->bind_param("ii", $nuevacantidad, $row['id']);
            return $consultaupdate->execute();
        } else {
            //si no existe, insertar nuevo
            $cantidad = 1;
            $queryinsert = "INSERT INTO facturacion_medicos2 (facturaid, codigo, item, tipoitem, cantidad, precio) VALUES (?, ?, ?, ?, ?, ?)";
            $consultainsert = $conx->prepare($queryinsert);
            $consultainsert->bind_param("issssd", $idfactura, $codigoproducto, $fila, $tipoitem, $cantidad, $precio);
            return $consultainsert->execute();
        }
    }
    //nombre producto x id
    public function nombreProductoPorId($conx, $id)
    {
        $query = "SELECT nombre FROM productos_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['nombre'] ?? 'Producto no encontrado';
    }
    //nombre servicio x id
    public function nombreServicioPorId($conx, $id)
    {
        $query = "SELECT nombre FROM servicios_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['nombre'] ?? 'Servicio no encontrado';
    }
    //eliminar item de factura
    public function eliminarItemFacturaMedicos($conx, $idfactura, $fila)
    {
        $query = "DELETE FROM facturacion_medicos2 WHERE facturaid = ? AND item = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $idfactura, $fila);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //funcion para generar el codigo del servicio medico
    public function generarCodigoServicioMedico($conx)
    {
        $query = "SELECT MAX(CAST(SUBSTRING(codigo, 2) AS UNSIGNED)) as max_codigo FROM servicios_medicos WHERE codigo LIKE 'M%'";
        $resultado = $conx->query($query);
        $row = $resultado->fetch_assoc();
        $max = $row['max_codigo'] ?? 0;
        $nuevo_num = (int)$max + 1;
        $codigo = 'M' . str_pad($nuevo_num, 4, '0', STR_PAD_LEFT);

        // Verificar que no exista
        $query_check = "SELECT COUNT(*) as total FROM servicios_medicos WHERE codigo = ?";
        $consulta_check = $conx->prepare($query_check);
        $consulta_check->bind_param("s", $codigo);
        $consulta_check->execute();
        $resultado_check = $consulta_check->get_result();
        $row_check = $resultado_check->fetch_assoc();
        if ($row_check['total'] == 0) {
            return $codigo;
        } else {
            // Si existe, intentar el siguiente
            $nuevo_num++;
            $codigo = 'M' . str_pad($nuevo_num, 4, '0', STR_PAD_LEFT);
            return $codigo;
        }
    }
    //traer retencion de factura
    public function traerRetencionFactura($conx, $idfactura)
    {
        $query = "SELECT retencion FROM facturacion_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $idfactura);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['retencion'] ?? 'n';
    }
    //traer descuento de factura
    public function traerDescuentoFactura($conx, $idfactura)
    {
        $query = "SELECT descuento FROM facturacion_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $idfactura);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['descuento'] ?? 0;
    }
    //traer tarjetas, cuentas de banco
    public function seleccionarTarjetas($conx)
    {
        $query = "SELECT * FROM tarjetas";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $array = array();
        while ($row = $resultado->fetch_assoc()) {
            $array[] = $row;
        }
        return $array;
    }
    //numero de cuentasdebanco
    public function seleccionarCuentaBanco($conx, $id)
    {
        $query = "SELECT numero FROM cuentasdebanco WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['numero'] ?? '';
    }
    //actualizar precio en factura medicos 2
    public function actualizarPrecioItemFacturaMedicos($conx, $idfactura, $fila, $precio)
    {
        $query = "UPDATE facturacion_medicos2 SET precio = ? WHERE facturaid = ? AND item = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("dii", $precio, $idfactura, $fila);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //actualizar cantidad en factura medicos 2
    public function actualizarCantidadItemFacturaMedicos($conx, $idfactura, $fila, $cantidad)
    {
        $query = "UPDATE facturacion_medicos2 SET cantidad = ? WHERE facturaid = ? AND item = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("dii", $cantidad, $idfactura, $fila);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //actualizar nombre item en factura medicos 2
    public function actualizarNombreItemFacturaMedicos($conx, $iditem, $nombre)
    {
        $query = "UPDATE facturacion_medicos2 SET item='', codigo='', nombre = ? where id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("si", $nombre, $iditem);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //traer id de item en facturacion medicos 2
    public function traerIdItemFacturaMedicos($conx, $idfactura, $fila)
    {
        $query = "SELECT id FROM facturacion_medicos2 WHERE facturaid = ? AND item = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ii", $idfactura, $fila);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['id'] ?? 0;
    }
    //pagar factura medicos
    public function pagarFacturaMedicos($conx, $idfactura, $depositada)
    {
        $pagada = 's';
        $query = "UPDATE facturacion_medicos SET pagada = ?, depositada = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssi", $pagada, $depositada, $idfactura);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //eliminar factura medicos
    public function eliminarFacturaMedicos($conx, $idfactura)
    {
        //eliminar items de factura
        $querydetalles = "DELETE FROM facturacion_medicos2 WHERE facturaid = ?";
        $consultadetalles = $conx->prepare($querydetalles);
        $consultadetalles->bind_param("i", $idfactura);
        $consultadetalles->execute();
        //eliminar factura
        $queryfactura = "DELETE FROM facturacion_medicos WHERE id = ?";
        $consultafactura = $conx->prepare($queryfactura);
        $consultafactura->bind_param("i", $idfactura);
        $resultado = $consultafactura->execute();
        return $resultado;
    }
    //seleccionar clientes privados
    public function seleccionarClientesPrivados($conx, $usuario_conectado)
    {
        $query = "SELECT * from clientes_medicos WHERE usuario = ?
        OR usuario IN (SELECT login FROM usuarios WHERE id_rol IN (1,2,9))";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuario_conectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //eliminar clientes privados
    public function eliminarClientePrivado($conx, $id)
    {
        $query = "DELETE FROM clientes_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    //buscar departamentos
    public function buscarDepartamentos($conx)
    {
        $query = "SELECT * FROM departamentos_dte";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = mysqli_fetch_assoc($resultado)) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    //buscar prefijos
    public function seleccionarPrefijosTelefonicos($conx)
    {
        $query = "SELECT * FROM prefijo_paises";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = mysqli_fetch_assoc($resultado)) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    //agregar cliente privado natural
    public function agregarClientePrivadoNatural(
        $conx,
        $nombre,
        $tipodocumento,
        $dui,
        $pasaporte,
        $documento_ca,
        $telefono1,
        $telefono2,
        $direccion,
        $email,
        $emailfacturacion,
        $nit,
        $registro,
        $actividadeconomica,
        $codactividadeconomica,
        $pais1,
        $departamento,
        $municipio,
        $prefijo1,
        $prefijo2,
        $usuario,
        $municipio_name,
        $departamento_name,
        $actividadeconomica2
    ) {

        $tipo_persona = 'Persona Natural';
        $query = "INSERT INTO clientes_medicos (nombre, registro, nit, giro, codigo_actividad, 
        actividad_economica, prefijo1, tel1, prefijo2, tel2, direccion, ciudad, departamento, 
        cod_municipio, cod_departamento, pais, email, email_facturacion, fecha, usuario, dui, 
        pasaporte, documento_ca, tipo_persona, tipo_documento)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $consulta = $conx->prepare($query);
        $fecha = date('Y-m-d');
        $consulta->bind_param(
            'sssssssssssssssssssssssss',
            $nombre,             //1
            $registro,           //2
            $nit,                //3
            $actividadeconomica2, //4
            $codactividadeconomica, //5
            $actividadeconomica, //6
            $prefijo1,           //7
            $telefono1,          //8
            $prefijo2,           //9
            $telefono2,          //10
            $direccion,          //11
            $municipio_name,     //12
            $departamento_name,  //13
            $municipio,          //14
            $departamento,       //15
            $pais1,              //16
            $email,              //17
            $emailfacturacion,   //18
            $fecha,              //19
            $usuario,            //20
            $dui,                //21
            $pasaporte,          //22
            $documento_ca,       //23
            $tipo_persona,       //24
            $tipodocumento       //25
        );


        $resultado = $consulta->execute();
        return $resultado;
    }
    //agregar cliente privado juridico
    public function agregarClientePrivadoJuridico(
        $conx,
        $cliente,
        $registro,
        $giro,
        $codigoactividad,
        $direccion,
        $pais1,
        $departamento,
        $municipio,
        $nombrecontacto,
        $telefonocontacto,
        $prefijo1,
        $telefono,
        $prefijo2,
        $telefono2,
        $prefijo3,
        $email,
        $emailfacturacion,
        $nit,
        $actividad_nombre,
        $usuario,
        $municipio_name,
        $departamento_name
    ) {
        $query = "INSERT INTO clientes_medicos (
            nombre, registro, nit, giro, codigo_actividad, actividad_economica,
            prefijo1, tel1, prefijo2, tel2, direccion, ciudad, departamento, 
            cod_municipio, cod_departamento, pais, prefijo3,
            telefono_contacto, email, email_facturacion, fecha, usuario, tipo_persona, nombre_contacto
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $tipo_persona = 'Persona Juridica';
        $consulta = $conx->prepare($query);
        $fecha = date('Y-m-d');
        $consulta->bind_param(
            'ssssssssssssssssssssssss',
            $cliente,
            $registro,
            $nit,
            $giro,
            $codigoactividad,
            $actividad_nombre,
            $prefijo2,
            $telefono,
            $prefijo3,
            $telefono2,
            $direccion,
            $municipio_name,
            $departamento_name,
            $municipio,
            $departamento,
            $pais1,
            $prefijo1,
            $telefonocontacto,
            $email,
            $emailfacturacion,
            $fecha,
            $usuario,
            $tipo_persona,
            $nombrecontacto
        );
        $resultado = $consulta->execute();
        return $resultado;
    }
    public function seleccionarClientePrivadoPorId($conx, $id)
    {
        $query = "SELECT * FROM clientes_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param('i', $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        return $resultado->fetch_assoc();
    }
    //actualizar cliete privados

    public function modificarClientePrivado($conx, $id, $tipopersona, $nombre, $tipodocumento, $dui, $pasaporte, $documento_ca, $nit, $registro, $giro, $codigoactividad, $actividad_nombre, $departamento_name, $municipio_name, $direccion, $pais, $departamento, $municipio, $prefijo1, $telefono1, $prefijo2, $telefono2, $email, $emailfacturacion, $nombre_contacto, $prefijo_contacto, $telefono_contacto)
    {
        $query = "UPDATE clientes_medicos SET nombre = ?, registro = ?, nit = ?, giro = ?, 
        codigo_actividad = ?, actividad_economica = ?, prefijo1 = ?, tel1 = ?, 
        prefijo2 = ?, tel2 = ?, direccion = ?, ciudad = ?, departamento = ?, cod_municipio = ?, cod_departamento = ?, pais = ?, 
        email = ?, email_facturacion = ?, tipo_persona = ?, tipo_documento = ?, dui = ?, pasaporte = ?, documento_ca = ?, 
        prefijo3 = ?, telefono_contacto = ?, nombre_contacto = ? WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param(
            "ssssssssssssssssssssssssssi",
            $nombre,
            $registro,
            $nit,
            $giro,
            $codigoactividad,
            $actividad_nombre,
            $prefijo1,
            $telefono1,
            $prefijo2,
            $telefono2,
            $direccion,
            $municipio_name,
            $departamento_name,
            $municipio,
            $departamento,
            $pais,
            $email,
            $emailfacturacion,
            $tipopersona,
            $tipodocumento,
            $dui,
            $pasaporte,
            $documento_ca,
            $prefijo_contacto,
            $telefono_contacto,
            $nombre_contacto,
            $id
        );
        $resultado = $consulta->execute();
        return $resultado;
    }
    //funcion buscar medico
    public function buscarMedico($conx, $medico)
    {
        $like = "%" . $medico . "%";
        $query = "SELECT id, CONCAT(nombre, ' ', apellido) AS nombre_completo, login, email, telefono,cel1,cel2,nit 
                  FROM usuarios 
                  WHERE CONCAT(nombre, ' ', apellido) LIKE ? 
                  LIMIT 10";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $like);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    // public function buscarMedico2($conx, $medico)
    // {
    //     $like = "%" . $medico . "%";
    //     $query = "SELECT 
    //             id, 
    //             CONCAT(nombre, ' ', apellido) AS nombre_completo, 
    //             login, 
    //             (SELECT id FROM medicos WHERE login = usuarios.login LIMIT 1) AS medico_id, 
    //             email, 
    //             telefono,
    //             cel1,
    //             cel2,
    //             nit 
    //           FROM usuarios 
    //           WHERE CONCAT(nombre, ' ', apellido) LIKE ? 
    //           LIMIT 10";
    //     $consulta = $conx->prepare($query);
    //     $consulta->bind_param("s", $like);
    //     $consulta->execute();
    //     $resultado = $consulta->get_result();
    //     $resultadosArray = array();
    //     while ($row = $resultado->fetch_assoc()) {
    //         $resultadosArray[] = $row;
    //     }
    //     return $resultadosArray;
    // }
    public function buscarMedico2($conx, $medico)
    {
        $like = "%" . $medico . "%";
        $query = "(SELECT 
            id, 
            nombre AS nombre_completo, 
            login, 
            id AS medico_id, 
            email, 
            telefono1,
            telefono2,
            nit,
            'medicos' AS origen
            FROM medicos 
            WHERE nombre LIKE ?) 
            UNION ALL
            (SELECT 
            u.id, 
            CONCAT(u.nombre, ' ', u.apellido) AS nombre_completo, 
            u.login, 
            u.id AS medico_id, 
            u.email, 
            u.telefono AS telefono1,
            u.cel1 AS telefono2,
            u.nit,
            'usuarios' AS origen
            FROM usuarios u
            WHERE (CONCAT(u.nombre, ' ', u.apellido) LIKE ?)
            AND u.id_rol IN (1,2,9) AND u.facturacion = 's')
            LIMIT 10
        ";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ss", $like, $like);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }

    //seleccionar servicios admin
    public function seleccionarServiciosAdmin($conx)
    {
        $query = "SELECT * FROM servicios_medicos ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar clientes privados admin
    public function seleccionarClientesPrivadosAdmin($conx)
    {
        $query = "SELECT * FROM clientes_medicos ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar emisor admin
    public function seleccionarEmisoresAdmin($conx)
    {
        $query = "SELECT * FROM emisor_mh_medicos ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar nombre medico
    public function seleccionarNombreMedico($conx, $login)
    {
        $query = "SELECT nombre, apellido FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $login);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['nombre'] . ' ' . $row['apellido'] ?? 'Medico no encontrado';
    }
    //validar si ya existe emisor
    public function validarSiExisteEmisor($conx, $agregado_por)
    {
        $query = "SELECT id FROM emisor_mh_medicos WHERE agregado_por = ? LIMIT 1";
        $stmt = $conx->prepare($query);
        $stmt->bind_param("s", $agregado_por);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_assoc();
        return $row['id'] ?? 0;
    }
    //valiar quien puede modificar servicios
    public function validarModificarServicio($conx, $usuario)
    {
        $sql = "SELECT id_rol FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param("s", $usuario);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        if (in_array($row['id_rol'], [1, 2, 9])) {
            return true; // Puede modificar
        } else {
            return false; // No puede modificar
        }
    }
    //buscar actividad economica
    public function buscarActividadEconomica($conx, $valor)
    {
        $like = "%" . $valor . "%";
        $query = "SELECT * FROM cods_actividad_economica WHERE codigo LIKE ? OR valor LIKE ? LIMIT 10";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ss", $like, $like);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //seleccionar pacientes por id
    public function seleccionarPacientePorId($conx, $pid)
    {
        $query = "SELECT * FROM pacientes WHERE pid = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $pid);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    //obtener tipo de venta
    public function obtenerTipoVenta($conx, $id)
    {
        $query = "SELECT tipofactura FROM facturacion_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        if ($row = $resultado->fetch_assoc()) {
            $factura = strtolower($row['tipofactura']);
            if ($factura == 'factura comercial') {
                return "No Gravada";
            }
        }
        return "Gravada";
    }
    //funcion para validar si tiene acceso al area de facturacion de medicos
    public function validarAccesoFacturacionMedicos($conx, $usuario)
    {
        // Obtener todos los login de usuarios con id_rol 5 o 6
        $query = "SELECT login FROM usuarios WHERE id_rol IN (5,6)";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $logins = [];
        while ($row = $resultado->fetch_assoc()) {
            $logins[] = $row['login'];
        }

        // Si el usuario está en la lista, verificar si tiene emisor asociado
        if (in_array($usuario, $logins)) {
            $queryEmisor = "SELECT id FROM emisor_mh_medicos WHERE agregado_por = ? LIMIT 1";
            $consultaEmisor = $conx->prepare($queryEmisor);
            $consultaEmisor->bind_param("s", $usuario);
            $consultaEmisor->execute();
            $resultadoEmisor = $consultaEmisor->get_result();
            if ($resultadoEmisor->fetch_assoc()) {
                return true; // Tiene acceso
            }
            return false; // No tiene acceso
        }
        // $queryRol = "SELECT id_rol FROM usuarios WHERE login = ?";
        // $consultaRol = $conx->prepare($queryRol);
        // $consultaRol->bind_param("s", $usuario);
        // $consultaRol->execute();
        // $resultadoRol = $consultaRol->get_result();
        // if ($row = $resultadoRol->fetch_assoc()) {
        //     if (in_array($row['id_rol'], [1, 2, 9])) {
        //         return true; // Tiene acceso
        //     }
        // }
        // return false; // No tiene acceso
    }

    //-------------------------------------------funciones de facturacion electronica--------------------------------------------//
    function IngresarDteFacturaProcesada(
        $conx,
        $id_factura,
        $ambiente,
        $tipo_dte,
        $numero_control,
        $codigo_generacion,
        $tipo_modelo,
        $tipo_operacion,
        $fecha_emision,
        $hora_emision,
        $tipo_moneda,
        $tipo_contingencia,
        $motivo_contingencia,
        $documento_relacionado,
        $otros_documentos,
        $venta_tercero,
        $nit,
        $nrc,
        $nombre_emisor,
        $codigo_actividad,
        $descripcion_actividad,
        $telefono_emisor,
        $correo_emisor,
        $nombre_comercial,
        $tipo_establecimiento,
        $codigo_est_mh,
        $codigo_est,
        $codigo_punto_venta_mh,
        $codigo_punto_venta,
        $emisor_municipio,
        $emisor_departamento,
        $emisor_complemento,
        $cod_actividad,
        $direccion,
        $nrc_receptor,
        $desc_actividad,
        $correo_receptor,
        $tipo_documento,
        $nombre,
        $telefono,
        $num_documento,
        $condicion_operacion,
        $total_iva,
        $saldo_favor,
        $num_pago_electronico,
        $total_no_sujeto,
        $tributos,
        $total_letras,
        $total_exenta,
        $sub_total_ventas,
        $total_gravada,
        $monto_total_operacion,
        $descuento_no_sujeto,
        $descuento_exento,
        $descuento_gravado,
        $porcentaje_descuento,
        $total_descuento,
        $sub_total,
        $iva_retenido,
        $retencion_renta,
        $total_no_gravado,
        $total_pagar,
        $periodo,
        $plazo,
        $monto_pago,
        $codigo,
        $referencia,
        $documento_entrega,
        $nombre_recibe,
        $observaciones,
        $placa_vehiculo,
        $nombre_entrega,
        $documento_recibe,
        $apendice,
        $firma,
        $sellado,
        $version,
        $ambiente_valid,
        $version_app,
        $estado,
        $cod_generacion,
        $sello_recibido,
        $fh_procesamiento,
        $clasificacion_msg,
        $codigo_msg,
        $descripcion_msg,
        $procesado_por
    ) {
        // Definir la consulta SQL
        $sql = "INSERT INTO facturacion_dte_medicos (id_factura, ambiente, tipo_dte, numero_control, codigo_generacion, tipo_modelo, tipo_operacion, fecha_emision, hora_emision, tipo_moneda, tipo_contingencia, motivo_contingencia, documento_relacionado, otros_documentos, venta_tercero, nit, nrc, nombre_emisor, codigo_actividad, descripcion_actividad, telefono_emisor, correo_emisor, nombre_comercial, tipo_establecimiento, codigo_est_mh, codigo_est, codigo_punto_venta_mh, codigo_punto_venta, emisor_municipio, emisor_departamento, emisor_complemento, cod_actividad, direccion, nrc_receptor, desc_actividad, correo_receptor, tipo_documento, nombre, telefono, num_documento, condicion_operacion, total_iva, saldo_favor, num_pago_electronico, total_no_sujeto, tributos, total_letras, total_exenta, sub_total_ventas, total_gravada, monto_total_operacion, descuento_no_sujeto, descuento_exento, descuento_gravado, porcentaje_descuento, total_descuento, sub_total, iva_retenido, retencion_renta, total_no_gravado, total_pagar, periodo, plazo, monto_pago, codigo, referencia, documento_entrega, nombre_recibe, observaciones, placa_vehiculo, nombre_entrega, documento_recibe, apendice, firma, sellado, version, ambiente_valid, version_app, estado, cod_generacion, sello_recibido, fh_procesamiento, clasificacion_msg, codigo_msg, descripcion_msg, procesado_por) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        // Preparar la consulta
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error al preparar la consulta: " . $conx->error);
        }
        // Asociamos variables
        $stmt->bind_param('issssiissssssssssssssssssisisssisssssssssddidisdddddddiddddddisdiissssssssiisissssssss', $id_factura, $ambiente, $tipo_dte, $numero_control, $codigo_generacion, $tipo_modelo, $tipo_operacion, $fecha_emision, $hora_emision, $tipo_moneda, $tipo_contingencia, $motivo_contingencia, $documento_relacionado, $otros_documentos, $venta_tercero, $nit, $nrc, $nombre_emisor, $codigo_actividad, $descripcion_actividad, $telefono_emisor, $correo_emisor, $nombre_comercial, $tipo_establecimiento, $codigo_est_mh, $codigo_est, $codigo_punto_venta_mh, $codigo_punto_venta, $emisor_municipio, $emisor_departamento, $emisor_complemento, $cod_actividad, $direccion, $nrc_receptor, $desc_actividad, $correo_receptor, $tipo_documento, $nombre, $telefono, $num_documento, $condicion_operacion, $total_iva, $saldo_favor, $num_pago_electronico, $total_no_sujeto, $tributos, $total_letras, $total_exenta, $sub_total_ventas, $total_gravada, $monto_total_operacion, $descuento_no_sujeto, $descuento_exento, $descuento_gravado, $porcentaje_descuento, $total_descuento, $sub_total, $iva_retenido, $retencion_renta, $total_no_gravado, $total_pagar, $periodo, $plazo, $monto_pago, $codigo, $referencia, $documento_entrega, $nombre_recibe, $observaciones, $placa_vehiculo, $nombre_entrega, $documento_recibe, $apendice, $firma, $sellado, $version, $ambiente_valid, $version_app, $estado, $cod_generacion, $sello_recibido, $fh_procesamiento, $clasificacion_msg, $codigo_msg, $descripcion_msg, $procesado_por);
        // Ejecutar la consulta
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error al ejecutar la consulta: " . $stmt->error);
        }
        // Cerrar la declaración
        $stmt->close();
        // Devolver resultados
        return $resultado;
    }
    public function ObtenerIDFacturaDteProcesada($conx)
    {
        $query = "SELECT * FROM facturacion_dte_medicos WHERE id = (SELECT MAX(id) FROM facturacion_dte_medicos)";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosDepto = $consulta->get_result();
        return $datosDepto;
    }
    function IngresarCuerpoDteFacturaProcesada($conx, $id_dte, $codigo_tributo, $descripcion, $unidad_medida, $codigo, $cantidad, $numero_item, $tributos, $iva_item, $monto_no_gravado, $precio_sugerido_venta, $monto_descuento, $monto_compra, $numero_documento, $precio_unitario, $venta_gravada, $venta_exenta, $venta_no_sujeta, $tipo_item)
    {
        // Definir la consulta SQL
        $sql = "INSERT INTO cuerpo_dte_medicos (id_dte, codigo_tributo, descripcion, unidad_medida, 
        codigo, cantidad, numero_item, tributos, iva_item, monto_no_gravado, precio_sugerido_venta, 
        monto_descuento, monto_compra, numero_documento, precio_unitario, venta_gravada, venta_exenta, venta_no_sujeta, tipo_item) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        // Preparar la consulta
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error al preparar la consulta: " . $conx->error);
        }

        // Asociamos variables
        $stmt->bind_param('isssiiisdddddidddds', $id_dte, $codigo_tributo, $descripcion, $unidad_medida, $codigo, $cantidad, $numero_item, $tributos, $iva_item, $monto_no_gravado, $precio_sugerido_venta, $monto_descuento, $monto_compra, $numero_documento, $precio_unitario, $venta_gravada, $venta_exenta, $venta_no_sujeta, $tipo_item);

        // Ejecutar la consulta
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error al ejecutar la consulta: " . $stmt->error);
        }

        // Cerrar la declaración
        $stmt->close();

        // Devolver resultados
        return $resultado;
    }
    public function ActualizarFacturaProcesadaDte($conx, $id)
    {
        $query = "UPDATE facturacion_medicos SET dte_procesado = 's' WHERE id = '$id'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosFact = $consulta->get_result();
        return $datosFact;
    }
    public function verEstadoFactura($conx, $idfactura)
    {
        $query = "SELECT pagada FROM facturacion_medicos WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $idfactura);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['pagada'] ?? 'n';
    }
    //pruebas de estas funciones
    public function ObtenerDepartamentosDte($conx)
    {
        $query = "SELECT * FROM departamentos_dte";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosDepto = $consulta->get_result();
        return $datosDepto;
    }
    public function ObtenerMunicipiosDte($conx, $id)
    {
        $query = "SELECT * FROM municipios_dte WHERE id_departamento = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $datosMuni = $consulta->get_result();
        return $datosMuni;
    }
    public function ObtenerFacturacionDteID($conx, $id)
    {
        $query = "SELECT * FROM facturacion_dte_medicos WHERE id_factura = '$id'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosDte = $consulta->get_result();
        return $datosDte;
    }
    function InvalidarDteFacturaProcesada($conx, $version, $ambiente_valid, $version_app, $estado, $cod_generacion, $sello_recibido, $fh_procesamiento, $clasificacion_msg, $codigo_msg, $descripcion_msg, $invalidado_por, $id)
    {
        // Definir la consulta SQL
        $sql = "UPDATE facturacion_dte_medicos SET version = ?, ambiente_valid = ?, version_app = ?, estado = ?, cod_generacion = ?, sello_recibido = ?, fh_procesamiento = ?, clasificacion_msg = ?, codigo_msg = ?, descripcion_msg = ?, invalidado_por = ? WHERE id = ?";

        // Preparar la consulta
        $stmt = $conx->prepare($sql);
        if (!$stmt) {
            die("Error al preparar la consulta: " . $conx->error);
        }

        // Asociamos variables
        $stmt->bind_param('isissssssssi', $version, $ambiente_valid, $version_app, $estado, $cod_generacion, $sello_recibido, $fh_procesamiento, $clasificacion_msg, $codigo_msg, $descripcion_msg, $invalidado_por, $id);

        // Ejecutar la consulta
        $resultado = $stmt->execute();
        if (!$resultado) {
            die("Error al ejecutar la consulta: " . $stmt->error);
        }

        // Cerrar la declaración
        $stmt->close();

        // Devolver resultados
        return $resultado;
    }
    public function InvalidarFacturaProcesadaDte($conx, $id)
    {
        $query = "UPDATE facturacion_medicos SET dte_invalidado = 's' WHERE id = '$id'";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $datosFact = $consulta->get_result();
        return $datosFact;
    }
    public function seleccionarFechaEmisionDTE($conx, $id)
    {
        $query = "SELECT fecha_emision FROM facturacion_dte_medicos WHERE id_factura = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['fecha_emision'] ?? '';
    }
    public function seleccionarNotasCredito($conx, $usuario_conectado)
    {
        $query = "SELECT * FROM facturacion_medicos WHERE tipofactura = 'CCF' AND dte_procesado = 's' AND dte_invalidado != 's' AND usuario = ? ORDER BY id DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuario_conectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    public function updateNcProcesado($conx, $id)
    {
        $sql = "UPDATE facturacion_medicos SET nc_procesado = 's' WHERE id = ?";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param('i', $id);
        $consulta->execute();
    }
    public function updateNdProcesado($conx, $id)
    {
        $sql = "UPDATE facturacion_medicos SET nd_procesado = 's' WHERE id = ?";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param('i', $id);
        $consulta->execute();
    }
    public function seleccionarNotasDebito($conx, $usuario_conectado)
    {
        $sql = "SELECT * FROM facturacion_medicos WHERE tipofactura = 'CCF' AND dte_procesado = 's' AND pagada = 's' AND dte_invalidado != 's' AND usuario = ? ORDER BY id DESC";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("s", $usuario_conectado);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $array = [];
        if ($resultado->num_rows > 0) {
            $array = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $array;
    }
    public function seleccionarNotasCreditoAdmin($conx)
    {
        $sql = "SELECT * FROM facturacion_medicos WHERE tipofactura = 'CCF' AND dte_procesado = 's' AND dte_invalidado != 's' ORDER BY id DESC";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $array = [];
        if ($resultado->num_rows > 0) {
            $array = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $array;
    }
    public function seleccionarNotasDebitoAdmin($conx)
    {
        $sql = "SELECT * FROM facturacion_medicos WHERE tipofactura = 'CCF' AND dte_procesado = 's' AND pagada = 's' AND dte_invalidado != 's' ORDER BY id DESC";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $array = [];
        if ($resultado->num_rows > 0) {
            $array = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $array;
    }
    public function consultarAmbiente($conx, $usuario_conectado)
    {
        $sql = "SELECT ambiente FROM emisor_mh_medicos WHERE agregado_por = ? LIMIT 1";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("s", $usuario_conectado);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_assoc();
        return $row['ambiente'] ?? '0';
    }
    public function seleccionarCredencialesMedicos($conx)
    {
        $sql = "SELECT * FROM credenciales_medicos ORDER BY id DESC";
        $stmt = $conx->prepare($sql);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    public function insertarCredencialesMedicos($conx, $usuario, $clave, $login)
    {
        $sql = "INSERT INTO credenciales_medicos (usuario, pwd, medico) VALUES (?, ?, ?)";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("sss", $usuario, $clave, $login);
        $resultado = $stmt->execute();
        return $resultado;
    }
    public function seleccionarCredencialPorId($conx, $id)
    {
        $sql = "SELECT * FROM credenciales_medicos WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }
    public function modificarCredencialesMedicos($conx, $id, $usuario, $pwd)
    {
        $sql = "UPDATE credenciales_medicos SET usuario = ?, pwd = ? WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("ssi", $usuario, $pwd, $id);
        $resultado = $stmt->execute();
        return $resultado;
    }
    public function modificarCredencialesMedicosSinPassword($conx, $id, $usuario)
    {
        $sql = "UPDATE credenciales_medicos SET usuario = ? WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("si", $usuario, $id);
        $resultado = $stmt->execute();
        return $resultado;
    }
    public function eliminarCredencialesMedicos($conx, $id)
    {
        $sql = "DELETE FROM credenciales_medicos WHERE id = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("i", $id);
        $resultado = $stmt->execute();
        return $resultado;
    }
    public function validarUsuarioCredenciales($conx, $usuario)
    {
        $sql = "SELECT COUNT(*) as total FROM credenciales_medicos WHERE medico = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_assoc();
        return $row['total'] ?? 0;
    }
    public function obtenerCredencialesPorUsuario($conx, $usuario)
    {
        $sql = "SELECT * FROM credenciales_medicos WHERE medico = ?";
        $stmt = $conx->prepare($sql);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }
    public function seleccionarFacturasInvalidadas($conx, $medico)
    {
        $query = "SELECT * FROM facturacion_medicos WHERE dte_invalidado = 's' AND usuario = ? ORDER BY fecha DESC";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $medico);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $array = [];
        if ($resultado->num_rows > 0) {
            $array = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $array;
    }
    public function seleccionarFacturasInvalidadasAdmin($conx)
    {
        $query = "SELECT * FROM facturacion_medicos WHERE dte_invalidado = 's' ORDER BY fecha DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $array = [];
        if ($resultado->num_rows > 0) {
            $array = $resultado->fetch_all(MYSQLI_ASSOC);
        }
        return $array;
    }
    public function validarAcceso2($conx, $usuario_conectado)
    {
        $query = "SELECT facturacion FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuario_conectado);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        if ($row['facturacion'] == 's') {
            return true; // Tiene acceso
        }
    }
    public function seleccionarUsuarios($conx)
    {
        $query = "SELECT u.id, u.nombre, u.apellido, u.login, u.id_rol, r.nombre_rol, u.facturacion 
              FROM usuarios u
              LEFT JOIN roles r ON r.id_rol = u.id_rol
              WHERE u.id_rol IN (1,2,9)
              AND u.login NOT IN ('quirofano2', 'quirofano1', 'cx', 'drarias')
              ORDER BY u.id DESC";
        $consulta = $conx->prepare($query);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_all(MYSQLI_ASSOC);
        return $row;
    }
    public function seleccionarFacturacionUsuario($conx, $id)
    {
        $query = "SELECT facturacion FROM usuarios WHERE id = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("i", $id);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['facturacion'] ?? '';
    }
    public function updateAccesoFacturacion($conx, $facturacion, $id)
    {
        $sql = "UPDATE usuarios SET facturacion = ? WHERE id = ?";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param('si', $facturacion, $id);
        $resultado = $consulta->execute();
        return $resultado;
    }
    public function obtenerIdRolPorUsuario($conx, $usuario)
    {
        $query = "SELECT id_rol FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("s", $usuario);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        return $row['id_rol'] ?? '';
    }
    public function validarAccionesCredenciales($conx, $usuario)
    {
        $sql = "SELECT id_rol FROM usuarios WHERE login = ?";
        $consulta = $conx->prepare($sql);
        $consulta->bind_param("s", $usuario);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $row = $resultado->fetch_assoc();
        if (in_array($row['id_rol'], [1])) {
            return true; // Puede modificar
        } else {
            return false; // No puede modificar
        }
    }
    public function buscarPacienteNoPaciente($conx, $paciente)
    {
        $like = "%" . $paciente . "%";
        $query = "
            (SELECT 
            pid AS id, 
            CONCAT(nombre1, ' ', nombre2, ' ', apellido1, ' ', apellido2) AS nombre, 
            'p' AS tipo 
             FROM pacientes 
             WHERE nombre1 LIKE ? OR nombre2 LIKE ? OR apellido1 LIKE ? OR apellido2 LIKE ? OR CONCAT(nombre1, ' ', nombre2, ' ', apellido1, ' ', apellido2) LIKE ?)
            UNION ALL
            (SELECT 
            pid AS id, 
            CONCAT(nombre1, ' ', nombre2, ' ', apellido1, ' ', apellido2) AS nombre, 
            'np' AS tipo 
             FROM pacientesno 
             WHERE nombre1 LIKE ? OR nombre2 LIKE ? OR apellido1 LIKE ? OR apellido2 LIKE ? OR CONCAT(nombre1, ' ', nombre2, ' ', apellido1, ' ', apellido2) LIKE ?)
            LIMIT 10
        ";
        $consulta = $conx->prepare($query);
        $consulta->bind_param("ssssssssss", $like, $like, $like, $like, $like, $like, $like, $like, $like, $like);
        $consulta->execute();
        $resultado = $consulta->get_result();
        $resultadosArray = array();
        while ($row = $resultado->fetch_assoc()) {
            $resultadosArray[] = $row;
        }
        return $resultadosArray;
    }
    public function usuarioCredencial($conx, $usuario)
    {
        $query = "SELECT usuario FROM credenciales_medicos WHERE medico = ?";
        $stmt = $conx->prepare($query);
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $row = $resultado->fetch_assoc();
        return $row['usuario'] ?? '';
    }
    public function obtenerNumControlPorFecha($conx, $desde, $hasta, $procesado_por)
    {
        $query = "SELECT numero_control FROM facturacion_dte_medicos WHERE fecha_emision BETWEEN ? AND ? AND procesado_por = ? ORDER BY id DESC";
        $stmt = $conx->prepare($query);
        $stmt->bind_param("sss", $desde, $hasta, $procesado_por);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $numeros = [];
        while ($row = $resultado->fetch_assoc()) {
            $numeros[] = $row['numero_control'];
        }
        return $numeros;
    }
}
