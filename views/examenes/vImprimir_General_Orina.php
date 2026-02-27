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

                        $this->Cell(57,5,utf8_decode("Orina"),"R");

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

                $pdf->Cell(190,5,utf8_decode("EXAMEN GENERAL DE ORINA"),0,0,'C');

                $pdf->Ln(10);

                $pdf->Cell(190,5,utf8_decode("EXAMEN FÍSICO-QUÍMICO"),0,0,'L');

                $pdf->Ln(10);



                $hema1 = mysqli_query($conx,"select * from resultados_exams where id='$id'");

                while ($hema2 = mysqli_fetch_array($hema1)) {

                    

                    $pdf->Cell(60,5,utf8_decode($hema2['examen2'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado2']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema2['examen3'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado3']),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema2['examen4'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado4']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema2['examen5'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado5'].' mg/dl'),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema2['examen6'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado6']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema2['examen7'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado7'].' mg/dl'),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema2['examen8'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado8']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema2['examen9'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado9'].' mg/dl'),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema2['examen10'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado10'].' Ery/ul'),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema2['examen11'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado11']),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema2['examen12'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado12'].' Leu/ul'),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema2['examen13'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema2['resultado13'].' mg/dl'),1,0,'C');

                }



                $pdf->Ln(20);

                $pdf->Cell(190,5,utf8_decode("EXAMEN MICROSCOPICO"),0,0,'L');

                $pdf->Ln(10);



                $hema3 = mysqli_query($conx,"select * from resultados_exams where id='$id'");

                while ($hema4 = mysqli_fetch_array($hema3)) {

                    

                    $pdf->Cell(60,5,utf8_decode($hema4['examen14'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado14']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema4['examen15'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado15']),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema4['examen16'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado16']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema4['examen17'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado17']),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema4['examen18'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado18']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema4['examen19'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado19']),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema4['examen20'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado20']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema4['examen21'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado21']),1,0,'C');

                    $pdf->Ln(5);

                    $pdf->Cell(60,5,utf8_decode($hema4['examen22'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado22']),1,0,'C');

                    $pdf->Cell(5,5,utf8_decode(''),0,0,'C');

                    $pdf->Cell(60,5,utf8_decode($hema4['examen23'].':'),1,0,'L');

                    $pdf->Cell(30,5,utf8_decode($hema4['resultado23']),1,0,'C');

                }





                        



                $pdf->Output('Resultados de Examenes - '.$nombre1.' '.$nombre2.' '.$apellido1.' '.$apellido2.'.pdf','I');

            }        

        }

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>