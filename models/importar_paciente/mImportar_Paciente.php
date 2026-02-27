<?php
    class ImportarPaciente{
        public function ImportarPacienteOB($conx, $nombres,$apellidos,$fechanac,$sexo,$email,$direccion,$telefono,$celular,$causaprimeravisita,$registrofecha,$registrohora,$expediente,$nombrecompleto,$referidopor,$referidoporespecifique,$teloficina,$pais,$departamento,$codigopostal,$ciudad,$ocupacion,$doc,$numdoc,$nit,$nrf,$giro,$seguro,$certificado,$poliza,$contratante,$asesor){
            $sql = "INSERT INTO pacientes (nombre1,apellido1,fechanac,sexo,email,direccion,telefono,celular,causaprimeravisita,registrofecha,registrohora,expediente,nombrecompleto,referidopor,referidoporespecifique,teloficina,pais,departamento,codigopostal,ciudad,ocupacion,doc,numdoc,nit,nrf,giro,seguro,certificado,poliza,contratante,asesor) VALUES ('$nombres','$apellidos','$fechanac','$sexo','$email','$direccion','$telefono','$celular','$causaprimeravisita','$registrofecha','$registrohora','$expediente','$nombrecompleto','$referidopor','$referidoporespecifique','$teloficina','$pais','$departamento','$codigopostal','$ciudad','$ocupacion','$doc','$numdoc','$nit','$nrf','$giro','$seguro','$certificado','$poliza','$contratante','$asesor')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerPacienteOB($conx, $id){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPteOB = $consulta->get_result();
            return $datosPteOB;
        }

        public function ObtenerCantPacienteOB($conx, $id){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosPte = $consulta->get_result();
            $cantidadRegistros = $datosPte->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerUltimoPacienteOB($conx){
            $query = "SELECT max(pid) AS pid FROM pacientes";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPteOB = $consulta->get_result();
            return $datosPteOB;
        }
    }
?>