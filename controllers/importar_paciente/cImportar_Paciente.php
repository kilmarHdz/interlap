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

    require_once("./models/conexion-latin1_ob.php");

    require_once("./models/importar_paciente/mImportar_Paciente.php");



    $obj = new ImportarPaciente();

    switch ($ac_importar_pac) {

        case 1: //Mostrar la vista de Importar Paciente.

            require("./views/importar_paciente/vImportar_Paciente.php");

            break;

        case 2: //Agregar el paciente de OBESTY El Salvador al sistema de INTERLAP.

            $paciente = trim($_POST['id_pac']);



            $resultado1 = $obj->ObtenerPacienteOB($conx2, $paciente);

            $resdatos = $obj->ObtenerCantPacienteOB($conx2, $paciente);



            if ($resdatos < 1){

                //echo "alert('Este Paciente ya no existe');";

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Este paciente ya no existe.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vImportarPacienteOB'+'>ACEPTAR</a>',

                })"."</script>";

            }else{ // del if($resdatos



                while($data = $resultado1->fetch_array()){

                    $nombre1 = $data['nombre1'];

                    $nombre2 = $data['nombre2'];

                    $apellido1 = $data['apellido1'];

                    $apellido2 = $data['apellido2'];

                    $fechanac = $data['fechanac'];

                    $sexo = $data['sexo'];

                    $direccion = $data['direccion'];

                    $telefono = $data['telefono'];

                    $teloficina = $data['teloficina'];

                    $nombre2 = $data['nombre2'];

                    $apellido2 = $data['apellido2'];

                    $email = $data['email'];

                    $celular = $data['celular'];

                    $causaprimeravisita = $data['causaprimeravisita'];

                    $pais = $data['pais'];

                    $codigopostal = $data['codigopostal'];

                    $departamento = $data['departamento'];

                    $ciudad = $data['ciudad'];

                    $ocupacion = $data['ocupacion'];

                    $referidopor = $data['referidopor'];

                    $referidoporespecifique = $data['referidoporespecifique'];

                    $doc = trim($data['doc']);

                    $numdoc = trim($data['numdoc']);

                    $nit = trim($data['nit']);

                    $nrf = trim($data['nrf']);

                    $giro = trim($data['giro']);

                    $seguro = $data['seguro'];

                    $certificado = $data['certificado'];

                    $poliza = $data['poliza'];

                    $contratante = $data['contratante'];

                    $asesor = $data['asesor'];



                    $expediente = $data['expediente'];

                }//del while



                mysqli_close($conx2);



                $nombres = $nombre1." ".$nombre2;

                $apellidos = $apellido1." ".$apellido2;

                $nombrecompleto = "$nombre1 $nombre2 $apellido1 $apellido2";



                $registrofecha = date("Y-m-d");

                $registrohora = date("H:i");



                /*$agregar = "insert into pacientes (nombre1,nombre2,apellido1,apellido2,fechanac,sexo,email,direccion,telefono,celular,causaprimeravisita,registrofecha,registrohora,expediente,nombrecompleto,referidopor,referidoporespecifique,teloficina,pais,departamento,codigopostal,ciudad,sistemanum,estaturacm0,pesoactuallbs0,estaturapies,estaturapulgadas,pesoactuallbs,estaturacm,pesoactualkg,ocupacion,pesoideal,porcentajedegrasa,doc,numdoc,nit,nrf,giro,seguro,certificado,poliza,contratante,asesor) values ('$nombre1','$nombre2','$apellido1','$apellido2','$fechanac','$sexo','$email','$direccion','$telefono','$celular','$causaprimeravisita','$registrofecha','$registrohora','$expediente','$nombrecompleto','$referidopor','$referidoporespecifique','$teloficina','$pais','$departamento','$codigopostal','$ciudad','$sistemanum','$estaturacm0','$pesoactuallbs0','$estaturapies','$estaturapulgadas','$pesoactuallbs','$estaturacm','$pesoactualkg','$ocupacion','$pesoideal','$porcentajedegrasa','$doc','$numdoc','$nit','$nrf','$giro','$seguro','$certificado','$poliza','$contratante','$asesor')";



                $agregar2 = mysqli_query($conx,$agregar) or die("No se pudo");



                $idpaciente = unresmas(mysqli_query($conx,"select max(pid) from pacientes"),0);



                mysqli_close($conx);



                echo "window.location='expediente.php?pid=$idpaciente';";*/

            }



            try {

                $obj->ImportarPacienteOB($conx, $nombres,$apellidos,$fechanac,$sexo,$email,$direccion,$telefono,$celular,$causaprimeravisita,$registrofecha,$registrohora,$expediente,$nombrecompleto,$referidopor,$referidoporespecifique,$teloficina,$pais,$departamento,$codigopostal,$ciudad,$ocupacion,$doc,$numdoc,$nit,$nrf,$giro,$seguro,$certificado,$poliza,$contratante,$asesor);



                $resultado2 = $obj->ObtenerUltimoPacienteOB($conx);

                while ($datos = $resultado2->fetch_array()) {

                    $pid = $datos['pid'];

                }

    

                echo "<script>"."Swal.fire({

                    icon: 'success',

                    title: 'Paciente importado exitosamente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=exp&pid=$pid'+'>ACEPTAR</a>',

                })"."</script>";

            } catch (Exception $e) {

                echo "<script>"."Swal.fire({

                    icon: 'error',

                    title: 'Error al importar Paciente.',

                    text: '',

                    confirmButtonText: 'Aceptar',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    allowEnterKey: false,

                    stopKeydownPropagation: false,

                    showConfirmButton: false,

                    html: '<br><a href='+'index.php?acc=vImportarPacienteOB'+'>ACEPTAR</a>',

                })"."</script>";



                $e->getMessage();

            }

            break;

        default:

            # code...

            break;

    }

?>