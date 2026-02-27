<?php
    class ModPaciente{
        public function ObtenerExpediente($conx, $exp){
            $query = "SELECT pid, nombre1, nombre2, apellido1, apellido2 FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $exp);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function ObtenerPaciente($conx, $exp){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $exp);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            return $datosMedicos;
        }

        public function ObtenerCantPaciente($conx, $exp){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $exp);
            $consulta->execute();
            $datosMedicos = $consulta->get_result();
            $cantidadDatos = $datosMedicos->num_rows;
            return $cantidadDatos;
        }

        public function ActualizarPaciente($conx, $pid, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, $cod_municipio, $cod_departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo) {
            $sql = "UPDATE pacientes SET nombre1 = '$nombre1', apellido1 = '$apellido1', fechanac = '$fechanac', sexo = '$sexo', email = '$email', direccion = '$direccion', prefijo1 = '$prefijo1', telefono = '$telefono', prefijo2 = '$prefijo2', celular = '$celular', expediente = '$expediente', nombrecompleto = '$nombrecompleto', referidopor = '$referidopor', referidoporespecifique = '$referidoporespecifique', prefijo3 = '$prefijo3', teloficina = '$teloficina', pais = '$pais', departamento = '$departamento', codigopostal = '$codigopostal', ciudad = '$ciudad', cod_municipio = '$cod_municipio', cod_departamento = '$cod_departamento', ocupacion = '$ocupacion', doc = '$doc', numdoc = '$numdoc', nit = '$nit', nrf = '$nrf', giro = '$giro', seguro = '$seguro', certificado = '$certificado', poliza = '$poliza', contratante = '$contratante', asesor = '$asesor', medicoprincipal = '$medicoprincipal', limite = '$limite', plazomaximo = '$plazomaximo' WHERE pid = '$pid'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerSaldoActual($conx, $pid){
            $query = "SELECT sum(creditoasignado) AS credito FROM cargos WHERE pid = ? AND creditoyapagado='n'";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $saldoActual = $consulta->get_result();
            return $saldoActual;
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

        public function ObtenerDepartamentosDteCodigo($conx, $codigo){
            $query = "SELECT * FROM departamentos_dte WHERE codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $codigo);
            $consulta->execute();
            $datosDepto = $consulta->get_result();
            return $datosDepto;
        }

        public function ObtenerMunicipiosDteCodigo($conx, $id, $codigo){
            $query = "SELECT * FROM municipios_dte WHERE id_departamento = ? AND codigo = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("is", $id, $codigo);
            $consulta->execute();
            $datosMuni = $consulta->get_result();
            return $datosMuni;
        }

        public function ObtenerPrefijos($conx){
            $query = "SELECT * FROM prefijo_paises";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPrefijo = $consulta->get_result();
            return $datosPrefijo;
        }
    }
?>