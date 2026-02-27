<?php
    class Listado2{
        public function ObtenerPacientes($conx){
            $query = "SELECT * FROM pacientes ORDER BY apellido1 ASC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            return $datosPacientes;
        }

        public function ObtenerCantPacientes($conx) {
            $query = "SELECT * FROM pacientes ORDER BY pid DESC";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosPacientes = $consulta->get_result();
            $cantidadRegistros = $datosPacientes->num_rows;
            return $cantidadRegistros;
        }
    
    }
?>