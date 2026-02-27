<?php
    class Necesidades{
        public function ObtenerPacienteID($conx, $pid){
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPaciente = $consulta->get_result();
            return $datosPaciente;
        }

        public function ObtenerCantPacienteID($conx, $pid) {
            $query = "SELECT * FROM pacientes WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }

        public function IngresarNecesidad($conx, $pid, $fechacita, $nombre, $medico, $codigo, $insumo, $cant_insumo, $proveedor, $descripcion_insumo, $nom_equipo, $cant_equipo, $descripcion_equipo, $usuario){
            $sql = "INSERT INTO necesidadesno (pid,fecha,paciente,medico,codigo,nombre_insumo,cant_insumo,proveedor,descripcion_insumo,nombre_equipo,cant_equipo,descripcion_equipo,cubierta,agregado_por,modificado_por) VALUES ('$pid','$fechacita','$nombre','$medico','$codigo','$insumo','$cant_insumo','$proveedor','$descripcion_insumo','$nom_equipo','$cant_equipo','$descripcion_equipo','No','$usuario','---')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerNecesidades($conx, $pid){
            $query = "SELECT * FROM necesidadesno WHERE pid = ? ORDER BY fecha DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosNecesidades = $consulta->get_result();
            return $datosNecesidades;
        }

        public function ObtenerCantNecesidades($conx, $pid) {
            $query = "SELECT * FROM necesidadesno WHERE pid = ? ORDER BY fecha DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosNecesidades = $consulta->get_result();
            $cantidadRegistros = $datosNecesidades->num_rows;
            return $cantidadRegistros;
        }

        public function nameMedico($conx, $login){
            $sql = "SELECT nombre FROM medicos where login = ?";
            $stmt = $conx->prepare($sql);
            $stmt->bind_param('s', $login);
            $stmt->execute();
            $resultado1 = $stmt->get_result();
            $nombre = NULL;
            if($resultado1->num_rows>0){
                $fila = $resultado1->fetch_assoc();
                $nombre = $fila['nombre'];
            }
            return $nombre;
        }
    }
?>