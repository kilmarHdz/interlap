<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

    require_once("./models/conexion-latin1.php");

    require_once("./models/peso_altura/mPeso_altura.php");

    require_once("./controllers/functions.php");



    $obj = new PesoAltura();

    switch ($ac_reg_peso) {

        case 1: //Mostrar la vista de Registro de Peso/Altura.

            $user = $_SESSION['vsUser'];

            $rol = $_SESSION['vsRol'];



            $pid = trim($_GET['pid']);

            $pid = (int)($pid);



            $proced = trim($_GET['proced']);

            $proced = (int)($proced);



            $resultado1 = $obj->ObtenerDatosPaciente($conx, $pid);



            $resultado2 = $obj->ObtenerPesoAltura($conx, $pid);

            $numinfo = $obj->ObtenerCantPesoAltura($conx, $pid);



            $resultado3 = $obj->ObtenerDatosPaciente($conx, $pid);



            require("./views/peso_altura/vPeso_altura.php");

            break;

        case 2: //Mostar la vista de los datos en Pantalla (Ver Proyector).

            $pid = trim($_GET['pid']);

            $pid = (int)($pid);



            $proced = trim($_GET['proced']);

            $proced = (int)($proced);



            require("./views/peso_altura/vFormAddPesoAltura.php");

            break;

        case 3: //Guardar el peso y altura del pte en la base de datos.

            $pid = $_POST['pid'];

            $proced = $_POST['proced'];

            $sistemanum = $_POST['sistemanum'];

            $estatura1 = $_POST['estatura1'];

            $estatura2 = $_POST['estatura2'];

            $estatura3 = $_POST['estatura3'];

            $peso1 = $_POST['peso1'];

            $peso2 = $_POST['peso2'];

            $peso_ideal = $_POST['peso_ideal'];

            $porcentaje = $_POST['porcentaje'];

            $fecha = date("Y-m-d");



            //Libras - Centimetros.

            if($peso1 != "" && $estatura1 != "" && $peso2 == "" && $estatura2 == "" && $estatura3 == ""){

                //Calcular IMC

                $estatura1a = $estatura1/100;

                $estatura1b = $estatura1a * $estatura1a;



                $peso1a = $peso1/(2.2);



                $imc2 = $peso1a/$estatura1b;



                $imc = round($imc2 * 10)/10;

                //------------------------------------------------------------------



                //Convertir libas a kilogramos.

                $kg2 = $peso1/2.2046;

                $kg = number_format($kg2,1,'.','');

                //------------------------------------------------------------------



                //Convertir cm a pies y pulgadas.

                $pies1 = $estatura1/2.54;

                $pies2 = $pies1/12;

                $pies = (int)$pies2;



                $pulgadas1 = $pies1 - ($pies * 12);

                $pulgadas = number_format($pulgadas1,2,'.','');

                //------------------------------------------------------------------



                $categoria = "";



                if($imc >= 18.5 && $imc <= 24.9){

                    $categoria = "Normal";

                }

                    

                if($imc >= 25 && $imc <= 29.9){

                    $categoria = "Sobrepeso";

                }

                    

                if($imc >= 30 && $imc <= 34.9){

                    $categoria = "Obesidad";

                }

                    

                if($imc >= 35 && $imc <= 39.9){

                    $categoria = "Obesidad Severa";

                }

                    

                if($imc >= 40 && $imc <= 49.9){

                    $categoria = "Obesidad Mórbida";

                }

                    

                if($imc >= 50 && $imc <= 59.9){

                    $categoria = "Súper-Obesidad";

                }

                    

                if($imc >= 60){

                    $categoria = "Súper-Súper-Obesidad";

                }



                if($peso_ideal != ""){

                    $exceso = $kg * (2.2) - $peso_ideal;

                }else{

                    $exceso = "";

                    $peso_ideal = "";

                    $porcentaje = "";

                }



                try {

                    $obj->AgregarPesoAltura1($conx, $pid, $fecha, $peso1, $estatura1, $pies, $pulgadas, $kg, $imc, $categoria, 
                    $peso_ideal, $porcentaje, $exceso);
                    // echo 'porcentaje de grasa: '.$porcentaje;
                    //actualizamos la tabla pacientes
                    $obj->update_pacientes_peso($conx, $sistemanum, $estatura1, $peso1, $peso_ideal, $porcentaje, $pid);
                    $obj->deletePesos($conx, $pid);

                    $redirect = <<<REDIRECT

                        <script type="text/javascript" language="javascript">

                            top.location.href="index.php?acc=vPesoAltura&pid=$pid&proced=$proced";

                        </script>

                    REDIRECT;

                    echo $redirect;

                } catch (Exception $e) {

                    $redirect = <<<REDIRECT

                        <script type="text/javascript" language="javascript">

                            top.location.href="index.php?acc=vPesoAltura&pid=$pid&proced=$proced";

                        </script>

                    REDIRECT;

                    echo $redirect;

    

                    $e->getMessage();

                }

            }

            //Libras - Pies/Pulgadas.

            else if($peso1 != "" && $estatura1 == "" && $peso2 == "" && $estatura2 != "" && $estatura3 != ""){

                //Calcular IMC

                $pul1 = $estatura2 * 12;

                $pul2 = $estatura3 * 1;

                $altura = $pul1 + $pul2;

                $altura2 = $altura * $altura;

                $imc2 = $peso1/$altura2 * 703;

                $imc = round($imc2 * 10)/10;

                //------------------------------------------------------------------



                //Categoria.

                $categoria = "";



                if($imc >= 18.5 && $imc <= 24.9){

                    $categoria = "Normal";

                }

                    

                if($imc >= 25 && $imc <= 29.9){

                    $categoria = "Sobrepeso";

                }

                    

                if($imc >= 30 && $imc <= 34.9){

                    $categoria = "Obesidad";

                }

                    

                if($imc >= 35 && $imc <= 39.9){

                    $categoria = "Obesidad Severa";

                }

                    

                if($imc >= 40 && $imc <= 49.9){

                    $categoria = "Obesidad Mórbida";

                }

                    

                if($imc >= 50 && $imc <= 59.9){

                    $categoria = "Súper-Obesidad";

                }

                    

                if($imc >= 60){

                    $categoria = "Súper-Súper-Obesidad";

                }

                //------------------------------------------------------------------



                //Convertir libras a kilogramos.

                $kg2 = $peso1/2.2046;

                $kg = number_format($kg2,1,'.','');

                //------------------------------------------------------------------



                //Convertir pies y pulgadas a centimetros.

                $pul3 = $estatura2 * 12;

                $pul4 = $pul3 + $estatura3;

                $cm2 = $pul4 * 2.54;

                $cm = (int)$cm2;

                //------------------------------------------------------------------



                if($peso_ideal != ""){

                    $exceso = $kg * (2.2) - $peso_ideal;

                }else{

                    $exceso = "";

                    $peso_ideal = "";

                    $porcentaje = "";

                }



                try {

                    $obj->AgregarPesoAltura2($conx, $pid, $fecha, $peso1, $cm, $estatura2, $estatura3, $kg, $imc, $categoria, $peso_ideal, $porcentaje, $exceso);

                    $obj->update_pacientes_peso2($conx, $sistemanum, $estatura2, $estatura3, $peso1, $peso_ideal, $porcentaje, $pid);
                    $obj->deletePesos2($conx, $pid);

                    $redirect = <<<REDIRECT

                        <script type="text/javascript" language="javascript">

                            top.location.href="index.php?acc=vPesoAltura&pid=$pid&proced=$proced";

                        </script>

                    REDIRECT;

                    echo $redirect;

                } catch (Exception $e) {

                    $redirect = <<<REDIRECT

                        <script type="text/javascript" language="javascript">

                            top.location.href="index.php?acc=vPesoAltura&pid=$pid&proced=$proced";

                        </script>

                    REDIRECT;

                    echo $redirect;

    

                    $e->getMessage();

                }

            }

            //Kilogramos - Centimetros.

            else if($peso1 == "" && $estatura1 != "" && $peso2 != "" && $estatura2 == "" && $estatura3 == ""){

                //Calcular IMC.

                $estatura1a = $estatura1/100;

                $estatura1b = $estatura1a * $estatura1a;



                $imc2 = $peso2/$estatura1b;



                $imc = round($imc2 * 10)/10;

                //------------------------------------------------------------------



                //Categoria.

                $categoria = "";



                if($imc >= 18.5 && $imc <= 24.9){

                    $categoria = "Normal";

                }

                    

                if($imc >= 25 && $imc <= 29.9){

                    $categoria = "Sobrepeso";

                }

                    

                if($imc >= 30 && $imc <= 34.9){

                    $categoria = "Obesidad";

                }

                    

                if($imc >= 35 && $imc <= 39.9){

                    $categoria = "Obesidad Severa";

                }

                    

                if($imc >= 40 && $imc <= 49.9){

                    $categoria = "Obesidad Mórbida";

                }

                    

                if($imc >= 50 && $imc <= 59.9){

                    $categoria = "Súper-Obesidad";

                }

                    

                if($imc >= 60){

                    $categoria = "Súper-Súper-Obesidad";

                }

                //------------------------------------------------------------------



                //Convertir cm a pies y pulgadas.

                $pies1 = $estatura1/2.54;

                $pies2 = $pies1/12;

                $pies = (int)$pies2;



                $pulgadas1 = $pies1 - ($pies * 12);

                $pulgadas = number_format($pulgadas1,2,'.','');

                //------------------------------------------------------------------



                //Convertir kg a libras.

                $lbs1 = $peso2/0.45359237;

                $lbs = number_format($lbs1,2,'.','');

                //------------------------------------------------------------------



                if($peso_ideal != ""){

                    $exceso = (double)$peso2 * (2.2) - (double)$peso_ideal;

                }else{

                    $exceso = "";

                    $peso_ideal = "";

                    $porcentaje = "";

                }



                try {

                    $obj->AgregarPesoAltura3($conx, $pid, $fecha, $lbs, $estatura1, $pies, $pulgadas, $peso2, $imc, $categoria, $peso_ideal, $porcentaje, $exceso);
                    $obj->update_pacientes_peso3($conx, $sistemanum, $estatura1, $peso2, $peso_ideal, $porcentaje, $pid);
                    $obj->deletePesos3($conx, $pid);
                    
                    $redirect = <<<REDIRECT

                        <script type="text/javascript" language="javascript">

                            top.location.href="index.php?acc=vPesoAltura&pid=$pid&proced=$proced";

                        </script>

                    REDIRECT;

                    echo $redirect;

                } catch (Exception $e) {

                    $redirect = <<<REDIRECT

                        <script type="text/javascript" language="javascript">

                            top.location.href="index.php?acc=vPesoAltura&pid=$pid&proced=$proced";

                        </script>

                    REDIRECT;

                    echo $redirect;

    

                    $e->getMessage();

                }

            }

            break;

        case 4: //Eliminar registro de peso/altura.

            $id = $_GET['id'];

            $id = (int)($id);



            $pid = $_GET['pid'];

            $pid = (int)($pid);



            $proced = $_GET['proced'];

            $proced = (int)($proced);



            $obj->EliminarPesoAltura($conx, $id);



            echo "<script>"."window.location.replace('index.php?acc=vPesoAltura&pid=$pid&proced=$proced');"."</script>";

            break;

        default:

            # code...

            break;

    }

?>