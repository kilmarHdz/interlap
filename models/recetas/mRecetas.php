<?php
    class Recetas{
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

        public function ObtenerRecetas($conx, $pid){
            $query = "SELECT * FROM recetas WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerCantRecetas($conx, $pid) {
            $query = "SELECT * FROM recetas WHERE pid = ? ORDER BY id DESC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $pid);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            $cantidadRegistros = $datosRecetas->num_rows;
            return $cantidadRegistros;
        }

        public function IngresarReceta($conx, $pid, $detalle, $fecha, $hora, $user){
            $sql = "INSERT INTO recetas (pid,detalle,fecha,hora,usuario) VALUES ('$pid','$detalle','$fecha','$hora','$user')";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function ObtenerRecetasRapidasAll($conx){
            $query = "SELECT id, nombre FROM recetasrapidas ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerCantRecetasRapidasAll($conx) {
            $query = "SELECT id, nombre FROM recetasrapidas ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            $cantidadRegistros = $datosRecetas->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerRecetasRapidasUser($conx, $user, $categoria){
            $query = "SELECT a.id AS id, a.nombre AS nombre FROM recetasrapidas AS a LEFT JOIN especialidades AS b ON a.categoria = b.id WHERE ((a.creado_por = ?) OR (a.categoria = ? AND (a.rol = 1 OR a.rol = 2))) ORDER BY a.nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("si", $user, $categoria);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            return $datosRecetas;
        }

        public function ObtenerCantRecetasRapidasUser($conx, $user) {
            $query = "SELECT id, nombre FROM recetasrapidas WHERE creado_por = ? ORDER BY nombre ASC";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosRecetas = $consulta->get_result();
            $cantidadRegistros = $datosRecetas->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerMedicoID($conx, $user){
            $query = "SELECT * FROM medicos WHERE login = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $user);
            $consulta->execute();
            $datosMedico = $consulta->get_result();
            return $datosMedico;
        }

        public function ObtenerEspecialidadesMedico($conx, $id){
            $query = "SELECT * FROM medico_especialidad WHERE id_medico = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosEsp = $consulta->get_result();
            return $datosEsp;
        }

        public function ModificarReceta($conx, $detalle, $id){
            $sql = "UPDATE recetas SET detalle = '$detalle' WHERE id = '$id'";
            $consulta = mysqli_query($conx, $sql);
            return $consulta;
        }

        public function EliminarReceta($conx, $id){
            $query = "DELETE FROM recetas where id = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("i", $id);
            $consulta->execute();
            $datosReceta = $consulta->get_result();
            return $datosReceta;
        }
    }
?>