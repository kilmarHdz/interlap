<?php
    class EmisorFacturas{
        public function ObtenerDatosEmisorFacturas($conx){
            $query = "SELECT * FROM emisor_mh";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEmisor = $consulta->get_result();
            return $datosEmisor;
        }

        public function ObtenerCantDatosEmisorFacturas($conx){
            $query = "SELECT * FROM emisor_mh";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEmisor = $consulta->get_result();
            $cantidaddatosEmisor = $datosEmisor->num_rows;
            return $cantidaddatosEmisor;
        }

        public function ObtenerTipoEstablecimiento($conx){
            $query = "SELECT * FROM tipo_establecimiento";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosEstablecimiento = $consulta->get_result();
            return $datosEstablecimiento;
        }

        public function ObtenerDepartamentosDte($conx){
            $query = "SELECT * FROM departamentos_dte";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosDepto = $consulta->get_result();
            return $datosDepto;
        }

        public function ObtenerMunicipiosDte($conx, $id){
            $query = "SELECT * FROM municipios_dte WHERE id_departamento = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosMuni = $consulta->get_result();
            return $datosMuni;
        }

        public function IngresarDatosEmisorFacturas($conx, $nombre, $nit, $nrc, $codigo_actividad, $descripcion_actividad, $telefono, $correo, $nombre_comercial, $tipo_establecimiento, $departamento, $municipio, $complemento, $codigo_est_mh, $codigo_est, $codigo_punto_venta_mh, $codigo_punto_venta){
            $sql = "INSERT INTO emisor_mh (nombre, nit, nrc, codigo_actividad, descripcion_actividad, telefono, correo, nombre_comercial, tipo_establecimiento, departamento, municipio, complemento, codigo_est_mh, codigo_est, codigo_punto_venta_mh, codigo_punto_venta) VALUES ('$nombre','$nit','$nrc','$codigo_actividad','$descripcion_actividad','$telefono','$correo','$nombre_comercial','$tipo_establecimiento','$departamento','$municipio','$complemento','$codigo_est_mh','$codigo_est','$codigo_punto_venta_mh','$codigo_punto_venta')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerTipoEstablecimientoCodigo($conx, $codigo){
            $query = "SELECT * FROM tipo_establecimiento WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $codigo);
            $consulta->execute();
            $datosEstablecimiento = $consulta->get_result();
            return $datosEstablecimiento;
        }

        public function ObtenerDepartamentosDteCodigo($conx, $codigo){
            $query = "SELECT * FROM departamentos_dte WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $codigo);
            $consulta->execute();
            $datosDepto = $consulta->get_result();
            return $datosDepto;
        }

        public function ObtenerMunicipiosDteCodigo($conx, $codigo, $id_depto){
            $query = "SELECT * FROM municipios_dte WHERE codigo = ? AND id_departamento = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("ii", $codigo, $id_depto);
            $consulta->execute();
            $datosMuni = $consulta->get_result();
            return $datosMuni;
        }

        public function ObtenerDatosEmisorFacturasID($conx, $id){
            $query = "SELECT * FROM emisor_mh WHERE id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEmisor = $consulta->get_result();
            return $datosEmisor;
        }

        public function ModificarDatosEmisorFacturas($conx, $nombre, $nit, $nrc, $codigo_actividad, $descripcion_actividad, $telefono, $correo, $nombre_comercial, $tipo_establecimiento, $departamento, $municipio, $complemento, $codigo_est_mh, $codigo_est, $codigo_punto_venta_mh, $codigo_punto_venta, $id){
            //$sql = "INSERT INTO emisor_mh (nombre, nit, nrc, codigo_actividad, descripcion_actividad, telefono, correo, nombre_comercial, tipo_establecimiento, departamento, municipio, complemento, codigo_est_mh, codigo_est, codigo_punto_venta_mh, codigo_punto_venta) VALUES ('$nombre','$nit','$nrc','$codigo_actividad','$descripcion_actividad','$telefono','$correo','$nombre_comercial','$tipo_establecimiento','$departamento','$municipio','$complemento','$codigo_est_mh','$codigo_est','$codigo_punto_venta_mh','$codigo_punto_venta')";
            $sql = "UPDATE emisor_mh SET nombre = '$nombre', nit = '$nit', nrc = '$nrc', codigo_actividad = '$codigo_actividad', descripcion_actividad = '$descripcion_actividad', telefono = '$telefono', correo = '$correo', nombre_comercial = '$nombre_comercial', tipo_establecimiento = '$tipo_establecimiento', departamento = '$departamento', municipio = '$municipio', complemento = '$complemento', codigo_est_mh = '$codigo_est_mh', codigo_est = '$codigo_est', codigo_punto_venta_mh = '$codigo_punto_venta_mh', codigo_punto_venta = '$codigo_punto_venta' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }
    }
?>