<?php
    class PtePrivados{
        public function ObtenerPacientesPrivados($conx){
            $query = "SELECT * FROM pacientes WHERE privado = 's' ORDER BY pid DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function ObtenerCantPacientesPrivados($conx) {
            $query = "SELECT * FROM pacientes WHERE privado = 's' ORDER BY pid DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerPacientesMedico($conx, $id){
            $query = "SELECT * FROM pacientes WHERE privado = 's' AND id_medico = '$id' ORDER BY pid DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function ObtenerCantPacientesMedico($conx, $id) {
            $query = "SELECT * FROM pacientes WHERE privado = 's' AND id_medico = '$id' ORDER BY pid DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }

        public function ObtenerUsuarioMedico($conx, $login){
            $query = "SELECT * FROM medicos WHERE login = ? ";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("s", $login);
            $consulta->execute();
            $datosLogin = $consulta->get_result();
            return $datosLogin;
        }
    }
?>