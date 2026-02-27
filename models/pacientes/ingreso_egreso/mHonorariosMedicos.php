<?php
    class honorariosMedicos {
        public function obtenerNommbreMedico($conx) {
            $sql = "SELECT id, nombre FROM medicos ORDER BY nombre ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosNomMedico = $consulta->get_result();
            return $datosNomMedico;
        }

        public function obtenerNombreMedicosExternos($conx) {
            $sql = "SELECT id, nombre FROM medicosexternos ORDER BY nombre ASC";
            $consulta = $conx->prepare($sql);
            $consulta->execute();
            $datosNomMedicoExterno = $consulta->get_result();
            return $datosNomMedicoExterno;
        }
    }
?>