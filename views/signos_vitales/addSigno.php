
<?php

    session_start();



    if(array_key_exists('id', $_POST) && array_key_exists('fr', $_POST) && array_key_exists('ta', $_POST)) {

        require_once(__DIR__ . '/../../controllers/functions.php');

        require_once(__DIR__ . '/../../models/conexion-latin1.php');

        require_once(__DIR__ . '/../../models/signos_vitales/mSignosVitales.php');



        $signosVitales4 = new signosVitales();



        $id = trim($_POST['id']);

        $pulso = trim($_POST['pulso']);

        $ta = trim($_POST['ta']);

        $ta2 = trim($_POST['ta2']);

        $fr = trim($_POST['fr']);

        $sat02 = trim($_POST['sat02']);

        $temp = trim($_POST['temp']);

        $dreno = trim($_POST['dreno']);

        $diuresis = trim($_POST['diuresis']);

        $hgt = trim($_POST['hgt']);

        //$otro1 = trim($_POST['otro1']);

        //$otro2 = trim($_POST['otro2']);

        //$otro3 = trim($_POST['otro3']);



        $esteUsuario = $_SESSION['vsUser'];



        date_default_timezone_set('America/El_Salvador');

        $fecha = date("Y-m-d");

        $hora = date("H:i");





        if($pulso == "") {

            echo "alert('Pulso es obligatorio');";

            exit();

        }



        if($pulso != ""){

            if(!ctype_digit($pulso)) {

                echo "alert('El Pulso debe ser número entero');";

                exit();

            }

            if($pulso < 20 || $pulso > 200) {

                echo "alert('El Pulso debe estar en el rango de 20 a 200');";

                exit();

            }

        }



        if($ta == "") {

            echo "alert('La TA diastólica es obligatoria');";

            exit();

        }



        if($ta != "") {

            if(!ctype_digit($ta)){

                echo "alert('La TA diastólica debe ser número entero');";

                exit();

            }

            if($ta < 0 || $ta > 300){

                echo "alert('La TA diastólica debe estar en el rango de 0 a 300');";

                exit();

            }

        }



        if($ta2 == "") {

            echo "alert('La TA sistólica es obligatoria');";

            exit();

        }



        if($ta2 != "") {

            if(!ctype_digit($ta2)) {

                echo "alert('La TA sistólica debe ser número entero');";

                exit();

            }

            if($ta2 < 0 || $ta2 > 200) {

                echo "alert('La TA sistólica debe estar en el rango de 0 a 200');";

                exit();

            }

        }



        if($fr == "") {

            echo "alert('La Frecuencia Respiratoria es obligatoria');";

            exit();

        }



        if($fr != ""){

            if(!ctype_digit($fr)){

                echo "alert('La Frecuencia Respiratoria debe ser número entero');";

                exit();

            }

            if($fr < 2 || $fr > 60){

                echo "alert('La Frecuencia Respiratoria debe estar en el rango de 2 a 60');";

                exit();

            }

        }



        if($sat02 == "") {

            echo "alert('La Saturación de Oxígeno es obligatoria');";

            exit();

        }

        

        if($sat02 != ""){

            if(!ctype_digit($sat02)){

                echo "alert('La Saturación de Oxígeno debe ser número entero');";

                exit();

            }



            if($sat02 < 0 || $sat02 > 100){

                echo "alert('La Saturación de Oxígeno debe estar en el rango de 0 a 100');";

                exit();

            }

        }



        if($temp != ""){

            if(!is_numeric($temp)) {

                echo "alert('La Temperatura debe ser número entero');";

                exit();

            }



            if($temp < 30 || $temp > 42) {

                echo "alert('La Temperatura debe estar en el rango de 30 a 42');";

                exit();

            }

        }



        if($dreno != "") {

            if(!ctype_digit($dreno)){

                echo "alert('El Dreno debe ser número entero');";

                exit();

            }



            if($dreno < 0 || $dreno > 1000){

                echo "alert('El Dreno debe estar en el rango de 0 a 1000');";

                exit();

            }

        }



        if($diuresis != "") {

            if(!ctype_digit($diuresis)) {

                echo "alert('La Diuresis debe ser número entero');";

                exit();

            }



            if($diuresis < 0 || $diuresis > 2000) {

                echo "alert('La Diuresis debe estar en el rango de 0 a 2000');";

                exit();

            }

        }
        
        
        if($hgt != "") {

            if(!ctype_digit($hgt)) {

                echo "alert('HGT debe ser número entero');";

                exit();

            }



            if($hgt < 0 || $hgt > 999) {

                echo "alert('HGT debe estar en el rango de 0 a 999');";

                exit();

            }

        }



        $signosVitales4->agregarSignosVitales($conx, $id, $fecha, $hora, $pulso, $ta, $fr, $sat02, $temp, $dreno, $diuresis, $esteUsuario, $ta2, $hgt);



        echo "top.location.href='../../index.php?acc=vDetalleGrupoSignos&proced=$id';";

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>