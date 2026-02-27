<?php
    class AddPaciente{
        public function ObtenerPacientes($conx){
            $query = "SELECT pid,nombre1,nombre2,apellido1,apellido2 FROM pacientes ORDER BY pid DESC LIMIT 10";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function IngresarPaciente($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, $cod_municipio, $cod_departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $privado, $id_medico){
            $sql="insert into pacientes (nombre1, apellido1, fechanac, sexo, email, direccion, prefijo1, telefono, prefijo2, celular, registrofecha, registrohora, expediente, nombrecompleto, referidopor, referidoporespecifique, prefijo3, teloficina, pais, departamento, codigopostal, ciudad, cod_municipio, cod_departamento, ocupacion, doc, numdoc, nit, nrf, giro, seguro, certificado, poliza, contratante, asesor, medicoprincipal, limite, plazomaximo, privado, id_medico) values ('$nombre1','$apellido1','$fechanac','$sexo','$email','$direccion','$prefijo1','$telefono','$prefijo2','$celular','$registrofecha','$registrohora','$expediente','$nombrecompleto','$referidopor','$referidoporespecifique','$prefijo3','$teloficina','$pais','$departamento','$codigopostal','$ciudad', '$cod_municipio', '$cod_departamento','$ocupacion','$doc','$numdoc','$nit','$nrf','$giro','$seguro','$certificado','$poliza','$contratante','$asesor','$medicoprincipal','$limite','$plazomaximo','$privado','$id_medico')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function IngresarPaciente2($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, $cod_municipio, $cod_departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $id_medico){
            $sql="insert into pacientes (nombre1, apellido1, fechanac, sexo, email, direccion, prefijo1, telefono, prefijo2, celular, registrofecha, registrohora, expediente, nombrecompleto, referidopor, referidoporespecifique, prefijo3, teloficina, pais, departamento, codigopostal, ciudad, cod_municipio, cod_departamento, ocupacion, doc, numdoc, nit, nrf, giro, seguro, certificado, poliza, contratante, asesor, medicoprincipal, limite, plazomaximo, privado, id_medico) values ('$nombre1','$apellido1','$fechanac','$sexo','$email','$direccion','$prefijo1','$telefono','$prefijo2','$celular','$registrofecha','$registrohora','$expediente','$nombrecompleto','$referidopor','$referidoporespecifique','$prefijo3','$teloficina','$pais','$departamento','$codigopostal','$ciudad','$cod_municipio','$cod_departamento','$ocupacion','$doc','$numdoc','$nit','$nrf','$giro','$seguro','$certificado','$poliza','$contratante','$asesor','$medicoprincipal','$limite','$plazomaximo','s','$id_medico')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function IngresarPaciente3($conx, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $registrofecha, $registrohora, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, $cod_municipio, $cod_departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo, $privado){
            $sql="insert into pacientes (nombre1, apellido1, fechanac, sexo, email, direccion, prefijo1, telefono, prefijo2, celular, registrofecha, registrohora, expediente, nombrecompleto, referidopor, referidoporespecifique, prefijo3, teloficina, pais, departamento, codigopostal, ciudad, cod_municipio, cod_departamento, ocupacion, doc, numdoc, nit, nrf, giro, seguro, certificado, poliza, contratante, asesor, medicoprincipal, limite, plazomaximo, privado, id_medico) values ('$nombre1','$apellido1','$fechanac','$sexo','$email','$direccion','$prefijo1','$telefono','$prefijo2','$celular','$registrofecha','$registrohora','$expediente','$nombrecompleto','$referidopor','$referidoporespecifique','$prefijo3','$teloficina','$pais','$departamento','$codigopostal','$ciudad','$cod_municipio','$cod_departamento','$ocupacion','$doc','$numdoc','$nit','$nrf','$giro','$seguro','$certificado','$poliza','$contratante','$asesor','$medicoprincipal','$limite','$plazomaximo','$privado','0')";
		    $consulta=mysqli_query($conx,$sql);
		    return $consulta;
        }

        public function ObtenerUsuarioMedico($conx, $login){
            $query = "SELECT * FROM medicos WHERE login = ? ";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosLogin = $consulta->get_result();
            return $datosLogin;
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