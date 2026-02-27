<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<link rel="stylesheet" href="./assets/css/general.css">
<link rel="stylesheet" href="./assets/css/examenes/examennew.css">
<script type='text/javascript' src='./assets/js/scw.js'></script>

<div class="rightdiv2">
    <script>
      function toggleCultivo() {
            let select = document.getElementById("examen");
            let contenidoCultivo = document.getElementById("contenido-cultivo");

            if (select && contenidoCultivo) {
                if (select.value === "Positivo") {
                    contenidoCultivo.style.display = "block";
                } else {
                    contenidoCultivo.style.display = "none";
                }
            }
        }

        function toggleConteo() {
            let select = document.getElementById("examen");
            let contenidoconteo = document.getElementById("contenido-conteo");
        
            if (select && contenidoconteo) {
                if (select.value === "Positivo") {
                    contenidoconteo.style.display = "block";
                } else {
                    contenidoconteo.style.display = "none";
                }
            }
        }

        function toggleObservacion() {
            let select = document.getElementById("examen");
            let contenidoobservacion = document.getElementById("contenido-observacion");
        
            if (select && contenidoobservacion) {
                if (select.value === "Positivo") {
                    contenidoobservacion.style.display = "block";
                } else {
                    contenidoobservacion.style.display = "none";
                }
            }
        }

        // Llamar a la función al cargar la página para verificar el estado inicial
        window.onload = function() { 
            toggleCultivo();
            toggleConteo();
            toggleObservacion();
        };

        document.addEventListener("DOMContentLoaded", function() { 

    const btnAddAntibiograma = document.getElementById("btnAddAntibiograma");
    const antibiogramaContainer = document.getElementById("antibiogramaContainer");  
 

    btnAddAntibiograma.addEventListener("click", function() { 
 
        // Crear un nuevo div con dos inputs
        const newRow = document.createElement("div");
        newRow.style.marginBottom = "10px"; // Espaciado entre filas
        newRow.className = "antibiogramadiv";

        // Input para "Sensible"
        const inputSensible = document.createElement("input");
        inputSensible.type = "text";
        inputSensible.name = "sensible[]";
        inputSensible.size = "20";
        inputSensible.placeholder = "Sensible";

 
        // Añadir los inputs al div
        newRow.appendChild(inputSensible);

        // Crear un nuevo div con dos inputs
        const newRow1 = document.createElement("div");
        newRow1.style.marginBottom = "10px"; // Espaciado entre filas
        newRow1.className = "antibiogramadiv";

        // Input para "Resistente"
        const inputResistente = document.createElement("input");
        inputResistente.type = "text";
        inputResistente.name = "resistente[]";
        inputResistente.size = "20";
        inputResistente.placeholder = "Resistente";


        newRow1.appendChild(inputResistente);


        //Campo de antibiotico
        // Crear un nuevo div con dos inputs
        const newRow2 = document.createElement("div");
        newRow2.style.marginBottom = "10px"; // Espaciado entre filas
        newRow2.className = "antibiogramadiv";

        // Input para "Sensible"
        const inputAntibiotico = document.createElement("input");
        inputAntibiotico.type = "text";
        inputAntibiotico.name = "antibiotico[]";
        inputAntibiotico.size = "20";
        inputAntibiotico.placeholder = "Antibiotico";

        // Añadir los inputs al div
        newRow2.appendChild(inputAntibiotico);
        
        //Campo de CIM
        // Crear un nuevo div con dos inputs
        const newRow3 = document.createElement("div");
        newRow3.style.marginBottom = "10px"; // Espaciado entre filas
        newRow3.className = "antibiogramadiv";

        // Input para "Sensible"
        const inputCIM = document.createElement("input");
        inputCIM.type = "text";
        inputCIM.name = "cim[]";
        inputCIM.size = "20";
        inputCIM.placeholder = "CIM";

        // Añadir los inputs al div
        newRow3.appendChild(inputCIM);

        // Añadir el div al contenedor
        
        antibiogramaContainer.appendChild(newRow2);
        antibiogramaContainer.appendChild(newRow3);
        antibiogramaContainer.appendChild(newRow);
        antibiogramaContainer.appendChild(newRow1);
 
    });
});

    </script>
