<?php
    class ImportarPtePrivado{
        public function UpdatePacientePrivadoEstado($conx, $pid){
            $privado = '';
            $id_medico = 0;

            $query = "UPDATE pacientes SET privado = ?, id_medico = ? WHERE pid = ?";
            $consulta = $conx->prepare($query);
            $consulta->bind_param("sii", $privado, $id_medico, $pid);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }
    }
?>