<?php
    class Recordatorios{
        public function ObtenerCirugiaID($conx, $event_id){
            $query = "SELECT * FROM cirugias WHERE event_id='$event_id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCirugias = $consulta->get_result();
            return $datosCirugias;
        }

        public function CantObtenerCirugiaID($conx, $event_id){
            $query = "SELECT * FROM cirugias WHERE event_id='$event_id'";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerCumpleMedicos($conx){
            $query = "(select login from medicos where month(fechanac)=month(now()) and
            dayofmonth(fechanac)=dayofmonth(now())) UNION (select login from usuarios where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now()) and (admin='s' or admin='n'))";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCumple = $consulta->get_result();
            return $datosCumple;
        }

        public function CantObtenerCumpleMedicos($conx){
            $query = "(select login from medicos where month(fechanac)=month(now()) and
            dayofmonth(fechanac)=dayofmonth(now())) UNION (select login from usuarios where month(fechanac)=month(now()) and dayofmonth(fechanac)=dayofmonth(now()) and (admin='s' or admin='n'))";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }

        public function ObtenerCumplePacientes($conx){
            $query = "SELECT nombre1,nombre2,apellido1,apellido2 FROM pacientes WHERE month(fechanac)=month(now()) AND dayofmonth(fechanac)=dayofmonth(now())";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosCumple = $consulta->get_result();
            return $datosCumple;
        }

        public function CantObtenerCumplePacientes($conx){
            $query = "SELECT nombre1,nombre2,apellido1,apellido2 FROM pacientes WHERE month(fechanac)=month(now()) AND dayofmonth(fechanac)=dayofmonth(now())";
            $consulta = $conx->prepare($query);
            $consulta->execute();
            $datosExtra = $consulta->get_result();
            $cantidadExtra = $datosExtra->num_rows;
            return $cantidadExtra;
        }
    }
?>