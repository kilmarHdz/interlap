<?php

    class Cargos{
        public function ObtenerPacienteExpID($conx, $pid){
            $query = "SELECT nombre1, nombre2, apellido1, apellido2, fechanac FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function ObtenerCantPacientesExpID($conx, $pid) {
            $query = "SELECT nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerCargosPacienteExpID($conx, $pid) {
            $query = "SELECT * FROM cargos WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCargos = $consulta->get_result();
            return $datosCargos;
        }

        public function ObtenerCantCargosPacienteExpID($conx, $pid) {
            $query = "SELECT * FROM cargos WHERE pid = ? ORDER BY fechacirugia DESC, id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosCantCargos = $consulta->get_result();
            $cantidadRegistros = $datosCantCargos->num_rows;
            return $cantidadRegistros;
        }

        public function AgregarCuentaPteExp($conx, $pid, $tipodecirugia, $habitacion, $fechacirugia, $fecha, $hora, $usuario){
            $sql="INSERT INTO cargos (pid, tipodecirugia, habitacion, fechacirugia, fecha, hora, usuario) VALUES ('$pid','$tipodecirugia','$habitacion','$fechacirugia','$fecha','$hora','$usuario')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerUltimaCuentaAdd($conx){
            $query = "SELECT max(id) AS id FROM cargos";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCuenta = $consulta->get_result();
            return $datosCuenta;
        }

        public function ObtenerCargosPacienteExpID2($conx, $id) {
            $query = "SELECT * FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCargos = $consulta->get_result();
            return $datosCargos;
        }

        public function ObtenerCantCargosPacienteExpID2($conx, $id) {
            $query = "SELECT * FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCantCargos = $consulta->get_result();
            $cantidadRegistros = $datosCantCargos->num_rows;
            return $cantidadRegistros;
        }

        public function ModificarCuentaPteExp($conx, $tipodecirugia, $habitacion, $fechacirugia, $id){
            $sql = "UPDATE cargos SET tipodecirugia = '$tipodecirugia', habitacion = '$habitacion', fechacirugia = '$fechacirugia' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerPIDPacExp($conx, $id) {
            $query = "SELECT pid FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCargos = $consulta->get_result();
            return $datosCargos;
        }

        public function EliminarCargos3($conx, $cuenta){
            $query = "DELETE FROM cargos3 WHERE cuenta = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $cuenta);
            $consulta->execute();
            $datosCargos3 = $consulta->get_result();
            return $datosCargos3;
        }

        public function EliminarCargos2($conx, $cuenta){
            $query = "DELETE FROM cargos2 WHERE cuenta = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $cuenta);
            $consulta->execute();
            $datosCargos2 = $consulta->get_result();
            return $datosCargos2;
        }

        public function EliminarCargos($conx, $id){
            $query = "DELETE FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCargos = $consulta->get_result();
            return $datosCargos;
        }

        public function ObtenerEstadoCargoID($conx, $id){
            $query = "SELECT activo, pid FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEstado = $consulta->get_result();
            return $datosEstado;
        }

        public function ObtenerCantEstadoCargoID($conx, $id) {
            $query = "SELECT activo, pid FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEstado = $consulta->get_result();
            $cantidadRegistros = $datosEstado->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerActivo($conx, $id) {
            $query = "SELECT activo FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosCargos = $consulta->get_result();
            return $datosCargos;
        }

        public function ModificarEstadoCuenta($conx, $activo, $id){
            $sql = "UPDATE cargos SET activo = '$activo' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ModificarFechaCuenta($conx, $hoy, $id){
            $sql = "UPDATE cargos SET fechacirugia = '$hoy' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function AgregarDescuentosCuentaCargos($conx, $des1, $desval1, $des2, $desval2, $des3, $desval3, $des4, $desval4, $des5, $desval5, $des6, $desval6, $des7, $desval7, $doexlab, $doexgab, $dohonorarios, $dootroscargos, $dosumar1, $dosumar2, $dosumar3, $dosumar4, $dosumar5, $dosumar6, $dosumar7, $id){
            $sql = "UPDATE cargos SET des1='$des1', desval1='$desval1', des2='$des2', desval2='$desval2', des3='$des3', desval3='$desval3', des4='$des4', desval4='$desval4', des5='$des5', desval5='$desval5', des6='$des6', desval6='$desval6', des7='$des7', desval7='$desval7', exlab='$doexlab', exgab='$doexgab', honorarios='$dohonorarios', otroscargos='$dootroscargos', sumar1='$dosumar1', sumar2='$dosumar2', sumar3='$dosumar3', sumar4='$dosumar4', sumar5='$dosumar5', sumar6='$dosumar6', sumar7='$dosumar7' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerCuentasBanco($conx){
            $query = "SELECT id, banco, numero FROM cuentasdebanco ORDER BY banco ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function ObtenerTarjetas($conx){
            $query = "SELECT id ,pos, cuenta FROM tarjetas ORDER BY pos DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosTarjeta = $consulta->get_result();
            return $datosTarjeta;
        }

        public function AgregarAbonoCuentaEfectivo($conx, $factura, $fechapago, $pago, $fecharegistro, $esteusuario, $observaciones, $hora, $cuentadebanco, $codigo){
            $sql="INSERT INTO cargos3 (cuenta, fechapago, monto, fecharegistro, usuario, observaciones, hora, depositada, tipopago, cuentadebanco, codigo) VALUES ('$factura','$fechapago','$pago','$fecharegistro','$esteusuario','$observaciones','$hora','s','Contado','$cuentadebanco','$codigo')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerSaldoCuentaBanco($conx, $cuentadebanco){
            $query = "SELECT saldo FROM cuentasdebanco WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $cuentadebanco);
            $consulta->execute();
            $datosSaldo = $consulta->get_result();
            return $datosSaldo;
        }

        public function ActualizarSaldoCuenta($conx, $nuevosaldocuenta, $cuentadebanco){
            $sql = "UPDATE cuentasdebanco SET saldo = '$nuevosaldocuenta' WHERE id = '$cuentadebanco'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerTarjetaID($conx, $id){
            $query = "SELECT * FROM tarjetas WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTarjetaID = $consulta->get_result();
            return $datosTarjetaID;
        }

        public function AgregarAbonoCuentaTarjeta($conx, $factura, $fechapago, $pago, $fecharegistro, $esteusuario, $observaciones, $hora, $metodo, $pos, $totaltarjeta, $comision, $ivacomision, $retenciontar, $estacuenta){
            $sql="INSERT INTO cargos3 (cuenta, fechapago, monto, fecharegistro, usuario, observaciones, hora, depositada, tipopago, postarjeta, montotarjeta, comisiontarjeta, ivatarjeta, retenciontarjeta, cuentadebanco) VALUES ('$factura','$fechapago','$pago','$fecharegistro','$esteusuario','$observaciones','$hora','s','$metodo','$pos','$totaltarjeta','$comision','$ivacomision','$retenciontar','$estacuenta')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function AgregarAbonoCuentaCheque($conx, $factura, $fechapago, $pago, $fecharegistro, $esteusuario, $observaciones, $hora, $metodo, $cuentadebanco, $chequenumero){
            $sql="INSERT INTO cargos3 (cuenta, fechapago, monto, fecharegistro, usuario, observaciones, hora, depositada, tipopago, cuentadebanco, chequenumero) VALUES ('$factura','$fechapago','$pago','$fecharegistro','$esteusuario','$observaciones','$hora','s','$metodo','$cuentadebanco','$chequenumero')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerAbonoID($conx, $id){
            $query = "SELECT * FROM cargos3 WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAbonoID = $consulta->get_result();
            return $datosAbonoID;
        }

        public function ObtenerCantAbonoID($conx, $id) {
            $query = "SELECT * FROM cargos3 WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAbonoID = $consulta->get_result();
            $cantidadRegistros = $datosAbonoID->num_rows;
            return $cantidadRegistros;
        }

        public function EliminarAbonosCargos($conx, $pagoaborrar){
            $query = "DELETE FROM cargos3 WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pagoaborrar);
            $consulta->execute();
            $datosDeleteAbono = $consulta->get_result();
            return $datosDeleteAbono;
        }

        public function ObtenerAseguradoras($conx){
            $query = "SELECT * FROM aseguradoras";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAseguradoras = $consulta->get_result();
            return $datosAseguradoras;
        }

        public function ObtenerAseguradoraID($conx, $id){
            $query = "SELECT * FROM aseguradoras WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAseguradora = $consulta->get_result();
            return $datosAseguradora;
        }

        public function ObtenerMedicoID($conx, $login){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }
        public function ObtenerMedicoID2($conx, $login){
            $query = "SELECT * FROM usuarios WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }

        public function ObtenerPacienteNombre($conx, $pid){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function ObtenerTipoCirugia($conx, $id){
            $query = "SELECT tipodecirugia FROM cargos WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosTipoCirugia = $consulta->get_result();
            return $datosTipoCirugia;
        }

        public function AgregarHonorarioReal($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $montoConIVA, $entrega, $agregado_por, $seguro_medico, $paciente1, $aseguradora2, $nom_aseguradora, $id_aseguradora, $cod_servicio){
            //$sql="INSERT INTO honoreales (pid, cuenta_id, fecha, nombre_doctor, nombre, medicoid, procedimiento, especialidad, formapago, tipodoc, monto, saldo, entrega, recibe, agregado_por, seguro_medico, porcentaje_paciente, porcentaje_aseguradora, aseguradora, id_aseguradora) VALUES ($pid, '$id', '$fecha', '$nombreDoctor', '$nombrepaciente', '$medicoid', '$tipodecirugia', '$especialidad', '$formapago', '$tipodoc', '$montoConIVA', '$montoConIVA', '$cobrado', '$tipodoc', '$agregado_por', '$seguro_medico', '$paciente1', '$aseguradora2', '$nom_aseguradora', '$id_aseguradora')";
		    //$consulta=mysqli_query($conx,$sql);
		    //return $consulta;

            $sql="INSERT INTO honoreales (pid, cuenta_id, fecha, nombre_doctor, nombre, medicoid, procedimiento, especialidad, formapago, tipodoc, monto, saldo, entrega, recibe, agregado_por, seguro_medico, porcentaje_paciente, porcentaje_aseguradora, aseguradora, id_aseguradora, cod_servicio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conx, $sql);
            if (!$stmt) {
                error_log("Error al preparar la consulta: " . mysqli_error($conx));
                return false;
            }

            $montoConIVA = floatval($montoConIVA);
            $saldoConIVA = floatval($montoConIVA);
            $recibe = '0';

            mysqli_stmt_bind_param($stmt, "iisssissssddssssiisis", $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $montoConIVA, $saldoConIVA, $entrega, $recibe, $agregado_por, $seguro_medico, $paciente1, $aseguradora2, $nom_aseguradora, $id_aseguradora, $cod_servicio);

            $resultado = mysqli_stmt_execute($stmt);
    
            if (!$resultado) {
                error_log("Error al ejecutar consulta: " . mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);
            
            return $resultado;
        }

        public function AgregarHonorarioReal2($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $tipodoc, $montoConIVA, $entrega, $agregado_por, $seguro_medico, $aseguradora2, $nom_aseguradora, $id_aseguradora, $cod_servicio){
            $sql="INSERT INTO honoreales (pid, cuenta_id, fecha, nombre_doctor, nombre, medicoid, procedimiento, especialidad, formapago, tipodoc, monto, saldo, entrega, recibe, estado_entregado, agregado_por, seguro_medico, porcentaje_aseguradora, aseguradora, id_aseguradora, cod_servicio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conx, $sql);
            if (!$stmt) {
                error_log("Error al preparar la consulta: " . mysqli_error($conx));
                return false;
            }

            $montoConIVA = floatval($montoConIVA);
            $saldoConIVA = floatval($montoConIVA);
            $formapago = 'Seguro Medico';
            $recibe = '0';
            $estado_entregado = '0';

            mysqli_stmt_bind_param($stmt, "iisssissssddsssssisis", $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $montoConIVA, $saldoConIVA, $entrega, $recibe, $estado_entregado, $agregado_por, $seguro_medico, $aseguradora2, $nom_aseguradora, $id_aseguradora, $cod_servicio);

            $resultado = mysqli_stmt_execute($stmt);
    
            if (!$resultado) {
                error_log("Error al ejecutar consulta: " . mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);
            
            return $resultado;
        }

        public function AgregarHonorarioReal3($conx, $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $montoConIVA, $entrega, $agregado_por, $paciente1, $cod_servicio){
            $sql="INSERT INTO honoreales (pid, cuenta_id, fecha, nombre_doctor, nombre, medicoid, procedimiento, especialidad, formapago, tipodoc, monto, saldo, entrega, recibe, agregado_por, seguro_medico, porcentaje_paciente, cod_servicio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conx, $sql);
            if (!$stmt) {
                error_log("Error al preparar la consulta: " . mysqli_error($conx));
                return false;
            }

            $montoConIVA = floatval($montoConIVA);
            $saldoConIVA = floatval($montoConIVA);
            $recibe = '0';
            $seguro_medico = 'No';

            mysqli_stmt_bind_param($stmt, "iisssissssddssssis", $pid, $id, $fecha, $nombreDoctor, $nombrepaciente, $medicoid, $tipodecirugia, $especialidad, $formapago, $tipodoc, $montoConIVA, $saldoConIVA, $entrega, $recibe, $agregado_por, $seguro_medico, $paciente1, $cod_servicio);

            $resultado = mysqli_stmt_execute($stmt);
    
            if (!$resultado) {
                error_log("Error al ejecutar consulta: " . mysqli_stmt_error($stmt));
            }

            mysqli_stmt_close($stmt);
            
            return $resultado;
        }

        public function EliminarHonorario($conx, $id){
            $query = "DELETE FROM honoreales WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHonorario = $consulta->get_result();
            return $datosHonorario;
        }
        //--------------------------------FUNCIONES DE CIERRE DE CUENTA CON ASEGURADORA Y FRACCIONADA------------------------------------------------//
        public function buscar_clientes7($conx, $queryString) {
            $query = "SELECT id, nombre FROM clientes WHERE nombre LIKE ? LIMIT 10";
            
            $param = "%" . $queryString . "%";
        
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $param);
            $consulta->execute();
        
            $datosCargos = $consulta->get_result();
        
            return $datosCargos;
        }

        public function selectFacturas($conx) {
            $sql = "SELECT factura FROM series";
            $stmt = $conx->prepare($sql);
            $stmt->execute();
            $resultado = $stmt->get_result();
            $factura = '';
            if($resultado->num_rows>0){
                $fila = $resultado->fetch_assoc();
                $factura = $fila['factura'];
            }
            return $factura;
        }

        public function selectAllCargos ($conx, $id){

            $query = "SELECT id, pid, fechacirugia, tipo, activo,tipopago,tipofactura,usuario,
            depositada,creditoyapagado,facturareal,retencion,clienteimpresion FROM cargos WHERE (id = ?) ORDER BY fechacirugia DESC";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("s", $id);

            $consulta->execute();

            $datosBanco = $consulta->get_result();

            return $datosBanco;

        }

        public function selectPacientes($conx, $estepid) {
            $query = "SELECT CONCAT_WS(' ',  
                    NULLIF(nombre1, ''),  NULLIF(nombre2, ''),  
                    NULLIF(apellido1, ''), NULLIF(apellido2, '')) AS nombreclientee 
                    FROM pacientes WHERE pid = ?";
        
            $consulta = $conx->prepare($query);
            if ($consulta === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $consulta->bind_param("s", $estepid);
            if (!$consulta->execute()) {
                die('Error en la ejecución de la consulta: ' . $consulta->error);
            }
            
            $datosBanco = $consulta->get_result();
            $fila = $datosBanco->fetch_assoc();
    
            if ($fila) {
                return $fila['nombreclientee'];
            } else {
                return null;
            }
        }

        public function selectPacientesNo ($conx, $estepid){

            $query = "SELECT CONCAT_WS(' ',  
            NULLIF(nombre1, ''),  NULLIF(nombre2, ''),  
            NULLIF(apellido1, ''), NULLIF(apellido2, '')) AS nombreclientee 
            FROM pacientesno WHERE pid = ?";
            
            $consulta = $conx->prepare($query);
            if ($consulta === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $consulta->bind_param("s", $estepid);
            if (!$consulta->execute()) {
                die('Error en la ejecución de la consulta: ' . $consulta->error);
            }
            $datosBanco = $consulta->get_result();
            $resultados = [];

            while ($fila = $datosBanco->fetch_assoc()) {
                $resultados[] = $fila;
            }

            return $resultados;

        }

        public function selectValorCargos2 ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND tipo='medicamento' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos2insumo ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND tipo='insumo' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos2alimento ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND tipo='alimento' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos2equipo ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND tipo='equipo' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos2servicio ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND tipo='servicio' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos2examen ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND tipo='examen' ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos2Devoluciones ($conx, $valordevoluciones, $esteid){
            $query = "SELECT cantidad,precio,tipo FROM $valordevoluciones WHERE cuenta = ? ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargos ($conx, $valorcargos, $esteid){
            $query = "SELECT des1, desval1, sumar1 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargosDes2($conx, $valorcargos, $esteid){
            $query = "SELECT des2, desval2, sumar2 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargosDes3($conx, $valorcargos, $esteid){
            $query = "SELECT des3, desval3, sumar3 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargosDes4($conx, $valorcargos, $esteid){
            $query = "SELECT des4, desval4, sumar4 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargosDes5($conx, $valorcargos, $esteid){
            $query = "SELECT des5, desval5, sumar5 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargosDes6($conx, $valorcargos, $esteid){
            $query = "SELECT des6, desval6, sumar6 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectMonto ($conx, $valorcargos3, $esteid){
            $query = "SELECT monto FROM $valorcargos3 where cuenta = ? ORDER BY fechapago ASC, id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function obtenerDesgloseVentas($conx, $id){
            $query = "SELECT * FROM desglose_ventas WHERE id_cuenta = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $id);
            $consulta->execute();
            $datosTarjetaID = $consulta->get_result();
            return $datosTarjetaID;
        }

        public function insertdesglose1($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente, $nom_cliente, $fecha, $fecha_cierre, $porcentajeaseguradora,
        $deducible, $tipo_factura, $valorfactura, $user, $cargo_ase, $sumar_ase, $desc_ase, $devol_ase, $porcentaje_aseguradora, $total) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, tipo_paciente, 
                    id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, seguro, porcentaje_seguro, cr_asignado, 
                    credito_pagado, deducible, tipofactura, tipopago, serie, creado_por, medicamentos, m_sumar, 
                    m_descuentos, m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, alimentos, a_sumar, 
                    a_descuentos, a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones, servicios, 
                    s_sumar, s_descuentos, s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, 
                    ventas_totales, abonos, saldo_abonos, monto_seguro) VALUES ('$pid','$id','$shownombrepaciente',
                    '$eltipo','$id_cliente','$nom_cliente','$fecha','$fecha_cierre','n','n','n','s','$porcentajeaseguradora','n','n',
                    '$deducible','$tipo_factura','Contado','$valorfactura', '$user','$cargo_ase[0]','$sumar_ase[0]',
                    '$desc_ase[0]','$devol_ase[0]','$cargo_ase[1]','$sumar_ase[1]','$desc_ase[1]','$devol_ase[1]',
                    '$cargo_ase[2]','$sumar_ase[2]','$desc_ase[2]','$devol_ase[2]','$cargo_ase[3]','$sumar_ase[3]',
                    '$desc_ase[3]','$devol_ase[3]','$cargo_ase[4]','$sumar_ase[4]','$desc_ase[4]','$devol_ase[4]',
                    '$cargo_ase[5]','$sumar_ase[5]','$desc_ase[5]','$devol_ase[5]','$total','0','','$porcentaje_aseguradora')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose2($conx, $pid, $id, $shownombrepaciente, $eltipo, $fecha, $fecha_cierre, $porcentajepaciente, $deducible, $tipo_factura,
        $valorfactura, $user, $cargo_pte, $sumar_pte, $desc_pte, $devol_pte, $total, $sumaabonos, $porcentaje_paciente) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, 
            tipo_paciente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, seguro, porcentaje_seguro, 
            cr_asignado, credito_pagado, deducible, tipofactura, tipopago, serie, creado_por, 
            medicamentos, m_sumar, m_descuentos, m_devoluciones, insumos, i_sumar, i_descuentos, 
            i_devoluciones, alimentos, a_sumar, a_descuentos, a_devoluciones, renta_equipos, 
            r_sumar, r_descuentos, r_devoluciones, servicios, s_sumar, s_descuentos, 
            s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, ventas_totales, 
            abonos, saldo_abonos, monto_seguro) VALUES ('$pid','$id','$shownombrepaciente',
            '$eltipo','$shownombrepaciente','$fecha','$fecha_cierre','n','n','n','','$porcentajepaciente','n','n',
            '$deducible','$tipo_factura','Contado','$valorfactura','$user','$cargo_pte[0]','$sumar_pte[0]',
            '$desc_pte[0]','$devol_pte[0]','$cargo_pte[1]','$sumar_pte[1]','$desc_pte[1]','$devol_pte[1]',
            '$cargo_pte[2]','$sumar_pte[2]','$desc_pte[2]','$devol_pte[2]','$cargo_pte[3]','$sumar_pte[3]',
            '$desc_pte[3]','$devol_pte[3]','$cargo_pte[4]','$sumar_pte[4]','$desc_pte[4]','$devol_pte[4]',
            '$cargo_pte[5]','$sumar_pte[5]','$desc_pte[5]','$devol_pte[5]','$total','$sumaabonos','','$porcentaje_paciente')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;

        }

        public function insertdesglose3($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente, $nom_cliente, $fecha, $fecha_cierre, $porcentajeaseguradora,$deducible,
        $tipo_factura, $valorfactura, $user, $cargo_ase, $sumar_ase, $desc_ase, $devol_ase, $total, $porcentaje_aseguradora) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, tipo_paciente, 
            id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, seguro, porcentaje_seguro, cr_asignado, 
            credito_pagado, deducible, tipofactura, tipopago, serie, creado_por, medicamentos, m_sumar, 
            m_descuentos, m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, alimentos, 
            a_sumar, a_descuentos, a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones, 
            servicios, s_sumar, s_descuentos, s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, 
            ventas_totales, abonos, saldo_abonos, monto_seguro) VALUES ('$pid','$id','$shownombrepaciente',
            '$eltipo','$id_cliente','$nom_cliente','$fecha','$fecha_cierre','n','n','n','s','$porcentajeaseguradora','n','n',
            '$deducible','$tipo_factura','Contado','$valorfactura','$user','$cargo_ase[0]','$sumar_ase[0]',
            '$desc_ase[0]','$devol_ase[0]','$cargo_ase[1]','$sumar_ase[1]','$desc_ase[1]','$devol_ase[1]',
            '$cargo_ase[2]','$sumar_ase[2]','$desc_ase[2]','$devol_ase[2]','$cargo_ase[3]','$sumar_ase[3]',
            '$desc_ase[3]','$devol_ase[3]','$cargo_ase[4]','$sumar_ase[4]','$desc_ase[4]','$devol_ase[4]',
            '$cargo_ase[5]','$sumar_ase[5]','$desc_ase[5]','$devol_ase[5]','$total','0','','$porcentaje_aseguradora')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose4($conx, $pid, $id, $shownombrepaciente, $eltipo, $fecha, $fecha_cierre, 
        $porcentajepaciente, $deducible, $tipo_factura, $valorfactura, $user,$cargo_pte, $sumar_pte, $desc_pte, $devol_pte, $total, $sumaabonos,$porcentaje_paciente) {
           $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, tipo_paciente, 
            cliente, fecha, fecha_cierre, anulada, depositada, pagada, seguro, porcentaje_seguro, cr_asignado, credito_pagado, 
            deducible, tipofactura, tipopago, serie, creado_por, medicamentos, m_sumar, m_descuentos, m_devoluciones, 
            insumos, i_sumar, i_descuentos, i_devoluciones, alimentos, a_sumar, a_descuentos, a_devoluciones,
            renta_equipos, r_sumar, r_descuentos, r_devoluciones, servicios, s_sumar, s_descuentos, s_devoluciones, 
            examenes, e_sumar, e_descuentos, e_devoluciones, ventas_totales, abonos, saldo_abonos, monto_seguro) 
            VALUES ('$pid','$id','$shownombrepaciente','$eltipo','$shownombrepaciente','$fecha','$fecha_cierre','n','n','n','',
            '$porcentajepaciente','n','n','$deducible','$tipo_factura','Contado','$valorfactura','$user','$cargo_pte[0]',
            '$sumar_pte[0]','$desc_pte[0]','$devol_pte[0]','$cargo_pte[1]','$sumar_pte[1]','$desc_pte[1]',
            '$devol_pte[1]','$cargo_pte[2]','$sumar_pte[2]','$desc_pte[2]','$devol_pte[2]','$cargo_pte[3]',
            '$sumar_pte[3]','$desc_pte[3]','$devol_pte[3]','$cargo_pte[4]','$sumar_pte[4]','$desc_pte[4]',
            '$devol_pte[4]','$cargo_pte[5]','$sumar_pte[5]','$desc_pte[5]','$devol_pte[5]','$total','$sumaabonos','',
            '$porcentaje_paciente')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose5($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente1, $nom_cliente1, $fecha, $fecha_cierre, 
            $valorfactura, $user, $prueba2, $k, $subtotal1condev, $sumar1, $descu1, 
            $meddev, $subtotal2condev, $sumar2, $descu2, $insdev, $subtotal3condev, 
            $sumar3, $descu3, $alidev, $subtotal4condev, $sumar4, $descu4, $equdev, 
            $subtotal5condev, $sumar5, $descu5, $serdev, $subtotal6condev, 
            $sumar6, $descu6, $exadev, $total, $sumaabonos, $cargostotales) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, 
            tipo_paciente, id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, fraccionada, 
            seguro, porcentaje_seguro, cr_asignado, credito_pagado, deducible, tipofactura, 
            tipopago, serie, creado_por, tipo_cargos, medicamentos, m_sumar, m_descuentos, 
            m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, alimentos, a_sumar,
            a_descuentos, a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones, 
            servicios, s_sumar, s_descuentos, s_devoluciones, examenes, e_sumar, e_descuentos, 
            e_devoluciones, ventas_totales, abonos, saldo_abonos, monto_seguro, monto_fraccion) 
            VALUES ('$pid','$id','$shownombrepaciente','$eltipo','$id_cliente1','$nom_cliente1','$fecha','$fecha_cierre','n',
            'n','n','s','n','','n','n','','Consumidor Final','Contado','$valorfactura','$user','$prueba2[$k]',
            '$subtotal1condev','$sumar1','$descu1','$meddev','$subtotal2condev','$sumar2','$descu2','$insdev',
            '$subtotal3condev','$sumar3','$descu3','$alidev','$subtotal4condev','$sumar4','$descu4','$equdev',
            '$subtotal5condev','$sumar5','$descu5','$serdev','$subtotal6condev','$sumar6','$descu6','$exadev',
            '$total','$sumaabonos','','','$cargostotales[$k]')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
            
        }

        public function insertdesglose6($conx, $pid, $id, $shownombrepaciente, $eltipo, $id_cliente1, $nom_cliente1, $fecha, $fecha_cierre, 
        $valorfactura, $user, $prueba2, $k, $subtotal1condev, $sumar1, $descu1, 
        $meddev, $subtotal2condev, $sumar2, $descu2, $insdev, $subtotal3condev, 
        $sumar3, $descu3, $alidev, $subtotal4condev, $sumar4, $descu4, $equdev, 
        $subtotal5condev, $sumar5, $descu5, $serdev, $subtotal6condev, 
        $sumar6, $descu6, $exadev, $total, $sumaabonos, $cargostotales) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, 
            tipo_paciente, id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, fraccionada, 
            seguro, porcentaje_seguro, cr_asignado, credito_pagado, deducible, tipofactura, tipopago, 
            serie, creado_por, tipo_cargos, medicamentos, m_sumar, m_descuentos, m_devoluciones, insumos, 
            i_sumar, i_descuentos, i_devoluciones, alimentos, a_sumar, a_descuentos, a_devoluciones, 
            renta_equipos, r_sumar, r_descuentos, r_devoluciones, servicios, s_sumar, s_descuentos, 
            s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, ventas_totales, abonos, 
            saldo_abonos, monto_seguro, monto_fraccion) VALUES ('$pid','$id','$shownombrepaciente',
            '$eltipo','$id_cliente1','$nom_cliente1','$fecha','$fecha_cierre','n','n','n','s','n','','n','n','',
            'Consumidor Final','Contado','$valorfactura','$user','$prueba2[$k]','$subtotal1condev',
            '$sumar1','$descu1','$meddev','$subtotal2condev','$sumar2','$descu2','$insdev','$subtotal3condev',
            '$sumar3','$descu3','$alidev','$subtotal4condev','$sumar4','$descu4','$equdev','$subtotal5condev',
            '$sumar5','$descu5','$serdev','$subtotal6condev','$sumar6','$descu6','$exadev','$total','$sumaabonos',
            '','','$cargostotales[$k]')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose7($conx, $pid, $id, $shownombrepaciente, $eltipo, $clienteid, $cliente, $fecha, $fecha_cierre, 
            $porcentaje, $valorfactura, $user, $cargo_pte, $sumar_pte, $desc_pte, 
            $devol_pte, $total, $suma_abonos, $cant_pagar) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, tipo_paciente, 
            id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, fraccionada, porcentaje_fraccion, seguro, 
            porcentaje_seguro, cr_asignado, credito_pagado, deducible, tipofactura, tipopago, serie, creado_por, 
            medicamentos, m_sumar, m_descuentos, m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, 
            alimentos, a_sumar, a_descuentos, a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones, 
            servicios, s_sumar, s_descuentos, s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, 
            ventas_totales, abonos, saldo_abonos, monto_seguro, monto_fraccion) VALUES ('$pid','$id','$shownombrepaciente','$eltipo',
            '$clienteid','$cliente','$fecha','$fecha_cierre','n','n','n','s','$porcentaje','n','','n','n','','Consumidor Final','Contado',
            '$valorfactura','$user','$cargo_pte[0]','$sumar_pte[0]','$desc_pte[0]','$devol_pte[0]','$cargo_pte[1]',
            '$sumar_pte[1]','$desc_pte[1]','$devol_pte[1]','$cargo_pte[2]','$sumar_pte[2]','$desc_pte[2]','$devol_pte[2]',
            '$cargo_pte[3]','$sumar_pte[3]','$desc_pte[3]','$devol_pte[3]','$cargo_pte[4]','$sumar_pte[4]','$desc_pte[4]',
            '$devol_pte[4]','$cargo_pte[5]','$sumar_pte[5]','$desc_pte[5]','$devol_pte[5]','$total','$suma_abonos','','',
            '$cant_pagar')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose8($conx, $pid, $id, $shownombrepaciente, $eltipo, $clienteid, 
                                $cliente, $fecha, $fecha_cierre, $porcentaje, $valorfactura, $user, 
                                $cargo_pte, $sumar_pte, $desc_pte, $devol_pte, 
                                $total, $suma_abonos, $cant_pagar) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, tipo_paciente, 
            id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, fraccionada, porcentaje_fraccion, seguro, 
            porcentaje_seguro, cr_asignado, credito_pagado, deducible, tipofactura, tipopago, serie, creado_por,
            medicamentos, m_sumar, m_descuentos, m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, 
            alimentos, a_sumar, a_descuentos, a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones, 
            servicios, s_sumar, s_descuentos, s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, 
            ventas_totales, abonos, saldo_abonos, monto_seguro, monto_fraccion) VALUES ('$pid','$id',
            '$shownombrepaciente','$eltipo','$clienteid','$cliente','$fecha','$fecha_cierre','n','n','n','s','$porcentaje',
            'n','','n','n','','Consumidor Final','Contado','$valorfactura','$user','$cargo_pte[0]','$sumar_pte[0]',
            '$desc_pte[0]','$devol_pte[0]','$cargo_pte[1]','$sumar_pte[1]','$desc_pte[1]','$devol_pte[1]','$cargo_pte[2]',
            '$sumar_pte[2]','$desc_pte[2]','$devol_pte[2]','$cargo_pte[3]','$sumar_pte[3]','$desc_pte[3]','$devol_pte[3]',
            '$cargo_pte[4]','$sumar_pte[4]','$desc_pte[4]','$devol_pte[4]','$cargo_pte[5]','$sumar_pte[5]','$desc_pte[5]',
            '$devol_pte[5]','$total','$suma_abonos','','','$cant_pagar')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose9($conx, $pid, $id, $shownombrepaciente, $eltipo, 
            $fecha, $fecha_cierre, $tipo_factura, $valorfactura, $user, 
            $subtotal1condev, $sumar1, $descu1, $meddev, 
            $subtotal2condev, $sumar2, $descu2, $insdev, 
            $subtotal3condev, $sumar3, $descu3, $alidev, 
            $subtotal4condev, $sumar4, $descu4, $equdev, 
            $subtotal5condev, $sumar5, $descu5, $serdev, 
            $subtotal6condev, $sumar6, $descu6, $exadev, 
            $total, $sumaabonos) {
            $sql= "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, 
                    tipo_paciente, id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, seguro, porcentaje_seguro, 
                    cr_asignado, credito_pagado, deducible, tipofactura, tipopago, serie, creado_por, tipo_cargos, 
                    medicamentos, m_sumar, m_descuentos, m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, 
                    alimentos, a_sumar, a_descuentos, a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones,
                     servicios, s_sumar, s_descuentos, s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, 
                     ventas_totales, abonos, saldo_abonos, monto_seguro) VALUES ('$pid','$id','$shownombrepaciente','$eltipo','0',
                     '$shownombrepaciente','$fecha','$fecha_cierre','n','n','n','n','','n','n','','$tipo_factura','Contado','$valorfactura',
                     '$user','','$subtotal1condev','$sumar1','$descu1','$meddev','$subtotal2condev','$sumar2','$descu2','$insdev',
                     '$subtotal3condev','$sumar3','$descu3','$alidev','$subtotal4condev','$sumar4','$descu4','$equdev',
                     '$subtotal5condev','$sumar5','$descu5','$serdev','$subtotal6condev','$sumar6','$descu6','$exadev',
                     '$total','$sumaabonos','','')";

            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function insertdesglose10($conx, $pid, $id, $shownombrepaciente, $eltipo, 
                                  $fecha, $fecha_cierre, $tipo_factura, $valorfactura, $user, 
                                  $subtotal1condev, $sumar1, $descu1, $meddev, 
                                  $subtotal2condev, $sumar2, $descu2, $insdev, 
                                  $subtotal3condev, $sumar3, $descu3, $alidev, 
                                  $subtotal4condev, $sumar4, $descu4, $equdev, 
                                  $subtotal5condev, $sumar5, $descu5, $serdev, 
                                  $subtotal6condev, $sumar6, $descu6, $exadev, 
                                  $total, $sumaabonos) {
            $sql = "INSERT INTO desglose_ventas (pid, id_cuenta, paciente, tipo_paciente, 
            id_cliente, cliente, fecha, fecha_cierre, anulada, depositada, pagada, seguro, porcentaje_seguro, cr_asignado, credito_pagado, 
            deducible, tipofactura, tipopago, serie, creado_por, tipo_cargos, medicamentos, m_sumar, m_descuentos, 
            m_devoluciones, insumos, i_sumar, i_descuentos, i_devoluciones, alimentos, a_sumar, a_descuentos, 
            a_devoluciones, renta_equipos, r_sumar, r_descuentos, r_devoluciones, servicios, s_sumar, s_descuentos, 
            s_devoluciones, examenes, e_sumar, e_descuentos, e_devoluciones, ventas_totales, abonos, saldo_abonos,
            monto_seguro) VALUES ('$pid','$id','$shownombrepaciente','$eltipo','0','$shownombrepaciente','$fecha','$fecha_cierre','n',
            'n','n','n','','n','n','','$tipo_factura','Contado','$valorfactura', '$user','','$subtotal1condev','$sumar1',
            '$descu1','$meddev','$subtotal2condev','$sumar2','$descu2','$insdev','$subtotal3condev','$sumar3','$descu3',
            '$alidev','$subtotal4condev','$sumar4','$descu4','$equdev','$subtotal5condev','$sumar5','$descu5','$serdev',
            '$subtotal6condev','$sumar6','$descu6','$exadev','$total','$sumaabonos','','')";
            $stmt = $conx->prepare($sql);
            $resultado = $stmt->execute();
            return $resultado;
            
        }

        public function updateDesgloseVentas($conx, $id){
            $sql = "UPDATE desglose_ventas SET anulada = 's' WHERE id_cuenta = '$id' ";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function obtenerDesgloseVentasCuenta($conx, $id){
            $query = "SELECT * FROM desglose_ventas WHERE id_cuenta = ? AND anulada = 's'";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $id);
            $consulta->execute();
            $datosTarjetaID = $consulta->get_result();
            return $datosTarjetaID;
        }

        public function eliminarPagadaspte($conx, $id_factura_anulada){
            $query = "DELETE FROM pagadas_pte WHERE id_factura = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $id_factura_anulada);
            $consulta->execute();
            $datosHonorario = $consulta->get_result();
            return $datosHonorario;
        }
        
        public function eliminarPagadaspteNo($conx, $id_factura_anulada){
            $query = "DELETE FROM pagadas_pte_no WHERE id_factura = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $id_factura_anulada);
            $consulta->execute();
            $datosHonorario = $consulta->get_result();
            return $datosHonorario;
        }

        public function ObtenerHonoCuentaID($conx, $cuenta_id){
            $query = "SELECT * FROM honoreales WHERE cuenta_id = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $cuenta_id);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function ObtenerCantHonoCuentaID($conx, $pid) {
            $query = "SELECT * FROM honoreales WHERE cuenta_id = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }

        public function VerificarAbonosHonorario($conx, $id) {
            $query = "SELECT * FROM abonos_honorarios WHERE id_honorario = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAbonosHono = $consulta->get_result();
            $cantidadRegistros = $datosAbonosHono->num_rows;
            return $cantidadRegistros;
        }

        public function EliminarAbonosHonorario($conx, $id){
            $query = "DELETE FROM abonos_honorarios WHERE id_honorario = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosAbonosHono = $consulta->get_result();
            return $datosAbonosHono;
        }

        public function ObtenerAreaInsumosDependientes($conx){ //Areas para roles Gerencial, Administrador, Coordinador y Botiquín
            $query = "SELECT * FROM areas_insumos_inv";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAreas = $consulta->get_result();
            return $datosAreas;
        }

        public function ObtenerAreaInsumosDependientes2($conx){ //Areas para rol Enfermeria
            $query = "SELECT * FROM areas_insumos_inv WHERE (id = '1' OR id = '8' OR id = '9' OR id = '10' OR id = '12' OR id = '13')";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAreas = $consulta->get_result();
            return $datosAreas;
        }

        public function ObtenerAreaInsumosDependientes3($conx){ //Areas para rol Secretarial
            $query = "SELECT * FROM areas_insumos_inv WHERE (id = '3' OR id = '4' OR id = '5' OR id = '7')";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAreas = $consulta->get_result();
            return $datosAreas;
        }

        public function ObtenerAreaInsumosDependientes4($conx){ //Areas para rol Laboratorio
            $query = "SELECT * FROM areas_insumos_inv WHERE id = '6'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAreas = $consulta->get_result();
            return $datosAreas;
        }

        public function ObtenerAreaInsumosDependientes5($conx){ //Areas para rol Rayos X
            $query = "SELECT * FROM areas_insumos_inv WHERE id = '11'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAreas = $consulta->get_result();
            return $datosAreas;
        }

        public function ObtenerAreaInsumosDependientes6($conx){ //Areas para rol Limpieza
            $query = "SELECT * FROM areas_insumos_inv WHERE id = '7'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosAreas = $consulta->get_result();
            return $datosAreas;
        }

        public function selectValorCargos2insumoPres ($conx, $valorcargos2, $esteid){
            $query = "SELECT cantidad,precio FROM $valorcargos2 WHERE cuenta= ? AND (tipo='insumo_pres' OR tipo='medicamento_pres') ORDER BY id ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function selectValorCargosDes7($conx, $valorcargos, $esteid){
            $query = "SELECT des7, desval7, sumar7 FROM $valorcargos WHERE id=?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $esteid);
            $consulta->execute();
            $datosBanco = $consulta->get_result();
            return $datosBanco;
        }

        public function ObtenerHonorarioMedicoID($conx, $id){
            $query = "SELECT * FROM honoreales WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosHonorarioMedico = $consulta->get_result();
            return $datosHonorarioMedico;
        }

        public function ModificarHonorarioMedico($conx, $especialidad, $monto, $codigo_servicio, $id_aseguradora, $nombre_aseguradora, $nombre_medico, $id_medico, $id){
            $sql = "UPDATE honoreales SET especialidad = ?, monto = ?, saldo = ?, cod_servicio = ?, id_aseguradora = ?, aseguradora = ?, nombre_doctor = ?, medicoid = ? WHERE id = ?";
            $stmt = $conx->prepare($sql);
            $stmt->bind_param("sddiissii", $especialidad, $monto, $monto, $codigo_servicio, $id_aseguradora, $nombre_aseguradora, $nombre_medico, $id_medico, $id);
            $resultado = $stmt->execute();
            return $resultado;
        }

        public function ObtenerMedicamentoCOD($conx, $codigo){
            $query = "SELECT id, nombre, nombre_comercial, concentracion, precio, cantidad FROM medicamentos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $codigo);
            $consulta->execute();
            $datosItem = $consulta->get_result();
            return $datosItem;
        }

        public function UpdateCantidadMedicamentoCOD($conx, $nuevacantidad, $codigo){
            $query = "UPDATE medicamentos SET cantidad = ? WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('ss', $nuevacantidad, $codigo);
            $consulta->execute();
            $filas_afectadas = $consulta->affected_rows;
            $consulta->close();
            return $filas_afectadas;
        }

        public function ObtenerInsumoCOD($conx, $codigo){
            $query = "SELECT id, nombre, precio, cantidad FROM productos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $codigo);
            $consulta->execute();
            $datosItem = $consulta->get_result();
            return $datosItem;
        }

        public function UpdateCantidadInsumoCOD($conx, $nuevacantidad, $codigo){
            $query = "UPDATE productos SET cantidad = ? WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('ss', $nuevacantidad, $codigo);
            $consulta->execute();
            $filas_afectadas = $consulta->affected_rows;
            $consulta->close();
            return $filas_afectadas;
        }

        public function ObtenerAlimentoCOD($conx, $codigo){
            $query = "SELECT id, nombre, precio, cantidad FROM alimentos WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $codigo);
            $consulta->execute();
            $datosItem = $consulta->get_result();
            return $datosItem;
        }

        public function UpdateCantidadAlimentoCOD($conx, $nuevacantidad, $codigo){
            $query = "UPDATE alimentos SET cantidad = ? WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('ss', $nuevacantidad, $codigo);
            $consulta->execute();
            $filas_afectadas = $consulta->affected_rows;
            $consulta->close();
            return $filas_afectadas;
        }

        public function InsertItemCargos($conx, $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad){
            $query = "INSERT INTO cargos2 (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('isssisssss', $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad);
            $consulta->execute();
            $filas_afectadas = $consulta->affected_rows;
            $consulta->close();
            return $filas_afectadas;
        }

        public function InsertItemCargosMedsIns($conx, $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad){
            $query = "INSERT INTO cargos2 (cuenta, codigo, tipo, nombre, itemid, precio, fecha, hora, usuario, cantidad) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('isssisssss', $cuenta, $codigo, $tipo, $nombre, $itemid, $precio, $fecha, $hora, $user, $cantidad);
            $ejecucion_exitosa = $consulta->execute();
            
            if ($ejecucion_exitosa && $consulta->affected_rows > 0) {
                $ultimo_id = $conx->insert_id; 
                $consulta->close();
                
                return $ultimo_id; 
            } else {
                $consulta->close();
                return false; 
            }
        }

        public function descargarUnidadesMedicamento($conx, $id_medicamento, $cantidad_a_descargar) {
            $restante = $cantidad_a_descargar;
            $lotes_actualizados = [];
            $descarga_exitosa = false;

            //Asegura que todos los cambios se hagan o ninguno.
            $conx->begin_transaction();
            
            //Obtener los lotes del medicamento ordenados por vencimiento (FEFO)
            $query_lotes = "SELECT id, cantidad, vencimiento 
                            FROM medicamentos_lotes 
                            WHERE id_medicamento = ? AND cantidad > 0
                            ORDER BY vencimiento ASC";
                                    
            $stmt_lotes = $conx->prepare($query_lotes);
            
            if (!$stmt_lotes) { 
                $conx->rollback();
                return "Error de preparación de lotes: " . $conx->error; 
            }
            
            $stmt_lotes->bind_param('i', $id_medicamento);
            $stmt_lotes->execute();
            $resultado_lotes = $stmt_lotes->get_result();

            //Iterar sobre los lotes y SIMULAR la descarga (se actualiza el inventario en el siguiente paso)
            while ($fila = $resultado_lotes->fetch_assoc()) {
                
                $id_lote = $fila['id'];
                $cantidad_disponible = $fila['cantidad'];

                if ($cantidad_disponible >= $restante) {
                    // Este lote cubre toda la necesidad restante
                    $cantidad_tomada = $restante;
                    $nueva_cantidad = $cantidad_disponible - $restante;
                    $restante = 0;
                    $descarga_exitosa = true;  
                } else {
                    // Se toma todo lo que tiene
                    $cantidad_tomada = $cantidad_disponible;
                    $nueva_cantidad = 0;
                    $restante -= $cantidad_disponible;
                }

                $lotes_actualizados[] = [
                    'id_lote' => $id_lote,
                    'tomado' => $cantidad_tomada,
                    'quedan' => $nueva_cantidad
                ];
                
                if ($descarga_exitosa) {
                    break;
                }
            }
            
            $stmt_lotes->close();
            
            //Se logro cubrir la cantidad total?
            if (!$descarga_exitosa) {
                //Si fallo entonces se revierte cualquier cambio (aunque no se hicieron updates aún)
                $conx->rollback();
                return "Error: Inventario insuficiente. Faltaron $restante unidades por descargar. No se hizo ninguna descarga.";
            }
            
            //Si el inventario es suficiente, APLICAMOS los UPDATES. 
            foreach ($lotes_actualizados as $lote) {
                
                $id_lote = $lote['id_lote'];
                $nueva_cantidad = $lote['quedan'];
                
                $query_update = "UPDATE medicamentos_lotes SET cantidad = ? WHERE id = ?";
                $stmt_update = $conx->prepare($query_update);
                
                if (!$stmt_update) { 
                    //Si falla la preparación del update, se revierte.
                    $conx->rollback();
                    return "Error de preparación de update: " . $conx->error; 
                }
                
                $stmt_update->bind_param('ii', $nueva_cantidad, $id_lote);
                
                if (!$stmt_update->execute()) {
                    //Si falla la ejecución del update, se revierte.
                    $error_db = $conx->error;
                    $stmt_update->close();
                    $conx->rollback();
                    return "Error al actualizar lote $id_lote: " . $error_db;
                }
                
                $stmt_update->close();
            }
            
            //Confirmar todos los cambios en la base de datos.
            $conx->commit();
            
            return [
                'mensaje' => "Descarga exitosa. Se descargaron $cantidad_a_descargar unidades.",
                'lotes_modificados' => $lotes_actualizados
            ];
        }

        public function GuardarRegistroLotesCuenta($conx, $id_cuenta, $id_item_cuenta, $id_reg_lote, $id_item, $codigo_item, $cantidad, $tipo, $agregado_por){
            $query = "INSERT INTO reg_carga_lotes_cuenta (id_cuenta, id_item_cuenta, id_reg_lote, id_item, codigo_item, cantidad, tipo, agregado_por) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $consulta = $conx->prepare($query);
            $consulta->bind_param('iiiisiss', $id_item_cuenta, $id_cuenta, $id_reg_lote, $id_item, $codigo_item, $cantidad, $tipo, $agregado_por);
            $consulta->execute();
            $filas_afectadas = $consulta->affected_rows;
            $consulta->close();
            return $filas_afectadas;
        }

        public function descargarUnidadesInsumo($conx, $id_insumo, $cantidad_a_descargar) {
            $restante = $cantidad_a_descargar;
            $lotes_actualizados = [];
            $descarga_exitosa = false;

            //Asegura que todos los cambios se hagan o ninguno.
            $conx->begin_transaction();
            
            //Obtener los lotes del insumo ordenados por vencimiento (FEFO)
            $query_lotes = "SELECT id, cantidad, vencimiento 
                            FROM insumos_lotes 
                            WHERE id_insumo = ? AND cantidad > 0
                            ORDER BY vencimiento ASC";
                                    
            $stmt_lotes = $conx->prepare($query_lotes);
            
            if (!$stmt_lotes) { 
                $conx->rollback();
                return "Error de preparación de lotes: " . $conx->error; 
            }
            
            $stmt_lotes->bind_param('i', $id_insumo);
            $stmt_lotes->execute();
            $resultado_lotes = $stmt_lotes->get_result();

            //Iterar sobre los lotes y SIMULAR la descarga (se actualiza el inventario en el siguiente paso)
            while ($fila = $resultado_lotes->fetch_assoc()) {
                
                $id_lote = $fila['id'];
                $cantidad_disponible = $fila['cantidad'];

                if ($cantidad_disponible >= $restante) {
                    // Este lote cubre toda la necesidad restante
                    $cantidad_tomada = $restante;
                    $nueva_cantidad = $cantidad_disponible - $restante;
                    $restante = 0;
                    $descarga_exitosa = true;  
                } else {
                    // Se toma todo lo que tiene
                    $cantidad_tomada = $cantidad_disponible;
                    $nueva_cantidad = 0;
                    $restante -= $cantidad_disponible;
                }

                $lotes_actualizados[] = [
                    'id_lote' => $id_lote,
                    'tomado' => $cantidad_tomada,
                    'quedan' => $nueva_cantidad
                ];
                
                if ($descarga_exitosa) {
                    break;
                }
            }
            
            $stmt_lotes->close();
            
            //Se logro cubrir la cantidad total?
            if (!$descarga_exitosa) {
                //Si fallo entonces se revierte cualquier cambio (aunque no se hicieron updates aún)
                $conx->rollback();
                return "Error: Inventario insuficiente. Faltaron $restante unidades por descargar. No se hizo ninguna descarga.";
            }
            
            //Si el inventario es suficiente, APLICAMOS los UPDATES. 
            foreach ($lotes_actualizados as $lote) {
                
                $id_lote = $lote['id_lote'];
                $nueva_cantidad = $lote['quedan'];
                
                $query_update = "UPDATE insumos_lotes SET cantidad = ? WHERE id = ?";
                $stmt_update = $conx->prepare($query_update);
                
                if (!$stmt_update) { 
                    //Si falla la preparación del update, se revierte.
                    $conx->rollback();
                    return "Error de preparación de update: " . $conx->error; 
                }
                
                $stmt_update->bind_param('ii', $nueva_cantidad, $id_lote);
                
                if (!$stmt_update->execute()) {
                    //Si falla la ejecución del update, se revierte.
                    $error_db = $conx->error;
                    $stmt_update->close();
                    $conx->rollback();
                    return "Error al actualizar lote $id_lote: " . $error_db;
                }
                
                $stmt_update->close();
            }
            
            //Confirmar todos los cambios en la base de datos.
            $conx->commit();
            
            return [
                'mensaje' => "Descarga exitosa. Se descargaron $cantidad_a_descargar unidades.",
                'lotes_modificados' => $lotes_actualizados
            ];
        }
    }

?>