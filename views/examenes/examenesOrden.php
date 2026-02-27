<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<link rel="stylesheet" href="../../assets/css/examenes/examenesOrden.css">
<link rel="stylesheet" href="../../assets/css/examenes/examennew.css">
<script src="../../assets/js/examenes/examenesOrden.js"></script>
<div style="background-color: white; width: 1000px; height: 2280px;">
    <body onload="window.parent.scrollTo(0, 0);">
        <?php
        require_once(__DIR__ . "/../../models/conexion-latin1.php");
        require_once(__DIR__ . "/../../models/examenes/mExamenes.php");
        require_once(__DIR__ . "/../../controllers/functions.php");
        $ExamenesModel = new Examenes();
        if (array_key_exists('pid', $_POST) && $_POST['pid'] != "") {
            $pid = $_POST['pid'];
            $ordenid = isset($_POST['ordenid']) ? $_POST['ordenid'] : 0;
            $fecha = date("Y-m-d");
            $otro = $_POST['otro'];
            $datosPaciente  = $ExamenesModel->ObtenerNombrePaciente($conx, $pid);
            if ($datosPaciente) {
                echo "<div align='center' class='tituloverde'>Agregar Orden de Laboratorio para <b>" . $datosPaciente['nombre1'] . " " . $datosPaciente['nombre2'] . " " . $datosPaciente['apellido1'] . " " . $datosPaciente['apellido2'] . "</b></div><br />";
                echo "<div align='center'><b>Esta orden será generada con fecha " . fechanice($fecha) . " </b></div><br />";
            }
            $numerosEnLetras = [
                "uno", "dos", "tres", "cuatro", "cinco", "seis", "siete", "ocho", "nueve", "diez",
                "once", "doce", "trece", "catorce", "quince", "dieciséis", "diecisiete", "dieciocho",
                "diecinueve", "veinte", "veintiuno", "veintidos", "veintitres", "veinticuatro", "veinticinco",
                "veintiseis", "veintisiete", "veintiocho", "veintinueve", "treinta", "treintaiuno", "treintaidos",
                "treintaitres", "treintaicuatro", "treintaicinco"
                // Puedes seguir agregando según necesites
            ];
            $examenes = array();
            // Inicializamos el array de claves exam_keys
            $exam_keys = [];
            // Generar dinámicamente las claves para los examenes
            $secciones = ['hematologia', 'hematosis', 'inmuno', 'sanguinea', 'hormonas', 'enzimas', 'tumorales',
            'patologia', 'virologia', 'bacteriologia', 'urianalisis', 'coprologia', 'hongos', 'electroforesis',
            'drogas', 'terapeuticas', 'paternidad', 'metales', 'varios',
            ];
            // Sección 1 - Combos
            $exam_keys [] =  'contenidocombo' ;
            foreach ($secciones as $seccion) {
                foreach ($numerosEnLetras as $numero) {
                    $exam_keys[] = $seccion . '_' . $numero;
                }
            } 
            // Luego agregamos las claves estáticas manualmente
            $exam_keys = array_merge($exam_keys, [
                'auno', 'ados', 'atres', 'acuatro', 'acinco', 'aseis', 'asiete',
                'aocho', 'anueve', 'adiez', 'aonce', 'adoce', 'atrece', 'acatorce',
                'aquince', 'adiezseis', 'adiezsiete', 'adiezocho', 'adieznueve', 'aveinte',
                'aveinteuno', 'aveintedos', 'aveintetres', 'aveintecuatro', 'aveintecinco',
                'aveinteseis', 'aveintesiete'
            ]);
            // Comprobamos qué devuelve el array_map antes de filtrar
            $mapped = array_map(fn($key) => $_POST[$key] ?? null, $exam_keys); 
            // Filtrar los valores no vacíos
            $examenes = array_filter($mapped, fn($value) => !empty($value));
            // Reindexar el array para que los índices comiencen desde 0
            $examenes = array_values($examenes); 
            $doctor = $_POST['doctor'];
            $vacio = count($examenes); 
            if ($vacio == 0 && ($otro === null || $otro === '')) { 
                $uno = <<<UNO
                        <script language="JavaScript" type="text/javascript">
                            <!--
                                alert("Orden de Laboratorio no contiene ningun Examen, escoja por lo menos uno");
                                window.location = "/sistema/index.php?acc=vFormAddExamenes&ordenid=$ordenid&pid=$pid";
                            -->
                        </script>
                    UNO;
                echo $uno;
                exit;
            }
            echo "<b>Exámenes a realizar:</b><br /><br />";
            $counter = 1;
            for ($i = 0; $i < $vacio; $i++) {
                // Supongamos que $examenes[$i] tiene el valor "Eosinofilos en Sangre - HEMATOLOGIA"
                $contenido = $examenes[$i];
                // Usamos explode() para separar la cadena en dos partes, utilizando el guion (-) como delimitador
                $partes = explode(' - ', $contenido);
                // Verificamos que la cadena se haya dividido correctamente
                if (count($partes) == 2) {
                    $nombreExamen = $partes[0];  // Parte antes del guion
                    $categoria = $partes[1];     // Parte después del guion
                    // Mostrar el resultado
                    echo $counter . "- " . $nombreExamen; 
                }else{
                    echo $counter . "- " . $examenes[$i];
                } 
                echo "<br />"; 
                $counter++;
            }     
            if($otro !== null && $otro !== ''){
                echo $counter . "- " . $otro;
            }
            echo "<br />";
            echo "<form method='post' action='guardarExamenesOrden.php'>";
            echo "<input type='hidden' name='pid' value='" . $pid . "'><br />";
            echo "<input type='hidden' name='ordenid' value='" . $ordenid . "'><br />";
            for ($i = 0; $i < $vacio; $i++) {
                echo "<input type='hidden' name='examenes[" . $i . "]' value='" . $examenes[$i] . "'>";
                $counter++;
            }
            echo "<input type='hidden' id='otro' name='otro' value='$otro'>";
            echo "<input type='hidden' id='doctor' name='doctor' value='$doctor'>";
            echo "<input type='submit' value='Confirmar' name='confirmar' id='confirmar' class='btn-primary'> <input type='button' class='btn-secondary' value='Comenzar de nuevo' name='cancelar' id='cancelar' onclick=cancelacion('$pid')>";
            echo "</form>";
            echo "<br />";
        }
        ?>
    </body>
</div>