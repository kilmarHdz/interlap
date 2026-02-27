<?php

    class PesoAltura{

        public function ObtenerDatosPaciente($conx, $pid){

            $query = "SELECT * FROM pacientes WHERE pid = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosPaciente = $consulta->get_result();

            return $datosPaciente;

        }



        public function ObtenerPesoAltura($conx, $pid){

            $query = "SELECT * FROM peso_altura WHERE pid = ? ORDER BY fecha DESC, id DESC";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosPesoAltura = $consulta->get_result();

            return $datosPesoAltura;

        }



        public function ObtenerCantPesoAltura($conx, $pid) {

            $query = "SELECT * FROM peso_altura WHERE pid = ? ORDER BY fecha DESC, id DESC";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $pid);

            $consulta->execute();

            $datosPesoAltura = $consulta->get_result();

            $cantidadRegistros = $datosPesoAltura->num_rows;

            return $cantidadRegistros;

        }



        public function AgregarPesoAltura1($conx, $pid, $fecha, $peso1, $estatura1, $pies, $pulgadas, $kg, $imc, $categoria, $peso_ideal, $porcentaje, $exceso) {

            $sql = "INSERT INTO peso_altura
            (pid, fecha, peso_libras1, altura_cm1, peso_libras2, altura_pies2, altura_pulgadas2, peso_kg3, altura_cm3, 
            imc, categoria, peso_ideal, porcentaje_grasa, exceso_peso) VALUES('$pid','$fecha','$peso1','$estatura1',
            '$peso1','$pies','$pulgadas','$kg','$estatura1','$imc','$categoria','$peso_ideal','$porcentaje','$exceso')";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }

        //-------------------------------------------------------------------------------------------------------------------------------//
        public function update_pacientes_peso($conx, $sistemanum, $estatura1, $peso1, $peso_ideal,$porcentaje, $pid) {
            $sql = "UPDATE pacientes SET sistemanum = ?, estaturacm0 = ?, pesoactuallbs0 = ?, pesoideal = ?, porcentajedegrasa = ? WHERE pid = ?";
            $stmt = $conx->prepare($sql);
            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $stmt->bind_param('ssssss', $sistemanum, $estatura1, $peso1, $peso_ideal, $porcentaje, $pid);
            $res = $stmt->execute();
            return $res;
        }
        public function deletePesos($conx, $pid){
            $sql = "UPDATE pacientes SET estaturapies = NULL, estaturapulgadas = NULL, pesoactuallbs = NULL, estaturacm = NULL, pesoactualkg = NULL WHERE pid = ?";
            $stmt = $conx->prepare($sql);
            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $stmt->bind_param('s',$pid);
            $res = $stmt->execute();
            return $res;
        }
        public function update_pacientes_peso2($conx, $sistemanum, $estatura2, $estatura3, $peso1, $peso_ideal, $porcentaje, $pid) {
            $sql = "UPDATE pacientes SET sistemanum = ?, estaturapies = ?, estaturapulgadas = ?, pesoactuallbs = ?, pesoideal = ?, porcentajedegrasa = ? WHERE pid = ? ";
            $stmt = $conx->prepare($sql);
            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $stmt->bind_param('sssssss', $sistemanum, $estatura2, $estatura3, $peso1, $peso_ideal, $porcentaje, $pid);
            $res = $stmt->execute();
            return $res;
        }
        public function deletePesos2($conx, $pid){
            $sql = "UPDATE pacientes SET estaturacm0=null, pesoactuallbs0=null, pesoactualkg=null, estaturacm=null WHERE pid = ?";
            $stmt = $conx->prepare($sql);
            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $stmt->bind_param('s',$pid);
            $res = $stmt->execute();
            return $res;
        }
        public function update_pacientes_peso3($conx, $sistemanum, $estatura1, $peso2, $peso_ideal, $porcentaje, $pid) {
            $sql = "UPDATE pacientes SET sistemanum = ?, estaturacm = ?, pesoactualkg = ?, pesoideal = ?, porcentajedegrasa = ? WHERE pid = ? ";
            $stmt = $conx->prepare($sql);
            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $stmt->bind_param('ssssss', $sistemanum, $estatura1, $peso2, $peso_ideal, $porcentaje, $pid);
            $res = $stmt->execute();
            return $res;
        }
        public function deletePesos3($conx, $pid){
            $sql = "UPDATE pacientes SET estaturacm0=null, pesoactuallbs0=null, estaturacm0=null, pesoactuallbs0=null, estaturapies=null,estaturapulgadas=null,pesoactuallbs=null WHERE pid = ?";
            $stmt = $conx->prepare($sql);
            if ($stmt === false) {
                die('Error en la preparación de la consulta: ' . $conx->error);
            }
            $stmt->bind_param('s',$pid);
            $res = $stmt->execute();
            return $res;
        }
        //-------------------------------------------------------------------------------------------------------------------//
        
        public function AgregarPesoAltura2($conx, $pid, $fecha, $peso1, $cm, $estatura2, $estatura3, $kg, $imc, $categoria, $peso_ideal, $porcentaje, $exceso) {

            $sql = "INSERT INTO peso_altura
            (pid, fecha, peso_libras1, altura_cm1, peso_libras2, altura_pies2, altura_pulgadas2, peso_kg3, altura_cm3, imc, categoria, peso_ideal, porcentaje_grasa, exceso_peso) VALUES('$pid','$fecha','$peso1','$cm','$peso1','$estatura2','$estatura3','$kg','$cm','$imc','$categoria','$peso_ideal','$porcentaje','$exceso')";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }



        public function AgregarPesoAltura3($conx, $pid, $fecha, $lbs, $estatura1, $pies, $pulgadas, $peso2, $imc, $categoria, $peso_ideal, $porcentaje, $exceso) {

            $sql = "INSERT INTO peso_altura(pid, fecha, peso_libras1, altura_cm1, peso_libras2, altura_pies2, altura_pulgadas2, peso_kg3, altura_cm3, imc, categoria, peso_ideal, porcentaje_grasa, exceso_peso) VALUES('$pid','$fecha','$lbs','$estatura1','$lbs','$pies','$pulgadas','$peso2','$estatura1','$imc','$categoria','$peso_ideal','$porcentaje','$exceso')";

            $consulta = mysqli_query($conx, $sql);

            return $consulta;

        }



        public function EliminarPesoAltura($conx, $id){

            $query = "DELETE FROM peso_altura WHERE id = ?";

            $consulta = $conx->prepare($query);

            $consulta->bind_param("i", $id);

            $consulta->execute();

            $datosPesoAltura = $consulta->get_result();

            return $datosPesoAltura;

        }

    }

?>