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
    require_once('./models/conexion-latin1.php');
    require("./models/pacientes/mMod.php");

    $obj = new ModPaciente();

    switch ($ac_mod_pac) {
        case 1://Vista de Formulario (Buscar Paciente a Modificar)
            require("./views/pacientes/vBuscarMod.php");
            break;

        case 2://Buscar expediente y mostrar resultado
            $expediente = trim($_POST['numexp']);

            if($expediente == ""){
                echo "Ingrese el Número de Expediente";
                exit();
            }

            $resultado = $obj->ObtenerExpediente($conx, $expediente);
            $resultado2 = $obj->ObtenerCantPaciente($conx, $expediente);

            while($paciente = $resultado->fetch_array()){
                $nombre1 = $paciente['nombre1'];
                $nombre2 = $paciente['nombre2'];
                $apellido1 = $paciente['apellido1'];
                $apellido2 = $paciente['apellido2'];

                $nombreCompleto = $nombre1." ".$nombre2." ".$apellido1." ".$apellido2;
            }

            if($resultado2 === 0){
                echo "No hay pacientes con este expediente";
            }else{
                echo "Pacientes con Expediente <b># ".$expediente."</b>";
                echo "<table>";
                    echo "<tr>";
                        echo "<td>";
                            echo "<b>".$nombreCompleto."</b>";
                        echo "</td>";
                        echo "<td>";
                            echo "<a href="."index.php?acc=go_to_mod&pid=".$expediente.">Modificar</a>";
                        echo "</td>";
                    echo "</tr>";
                echo "</table>";
            }
            break;

        case 3://Ir al formulario para modificar el exp buscado
            $pid = trim($_GET['pid']);

            $resultado = $obj->ObtenerPaciente($conx, $pid);
            $resultado2 = $obj->ObtenerSaldoActual($conx, $pid);

            $array_codigo_depto = array();
            $array_nombre_depto = array();
            $j = 0;

            $resultado3 = $obj->ObtenerDepartamentosDte($conx);
            while ($data1 = $resultado3->fetch_array()) {
                $array_codigo_depto[$j] = $data1['codigo'];
                $array_nombre_depto[$j] = $data1['nombre'];
                $j++;
            }

            $resultado30 = $obj->ObtenerPrefijos($conx);
            $resultado31 = $obj->ObtenerPrefijos($conx);
            $resultado32 = $obj->ObtenerPrefijos($conx);

            require("./views/pacientes/vModPaciente.php");
            break;

        case 4://Update del exp del paciente
            $pid = trim($_POST['pid']);
            $pid = (int)($pid);

            // Campos obligatorios
            $nombre1 = trim($_POST['nombre1']);
            $apellido1 = trim($_POST['apellido1']);

            // Campos opcionales
            $fechanac = trim($_POST['fechanac']);
            $sexo = trim($_POST['sexo']);
            $direccion = trim($_POST['direccion']);
            $telefono = trim($_POST['telefono']);
            $email = trim($_POST['email']);
            $celular = trim($_POST['celular']);
            $expediente = trim($_POST['expediente']);
            $referidopor = trim($_POST['referidopor']);
            $referidoporespecifique = trim($_POST['referidoporespecifique']);
            $pais = trim($_POST['pais']);
            $codigopostal = trim($_POST['codigopostal']);

            if($pais == "SVAAA"){
                $departamento = trim($_POST['departamento1']);
            }else{
                $departamento = trim($_POST['departamento']);
            }
            
            $ciudad = trim($_POST['ciudad']);
            $teloficina = trim($_POST['teloficina']);
            $ocupacion = trim($_POST['ocupacion']);
            $doc = trim($_POST['doc']);
            $numdoc = trim($_POST['numdoc']);
            $nit = trim($_POST['nit']);
            $nrf = trim($_POST['nrf']);
            $giro = trim($_POST['giro']);
            $seguro = trim($_POST['seguro']);
            $certificado = trim($_POST['certificado']);
            $poliza = trim($_POST['poliza']);
            $contratante = trim($_POST['contratante']);
            $asesor = trim($_POST['asesores']);
            $medicoprincipal = trim($_POST['medico_principal']);
            $limite = trim($_POST['limite']);
            $plazomaximo = trim($_POST['plazomaximo']);
            $prefijo1 = trim($_POST['prefijo1']);
            $prefijo2 = trim($_POST['prefijo2']);
            $prefijo3 = trim($_POST['prefijo3']);
            $nombrecompleto = "$nombre1 $apellido1";

            if($pais == "SVAAA"){
                if($departamento == "01"){
                    $municipio = trim($_POST['municipio1']);
                }else if($departamento == "02"){
                    $municipio = trim($_POST['municipio2']);
                }else if($departamento == "03"){
                    $municipio = trim($_POST['municipio3']);
                }else if($departamento == "04"){
                    $municipio = trim($_POST['municipio4']);
                }else if($departamento == "05"){
                    $municipio = trim($_POST['municipio5']);
                }else if($departamento == "06"){
                    $municipio = trim($_POST['municipio6']);
                }else if($departamento == "07"){
                    $municipio = trim($_POST['municipio7']);
                }else if($departamento == "08"){
                    $municipio = trim($_POST['municipio8']);
                }else if($departamento == "09"){
                    $municipio = trim($_POST['municipio9']);
                }else if($departamento == "10"){
                    $municipio = trim($_POST['municipio10']);
                }else if($departamento == "11"){
                    $municipio = trim($_POST['municipio11']);
                }else if($departamento == "12"){
                    $municipio = trim($_POST['municipio12']);
                }else if($departamento == "13"){
                    $municipio = trim($_POST['municipio13']);
                }else if($departamento == "14"){
                    $municipio = trim($_POST['municipio14']);
                }
            }

            if($telefono == ""){
                $prefijo1 = "";
            }else{
                $prefijo1 = $prefijo1;
            }

            if($celular == ""){
                $prefijo2 = "";
            }else{
                $prefijo2 = $prefijo2;
            }

            if($teloficina == ""){
                $prefijo3 = "";
            }else{
                $prefijo3 = $prefijo3;
            }

            if($pais == "SVAAA"){
                $resultado20 = $obj->ObtenerDepartamentosDteCodigo($conx, $departamento);
                while ($data20 = $resultado20->fetch_array()) {
                    $id_depto = $data20['id'];
                    $nombre_depto = $data20['nombre'];
                }

                $resultado21 = $obj->ObtenerMunicipiosDteCodigo($conx, $id_depto, $municipio);
                while ($data21 = $resultado21->fetch_array()) {
                    $nombre_muni = $data21['nombre'];
                }

                $resultado = $obj->ActualizarPaciente($conx, $pid, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $nombre_depto, $codigopostal, $nombre_muni, $municipio, $departamento, $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo);
            }else{
                $resultado = $obj->ActualizarPaciente($conx, $pid, $nombre1, $apellido1, $fechanac, $sexo, $email, $direccion, $prefijo1, $telefono, $prefijo2, $celular, $expediente, $nombrecompleto, $referidopor, $referidoporespecifique, $prefijo3, $teloficina, $pais, $departamento, $codigopostal, $ciudad, '00', '00', $ocupacion, $doc, $numdoc, $nit, $nrf, $giro, $seguro, $certificado, $poliza, $contratante, $asesor, $medicoprincipal, $limite, $plazomaximo);
            }

            echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Paciente modificado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=exp&pid=$pid'+'>ACEPTAR</a>',
                })"."</script>";
            break;

        default:
            # code...
            break;
    }
?>