<div class="rightdiv2">
    <div class="contenedor">
        <div class="contenidoarriba"> 
    <?php
    if (array_key_exists('ordenid', $_GET) && $_GET['ordenid'] != "") {
        if ($resdatos < 1) {
            $regenerar = <<<REGEN
                    No existe esta Orden de Laboratorio<br /><br />
                REGEN;
            echo $regenerar;
            exit();
        } else {
            while ($data = $res1->fetch_array()) {
                $pid = $data['pid'];
                $orden_id = $data['ordenid'];
                $doctor = $data['doctor'];
                $esteuser = $data['usuario'];
                $res2 = $obj->ObtenerUsuarioLogin($conx, $esteuser);
                $resnombreusuario = $obj->ObtenerCantUsuarioLogin($conx, $esteuser);
                if ($resnombreusuario > 0) {
                    while ($esteusuario = $res2->fetch_array()) {
                        $nombre = $esteusuario['nombre'];
                        $apellido = $esteusuario['apellido'];
                        $mostrarusuario = $nombre . " " . $apellido;
                    }
                } else {
                    $mostrarusuario = "";
                }
                $mostrarfecha = fechaok($data['fecha']);
                $res3 = $obj->ObtenerPacienteID($conx, $pid);
                while ($info = $res3->fetch_array()) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                }
                echo <<<REGEN
                        <div align="center" class="form-title">Agregar Resultados de Examenes de <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div>
                        <div class="action-buttons" align="center">
                            <a href="index.php?acc=exp&pid=$pid" class="btn-primary">VER ESTE EXPEDIENTE</a>
                            <a href="index.php?acc=vAddExamenes&ordenid=$ordenid" class="btn-primary">VER EXÁMENES ORDEN</a>
                        </div><br />
                        <div class="primero" align="center">Examenes de Laboratorio creados el <b>$mostrarfecha</b> por <b>$mostrarusuario ($esteuser)</b></div><br />
                    REGEN;
                //---------------- MOSTRAR FORMULARIO --------------------------------------- 
                echo "<div class='primero' style='display: block;'>"; 
                echo "<form name='mod_hematologia' id='mod_hematologia' action='index.php?acc=update_respuestas_examenes' method='POST'>";
                $exam = mysqli_query($conx, "select  * from resultados_exams where ordenid='$ordenid' and pid='$pid'  and grupoid='$grupoid' order by id asc");
                $estecontador = 0;
                $MicroorganismoAisladoShowed = false;
                $DivCultivoOpen = false;
                $index = 1;
                $IndexDefault = 1;
                $antibiogramacount = 1;
                $observacionesHTML = '';

                foreach ($exam as $resultados) {
                    $exam = trim($resultados['examen1']);
                    // Verificar si el caso requiere 'grupoid'
                    if (!empty($resultados['examen_relacionado'])) {
                        $examen = $resultados['examen1'] . ' - ' . $resultados['examen_relacionado'];
                    } else {
                        $examen = $resultados['examen1'] . ' - ' . $resultados['grupoid'] . ' - ' . $resultados['examen_relacionado'];
                    }
                    $funciones = new FuncionesExamenes;
                    $medida = $funciones->Medida($exam);
                    switch ($examen) {
                            //Comienzan los subexamenes de hemograma
                        case 'Glóbulos Rojos - Hemograma':
                            echo "<div align='center'><b>RESULTADOS DE EXAMEN DE HEMOGRAMA</b></div><br />";
                            echo "<div align='center'><b>LÍNEA ROJA</b></div><br />";
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> 10^12/l </div>";
                            break;
                        case 'HT - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div><br/><br/>";
                            break;
                        case 'Hemoglobina - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> g/dl</div>";
                            break;
                        case 'VCM - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> fl</div><br/><br/>";
                            break;
                        case 'MCH - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> pgr</div>";
                            break;
                        case 'MCHC - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> gr/dl </div><br/><br/>";
                            break;
                        case 'RDW-CV - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div>";
                            break;
                        case 'RDW-SD - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> fl</div><br/><br/>";
                            break;
                        case 'Glóbulos Blancos - Hemograma':
                            echo "<div align='center'><b>LÍNEA BLANCA</b></div><br />";
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> 10^9/L </div>";
                            break;
                        case 'Granulocitos - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div><br/><br/>";
                            break;
                        case 'Linfocitos - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div>";
                            break;
                        case 'Células Medias - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div><br/><br/>";
                            break;
                        case 'Neutrófilos - Hemograma':
                            echo "<div align='center'><b>RECUENTO MANUAL</b></div><br />";
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div>";
                            break;
                        case 'Monocitos - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div><br/><br/>";
                            break;
                        case 'Eosinófilos - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div>";
                            break;
                        case 'Basófilos - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div><br/><br/>";
                            break;
                        case 'Bandas - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div>";
                            break;
                        case 'Plaquetas - Hemograma':
                            echo "<div align='center'><b>LÍNEA PLAQUETARIA</b></div><br />";
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> 10^9/L </div>";
                            break;
                        case 'MVP - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> fl </div><br/><br/>";
                            break;
                        case 'PDW - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div>";
                            break;
                        case 'PCT - Hemograma':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> % </div><br/><br/>";
                            break;
                        case 'Observaciones - Hemograma':
                            echo "<div class='metadiv1'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='80'>  </div><br/><br/>";
                                                        echo "<div align='center'><b>FIN DE LOS RESULTADOS DE HEMOGRAMA</b></div><br /><br /><br />";
                            break;
                            //Fin de los resultados de hemograma
                            //Comienza el examen general de orina

                        case 'Color - EXAMEN GENERAL DE ORINA':
                            echo "<div align='center'><b>RESULTADOS DE EXAMEN GENERAL DE ORINA</b></div><br />";
                            echo "<div align='center'><b>EXAMEN FÍSICO-QUÍMICO</b></div><br />";
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Densidad - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'Aspecto - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Ph - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'Sangre/Hemoglobina - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'>Ery/ul</div>";
                            break;
                        case 'Esterasa Leucocitaria - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'>Leu/ul</div><br/><br/>";
                            break;
                        case 'Nitritos - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Proteínas - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> mg/dl</div><br/><br/>";
                            break;
                        case 'Glucosa - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> mg/dl</div>";
                            break;
                        case 'Cuerpos Cetonicos - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> mg/dl</div><br/><br/>";
                            break;
                        case 'Urobilinogeno - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> </div>";
                            break;
                        case 'Bilirrubina - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> mg/dl</div><br/><br/>";
                            break;
                        case 'Hematíes - EXAMEN GENERAL DE ORINA':
                            echo "<div align='center'><b>EXAMEN MICROSCOPICO</b></div><br />";
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> X Campo </div>";
                            break;
                        case 'Leucocitos - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'> X Campo </div><br/><br/>";
                            break;
                        case 'Cel. Epiteliales Escamosas - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Cel. Epiteliales Redondas - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'Cilindros - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Cristales - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'Bacterias - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Levaduras - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'HIFAS - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div>";
                            break;
                        case 'Filamentos Mucoides - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'Parasitos - EXAMEN GENERAL DE ORINA':
                            echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'></div><br/><br/>";
                            break;
                        case 'Observaciones - EXAMEN GENERAL DE ORINA':
                        echo "<div class='metadiv1'>
                            <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='80'>  </div><br/><br/>";
                            echo "<div align='center'><b>FIN DE LOS RESULTADOS DE ORINA</b></div><br />";
                        break;
                        //Fin de los resultados de el examen general de orina
                        //Caso de el grupo bacteriologia para antibiograma
                        case 'Urocultivo - 4 - ':
                            echo "<div class='metadiv'>
                                <b>" . $resultados['examen1'] . "</b>: 
                                <select name='examen[" . $resultados['id'] . "]' id='examen' style='width: 150px;' onchange='toggleCultivo(); toggleConteo(); toggleObservacion();'>
                                    <option value=''" . ($resultados['resultado1'] == '' ? ' selected' : '') . "></option>
                                    <option value='Positivo'" . ($resultados['resultado1'] == 'Positivo' ? ' selected' : '') . ">Positivo</option>
                                    <option value='Negativo'" . ($resultados['resultado1'] == 'Negativo' ? ' selected' : '') . ">Negativo</option>
                                </select>
                            </div>";
                            break;
                        case 'Conteo de Colonias - 4 - ':
                            echo "<div class='metadiv'>";
                            echo "<div id='contenido-conteo' style='display: none;'>";
                            echo "<b style='width: 200px; display: inline-block; text-align: left;'>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'>$medida</div><br/><br/>";
                            echo "</div>";
                            break;
                        case 'Observacion - 4 - ':
                            echo "<div id='contenido-observacion' style='display: none;'>";
                            echo "<b>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='96'><br/><br/>";
                             // Botón para añadir antibiograma y contenedor donde se agregarán los inputs
 
                            echo "<div align='center'>
                                <button type='button' class='btn-secondary' id='btnAddAntibiograma'>Añadir antibiograma</button><br/><br/><br/>
                                </div>";
                            echo "</div>";
                            if($antibiogramacount === 1){
                                if (!$DivCultivoOpen){ 
                                    echo "<div id='contenido-cultivo' style='display: none;'>";
                                    $DivCultivoOpen = true;
                                }
                                // Determinar si hay datos en 'sensible' y 'resistente'
                                $mostrarAntibiograma = !empty($resultados['sensible']) || !empty($resultados['resistente']) || !empty($resultados['antibiotico']) || !empty($resultados['cim']);
                                 
                                echo "<div id='antibiogramaContainer'>"; 
                                echo "<div class='metadiv'>
                                <b style='width: 200px; display: inline-block; text-align: right;'>Microorganismo Aislado</b>: <input type='text' name='microorganismo[" . $resultados['id'] . "]' id='microorganismo' value='" . $resultados['microorganismo_aislado'] . "' size='10'></div><br/><br/>";
                                $MicroorganismoAisladoShowed = true;
                                // Si hay datos, mostrar los inputs con valores prellenados
                                if ($mostrarAntibiograma) {
                                    echo "<div class='antibiogramadiv'>
                                    <input type='text' name='antibiograma[$resultados[id]][antibiotico]' size='20' placeholder='antibiotico' value='" . ($resultados['antibiotico']) . "'>
                                    </div>";
                                    echo "<div class='antibiogramadiv'>
                                    <input type='text' name='antibiograma[$resultados[id]][cim]' size='20' placeholder='cim' value='" . ($resultados['cim']) . "'>
                                    </div>";
                                    echo "<div class='antibiogramadiv'>
                                    <input type='text' name='antibiograma[$resultados[id]][sensible]' size='20' placeholder='Sensible' value='" . ($resultados['sensible']) . "'>
                                    </div>";
                                    echo "<div class='antibiogramadiv'>
                                    <input type='text' name='antibiograma[$resultados[id]][resistente]' size='20' placeholder='Resistente' value='" . ($resultados['resistente']) . "'>
                                    </div>";
                                }
                                echo "</div>"; // Cierre de antibiogramaContainer
                            }
                            break;
                        case 'Antibiograma - 4 - ': 
                            if (!$DivCultivoOpen){ 
                                echo "<div id='contenido-cultivo' style='display: none;'>";
                                $DivCultivoOpen = true;
                            }
                            // Determinar si hay datos en 'sensible' y 'resistente'
                            $mostrarAntibiograma = !empty($resultados['sensible']) || !empty($resultados['resistente']) || !empty($resultados['antibiotico']) || !empty($resultados['cim']);
                             
                            echo "<div id='antibiogramaContainer'>"; 
                            if($MicroorganismoAisladoShowed === false){
                                echo "<div class='metadiv'>
                                <b style='width: 200px; display: inline-block; text-align: right;'>Microorganismo Aislado</b>: <input type='text' name='microorganismo[" . $resultados['id'] . "]' id='microorganismo' value='" . $resultados['microorganismo_aislado'] . "' size='10'></div><br/><br/>";
                                $MicroorganismoAisladoShowed = true;
                            }
                            // Si hay datos, mostrar los inputs con valores prellenados
                            if ($mostrarAntibiograma) {
                                echo "<div class='antibiogramadiv'>
                                <input type='text' name='antibiograma[$resultados[id]][antibiotico]' size='20' placeholder='antibiotico' value='" . ($resultados['antibiotico']) . "'>
                                </div>";
                                echo "<div class='antibiogramadiv'>
                                <input type='text' name='antibiograma[$resultados[id]][cim]' size='20' placeholder='cim' value='" . ($resultados['cim']) . "'>
                                </div>";
                                echo "<div class='antibiogramadiv'>
                                <input type='text' name='antibiograma[$resultados[id]][sensible]' size='20' placeholder='Sensible' value='" . ($resultados['sensible']) . "'>
                                </div>";
                                echo "<div class='antibiogramadiv'>
                                <input type='text' name='antibiograma[$resultados[id]][resistente]' size='20' placeholder='Resistente' value='" . ($resultados['resistente']) . "'>
                                </div>";
                            }
                            echo "</div>"; // Cierre de antibiogramaContainer
                            $antibiogramacount ++;
                            break;
                        //Fin de el grupo de Bacteriología
                        //Comienza el examen general de heces
                        case 'Color - Heces General':
                            if($index !== 1){
                                echo "<br/><br/><br/><br/>";
                            } 
                            echo "<div align='center'><b>RESULTADOS DE EXAMEN GENERAL DE HECES</b></div><br />";
                            echo "<div class='metadiv'>
                            <b style='width: 140px; display: inline-block; text-align: right;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' style='margin-left: 10px;'>
                            </div>";
                            break;
                        case 'Consistencia - Heces General':
                            echo "<div class='metadiv'>
                            <b style='width: 140px; display: inline-block; text-align: right;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' style='margin-left: 10px;'>
                            </div><br/><br/>";
                            break;
                        case 'Leucocitos - Heces General':
                            echo "<div class='metadiv'>
                            <b style='width: 140px; display: inline-block; text-align: right;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' style='margin-left: 10px;'>
                            X Campo</div>";
                            break;
                        case 'Hematíes - Heces General':
                            echo "<div class='metadiv'>
                            <b style='width: 140px; display: inline-block; text-align: right;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' style='margin-left: 10px;'>
                            X Campo</div>
                            <br/><br/>";
                            break;
                        case 'Observaciones - Heces General':
                        echo "<div class='metadiv1'>
                            <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='80'>  </div><br/><br/>";
                            echo "<br/><br/><div align='center'><b>FIN DE LOS RESULTADOS DE EL EXAMEN GENERAL DE HECES</b></div><br />";
                        break;
                        //Casos para coagulacion
                        case 'Tiempo de Protombina - Factores de Coagulacion':
                            echo "<div class='coagulaciondiv'>
                            <b style='width: 325px; display: inline-block; text-align: left;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' placeholder='VALOR'>
                            <input type='text' name='isi[" . $resultados['id'] . "]' id='isi[]' value='" . $resultados['isi'] . "' size='10' placeholder='ISI'>
                            <input type='text' name='inr[" . $resultados['id'] . "]' id='inr[]' value='" . $resultados['inr'] . "' size='10' placeholder='INR'>
                            </div>";
                            break;
                        case 'Tiempo de Tromboplastina Parcial Activa - Factores de Coagulacion':
                            echo "<div class='coagulaciondiv'>
                            <b style='width: 325px; display: inline-block; text-align: left;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' placeholder='VALOR'>
                            <input type='text' name='isi[" . $resultados['id'] . "]' id='isi[]' value='" . $resultados['isi'] . "' size='10' placeholder='ISI'>
                            <input type='text' name='inr[" . $resultados['id'] . "]' id='inr[]' value='" . $resultados['inr'] . "' size='10' placeholder='INR'>
                            </div>";
                            break;
                        case 'Tiempo de Trombina - Factores de Coagulacion':
                            echo "<div class='coagulaciondiv'>
                            <b style='width: 325px; display: inline-block; text-align: left;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' placeholder='VALOR'>
                            <input type='text' name='isi[" . $resultados['id'] . "]' id='isi[]' value='" . $resultados['isi'] . "' size='10' placeholder='ISI'>
                            <input type='text' name='inr[" . $resultados['id'] . "]' id='inr[]' value='" . $resultados['inr'] . "' size='10' placeholder='INR'>
                            </div>";
                            break;
                        case 'Fibrinogeno - Factores de Coagulacion':
                            echo "<div class='coagulaciondiv'>
                            <b style='width: 325px; display: inline-block; text-align: left;'>" . $resultados['examen1'] . "</b>: 
                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10' placeholder='VALOR'>
                            <input type='text' name='isi[" . $resultados['id'] . "]' id='isi[]' value='" . $resultados['isi'] . "' size='10' placeholder='ISI'>
                            <input type='text' name='inr[" . $resultados['id'] . "]' id='inr[]' value='" . $resultados['inr'] . "' size='10' placeholder='INR'>
                            </div><br/><br/><br/>";
                            break;
                        case 'Observaciones - Factores de Coagulacion':
                        echo "<div class='metadiv1'>
                            <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='80'>  </div><br/><br/>";
                        break;
                        case (strtolower($examen) === 'prueba cruzada - 47 - ' ? $examen : null):
                        echo "
                            <div style='width: 100%; display: flex; flex-wrap: wrap; gap: 2%;'>
                                <div style='width: 48%; margin-bottom: 10px;'>
                                    <b>" . $resultados['examen1'] . "</b>: 
                                    <input type='text' name='examen[" . $resultados['id'] . "]' value='" . $resultados['resultado1'] . "' style='width: 50%; margin-left: 86px;'>
                                </div>

                                <div style='width: 48%; margin-bottom: 10px;'>
                                    <b>Componente</b>: 
                                    <input type='text' name='componente[" . $resultados['id'] . "]' value='" . $resultados['componente'] . "' style='width: 50%; margin-left: 8px;'>
                                </div>

                                <div style='width: 48%; margin-bottom: 10px;'>
                                    <b>Tipo</b>: 
                                    <input type='text' name='tipo[" . $resultados['id'] . "]' value='" . $resultados['tipo'] . "' style='width: 50%; margin-left: 176px;'>
                                </div>

                                <div style='width: 48%; margin-bottom: 10px;'>
                                    <b>Donante</b>: 
                                    <input type='text' name='donante[" . $resultados['id'] . "]' value='" . $resultados['donante'] . "' style='width: 50%; margin-left: 42px;'>
                                </div>

                                <div style='width: 48%; margin-bottom: 10px;'>
                                    <b>Fecha de vencimiento</b>: 
                                    <input type='text' name='fecha_prueba_cruzada[" . $resultados['id'] . "]' value='" . $resultados['fecha_prueba_cruzada'] . "' style='width: 50%; margin-left: 42px;' onclick='scwShow(this,event);'>
                                </div>
                            </div>";


                            break;
                        case 'Observaciones - Leucograma':
                        echo "<div class='metadiv1'>
                            <b>" . $resultados['examen1'] . "</b>: <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='80'>  </div><br/><br/>";
                        break;
                            break;
                        default: 
                            // Aplica los <br/><br/> solo si es un caso par dentro de "default".
                             if ($examen === "Observaciones - {$resultados['grupoid']} - ") {
                                    // En vez de imprimir, lo guardamos en variable
                                    $observacionesHTML .= "<div class='metadiv1'>
                                        <b>{$resultados['examen1']}</b>: 
                                        <input type='text' name='examen[{$resultados['id']}]' id='examen[]' value='{$resultados['resultado1']}' size='80'>
                                        $medida</input>
                                    </div><br/><br/>";
                                    continue 2; // Salta para no imprimir doble
                                }
                                else {
                                    if ($IndexDefault % 2 == 0) {
                                    if($resultados['grupoid'] === '47'){
                                    echo "<div class='metadiv'>
                                    <b>" . $resultados['examen1'] . "</b>: 
                                    <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size=60'>
                                    $medida
                                    </div>
                                    <br/><br/>";
                                    }else {
                                    echo "<div class='metadiv'>
                                            <b>" . $resultados['examen1'] . "</b>: 
                                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'>
                                            $medida</input>
                                            </div>
                                            <br/><br/>";
                                    }
                                } else {
                                    if($resultados['grupoid'] === '47'){
                                        echo "<div class='metadiv'>
                                        <b>" . $resultados['examen1'] . "</b>: 
                                        <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='30'>
                                        $medida</div>";
                                        }else {
                                            echo "<div class='metadiv'>
                                            <b>" . $resultados['examen1'] . "</b>: 
                                            <input type='text' name='examen[" . $resultados['id'] . "]' id='examen[]' value='" . $resultados['resultado1'] . "' size='10'>
                                            $medida</div>";
                                        }
                                }
                            }
                            $IndexDefault++; // Incrementa el contador solo para "default".
                            break;
                            
                           
                    }
                    $index++;
                }
                 echo $observacionesHTML;
                if ($DivCultivoOpen){
                    echo "</div>"; // Cierra contenido-cultivo
                }
                echo "<br/><br/>";
                echo "<input type='hidden' name='pid' id='pid' value='" . $pid . "'>";
                echo "<input type='hidden' name='ordenid' id='ordenid' value='" . $ordenid . "'>";
                echo "<input type='submit' name='addexamenes' id='addexamenes' class='btn-primary' value='Modificar Resultados'>";
                echo "</form>";
                echo "</div>";
                echo "<br />";
            }
        }
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
    ?>
</div>