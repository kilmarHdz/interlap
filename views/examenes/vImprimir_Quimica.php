<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");

    require('fpdf/fpdf.php');



    if(array_key_exists('id',$_GET) && $_GET['id']!=""){

        $id = $_GET['id'];

        $id = (int)($id);

        $ordenid = $_GET['ordenid'];

        $ordenid = (int)($ordenid);

        $pid = $_GET['pid'];

        $pid = (int)($pid);



        $info = mysqli_query($conx,"select * from resultados_exams where id='$id'");

        $resinfo = mysqli_num_rows($info);



        if($resinfo == 0){

            echo "No existe este Examen de Laboratorio";   

        }else{

            while($datos = mysqli_fetch_array($info)){

                $pid = $datos['pid'];

                $hoy = date("Y-m-d");



                $infopaciente = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2,sexo,fechanac from pacientes where pid='$pid'");



                while($patient = mysqli_fetch_array($infopaciente)){

                    $nombre1 = $patient['nombre1'];

                    $nombre2 = $patient['nombre2'];

                    $apellido1 = $patient['apellido1'];

                    $apellido2 = $patient['apellido2'];

                    $sexo = $patient['sexo'];

                    $fechanac = $patient['fechanac'];

                } // del while patient



                $doc = mysqli_query($conx, "select doctor from laboratorio2 where ordenid='$ordenid'");

                while ($nom = mysqli_fetch_array($doc)) {

                    $doctor = $nom['doctor'];

                }



                class PDF extends FPDF{

                    // Cabecera de página

                    function Header()

                    {

                        global $hoy, $nombre1, $nombre2, $apellido1, $apellido2, $tipo_muestra, $sexo, $conx, $ordenid,

                                $fechanac, $doctor, $edad;



                        // Logo

                        $this->Image('./images/logo1b.png',55,8,100);

                        // Arial bold 15

                        $this->SetFont('Arial','B',15);

                        // Movernos a la derecha

                        $this->Cell(80);

                        $this->SetFont('Arial','',10);

                        $this->Ln(30);

                        $this->Cell(12,5,utf8_decode("Fecha: "),"LT");

                        $this->Cell(78,5,utf8_decode(fechanice($hoy)),"TR");

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(22,5,utf8_decode("N° de Orden: "),"LT");

                        $this->Cell(63,5,utf8_decode("$ordenid"),"TR");

                        //

                        $this->Ln();

                        $this->Cell(15,5,utf8_decode("Nombre: "),"L");

                        $this->Cell(75,5,utf8_decode($nombre1.' '.$nombre2.' '.$apellido1.' '.$apellido2),"R");

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(28,5,utf8_decode("Tipo de Muestra: "),"L");

                        $this->Cell(57,5,utf8_decode("Sangre"),"R");

                        //

                        $this->Ln();

                        $this->Cell(11,5,utf8_decode("Sexo: "),"L");

                        $this->Cell(79,5,utf8_decode($sexo),"R");

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(5,5,utf8_decode(""),0);



                        $date = mysqli_query($conx, "select fecha from laboratorio2 where ordenid='$ordenid'");

                        $fecha = mysqli_fetch_array($date);



                        $this->Cell(28,5,utf8_decode("Fecha de Toma: "),"L");

                        $this->Cell(57,5,utf8_decode($fecha['fecha']),"R");

                        $this->Ln();



                        $nacimiento = new DateTime($fechanac);

                        $ahora = new DateTime(date("Y-m-d"));

                        $diferencia = $ahora->diff($nacimiento);

                        $edad = $diferencia->format("%y");



                        $this->Cell(11,5,utf8_decode("Edad: "),"LB");

                        $this->Cell(79,5,utf8_decode($edad.' años.'),"BR");

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(5,5,utf8_decode(""),0);

                        $this->Cell(12,5,utf8_decode("Doctor: "),"LB");

                        $this->Cell(73,5,utf8_decode($doctor),"BR");

                        $this->Ln();

                    }



                    // Pie de página

                    function Footer(){

                        $this->SetY(-15);

                        $this->Image('./images/sello2.png',25,250,40);

                        $this->Image('./images/firma.png',130,250,50);

                        $this->Image('./images/sello1.png',80,255,45);

                        $this->Image('./images/pie2.png',5,280,200);

                        $this->SetFont('Arial','I',8);

                    }

                }



                $pdf = new PDF();

                $pdf->SetFont('Arial','', 10);

                $pdf -> AliasNbPages();

                $pdf->AddPage();



                $pdf->Ln(10);

                $pdf->Cell(190,5,utf8_decode("QUÍMICA SANGUÍNEA"),0,0,'C');

                $pdf->Ln(9);

                $pdf->Cell(60,5,utf8_decode("PRUEBA"),1,0,'L');

                $pdf->Cell(30,5,utf8_decode("RESULTADOS"),1,0,'C');

                $pdf->Cell(30,5,utf8_decode("UNIDAD"),1,0,'C');

                $pdf->Cell(65,5,utf8_decode("RANGOS DE REFERENCIA"),1,0,'C');

                $pdf->Ln(5);



                $hema1 = mysqli_query($conx,"select * from resultados_exams where id='$id'");

                while ($hema2 = mysqli_fetch_array($hema1)) {

                    $examen1 = $hema2['examen1'];

                    $examen2 = $hema2['examen2'];

                    $examen3 = $hema2['examen3'];

                    $examen4 = $hema2['examen4'];

                    $examen5 = $hema2['examen5'];

                    $examen6 = $hema2['examen6'];

                    $examen7 = $hema2['examen7'];

                    $examen8 = $hema2['examen8'];

                    $examen9 = $hema2['examen9'];

                    $examen10 = $hema2['examen10'];

                    $examen11 = $hema2['examen11'];

                    $examen12 = $hema2['examen12'];

                    $examen13 = $hema2['examen13'];

                    $examen14 = $hema2['examen14'];

                    $examen15 = $hema2['examen15'];

                    $examen16 = $hema2['examen16'];

                    $examen17 = $hema2['examen17'];

                    $examen18 = $hema2['examen18'];

                    $examen19 = $hema2['examen19'];

                    $examen20 = $hema2['examen20'];

                    $examen21 = $hema2['examen21'];

                    $examen22 = $hema2['examen22'];

                    $examen23 = $hema2['examen23'];

                    $examen24 = $hema2['examen24'];

                    $examen25 = $hema2['examen25'];

                    $examen26 = $hema2['examen26'];

                    $examen27 = $hema2['examen27'];

                    $examen28 = $hema2['examen28'];

                    $examen29 = $hema2['examen29'];

                    $examen30 = $hema2['examen30'];

                    $examen31 = $hema2['examen31'];



                    switch ($examen1) {

                        case 'Acido Folico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ng/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.6 ng/dL - 18.7 ng/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        case 'Acido Urico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 3.4 mg/dl - 7.0 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 2.4 mg/dl - 5.7 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Albumina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('g/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.8 g/dl - 5.1 g/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dL - 1 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Calcio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Captación de Hierro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen1']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado1']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen2) {

                        case 'Acido Urico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 3.4 mg/dl - 7.0 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 2.4 mg/dl - 5.7 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Albumina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('g/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.8 g/dl - 5.1 g/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dL - 1 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Calcio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Captación de Hierro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen2']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen3) {

                        case 'Albumina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('g/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.8 g/dl - 5.1 g/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dL - 1 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Calcio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Captación de Hierro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen3']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen4) {

                        case 'Bilirrubina Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dL - 1 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Calcio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Captación de Hierro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen4']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen5) {

                        case 'Calcio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Captación de Hierro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen5']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado5']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen6) {

                        case 'Captación de Hierro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('8.6 mg/dL - 10.3 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen6']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen7) {

                        case 'Cloro':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('94 mmol/L - 100 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen7']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado7']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen8) {

                        case 'Colesterol Baja Densidad-LDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('< 100 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen8']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen9) {

                        case 'Colesterol Alta Densidad-HDL':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('40 mg/dl - 60 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen9']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado9']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen10) {

                        case 'Colesterol Total':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 200 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen10']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado10']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen11) {

                        case 'Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),"LRT",0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),"LRT",0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),"LRT",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Hombre: 0.6 mg/dl - 1.2 mg/dl'),"LRT",0,'C');

                            $pdf->Ln(5);

                            $pdf->Cell(60,5,"","LRB",0,'L');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(30,5,"","LRB",0,'C');

                            $pdf->Cell(65,5,utf8_decode('Mujer: 0.5 mg/dl - 1.0 mg/dl'),"LRB",0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen11']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen12) {

                        case 'Depuracion Creatinina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('ml/min'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen12']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado12']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen13) {

                        case 'Evaluacion Totallipido':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen13']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado13']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen14) {

                        case 'Fosfatasa Acida':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen14']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado14']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen15) {

                        case 'Fosfatasa Alcalina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('UI/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen15']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado15']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen16) {

                        case 'Fosforo':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('2.5 mg/dL - 5.0 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen16']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado16']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen17) {

                        case 'Glucosa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('75 mg/dl - 115 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen17']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado17']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen18) {

                        case 'Glucosa Post-Prandrial':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen18']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado18']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen19) {

                        case 'Glucosa Tolerancia':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen19']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado19']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen20) {

                        case 'Hierro Serico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('µg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('37 µg/dL - 145 µg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Insulina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode(''),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen20']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado20']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen21) {

                        case 'Insulina':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode(''),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode(''),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen21']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado21']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen22) {

                        case 'Magnesio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('1.6 mg/dL - 2.5 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen22']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado22']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen23) {

                        case 'Nitrogeno Ureico':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('4.7 mg/dl - 23.4 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen23']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado23']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen24) {

                        case 'Potasio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('3.5 mmol/L - 5.0 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen24']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado24']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen25) {

                        case 'Proteínas Tot. y Dif.':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('gr/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('6.6 gr/dL - 8.7 gr/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen25']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado25']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen26) {

                        case 'Sodio':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen26']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado26']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mmol/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('135 mmol/L - 150 mmol/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen26']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado26']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen26']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado26']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen26']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado26']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen26']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado26']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen26']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado26']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen27) {

                        case 'Transaminasa Oxalacetica-GOT/AST':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen27']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado27']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 40 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen27']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado27']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen27']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado27']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen27']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado27']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen27']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado27']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen28) {

                        case 'Transaminasa Piruvica-GPT /ALT':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen28']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado28']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('U/L'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 U/L - 42 U/L'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen28']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado28']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen28']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado28']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen28']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado28']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen29) {

                        case 'Trigliceridos':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen29']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado29']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dl'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0 mg/dl - 150 mg/dl'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen29']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado29']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen29']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado29']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen30) {

                        case 'Bilirrubina Directa':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen30']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado30']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.0 mg/dL - 0.2 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;



                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen30']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado30']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                    switch ($examen31) {

                        case 'Bilirrubina Indirecta':

                            $pdf->Cell(60,5,utf8_decode($hema2['examen31']),1,0,'L');

                            $pdf->Cell(30,5,utf8_decode($hema2['resultado31']),1,0,'C');

                            $pdf->Cell(30,5,utf8_decode('mg/dL'),1,0,'C');

                            $pdf->Cell(65,5,utf8_decode('0.2 mg/dL - 0.7 mg/dL'),1,0,'C');

                            $pdf->Ln(5);

                        break;

                        

                        default:

                            # code...

                            break;

                    }



                }





                        



                $pdf->Output('Resultados de Examenes - '.$nombre1.' '.$nombre2.' '.$apellido1.' '.$apellido2.'.pdf','I');

            }        

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>