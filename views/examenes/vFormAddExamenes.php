<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<div style="background-color: white; width: 1110px; height: 2350px;">
<link rel="stylesheet" href="../assets/css/examenes/vFormAddExamenes.css">
<link rel="stylesheet" href="assets/css/examenes/examennew.css">


<?php
    if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {

        // Procesamos los resultados
        ?>
        <form action="views/examenes/examenesOrden.php" method="POST">
            <div id="seccion1" style="border-radius:10px; background-color: #e5e5e5; display: flex; gap: 20px; padding: 10px;">
                <div id="grupo1" style="width: 200px; padding: 10px;">
                    <?php
                    $grupo1_impreso = false; // Variable de control
                    foreach ($grupo1 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo1_impreso) {
                            echo '<div  style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;">
                                    <input type="radio" name="contenidocombo" value="PERFIL METABOLICO 1">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div> 
                                        <br />';
                            $grupo1_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo '-' . $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo2" style="width: 200px; padding: 10px;">
                    <?php
                    $grupo2_impreso = false; // Variable de control
                    foreach ($grupo2 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo2_impreso) {
                            echo '<div  style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;">
                            <input type="radio" name="contenidocombo" value="PERFIL METABOLICO 2">
                                <span>
                                ' . $datos['nombregrupo'] . '</span></div>
                                        <br />';
                            $grupo2_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo '-' . $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo3" style="width: 200px; padding: 10px;">
                    <?php
                    $grupo3_impreso = false; // Variable de control
                    foreach ($grupo3 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo3_impreso) {
                            echo '<div  style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;">
                                    <input type="radio" name="contenidocombo" value="PERFIL METABOLICO 3">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />';
                            $grupo3_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo '-' . $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo4" style="width: 200px; padding: 10px;">
                    <?php
                    $grupo4_impreso = false; // Variable de control
                    foreach ($grupo4 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo4_impreso) {
                            echo '<div  style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;">
                            <input type="radio" name="contenidocombo" value="BACTEROLOGIA">
                                <span>
                                ' . $datos['nombregrupo'] . '</span></div>
                                        <br />';
                            $grupo4_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo '-' . $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div style="padding-left: 80px; padding: 10px;">
                    <input type="radio" name="contenidocombo" value="" checked> NINGUNO
                </div>
            </div>

            <div id="seccion2" style="display: flex; justify-content: flex-start; flex-wrap: wrap;">
                <div id="grupo5" style="width: 250px; padding: 10px;">
                    <?php
                    $grupo5_impreso = false; // Variable de control
                    $contadorgrupo5 = 0; // Contador para los números en letras

                    foreach ($grupo5 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo5_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo5_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo5])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo5];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo5 + 1); // Por si se sale del rango de los números en letras
                        }
                        if ($datos['examen'] === 'Hemograma + Plaquetas'){
                            echo '<input type="checkbox" name="hematologia_' . $nombreContador . '" value="Hemograma  - ' . $datos['nombregrupo'] . ' ">' . $datos['examen'] . '<br />';
                        } else{
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="hematologia_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . ' ">' . $datos['examen'] . '<br />';
                        }
                        // Incrementa el contador
                        $contadorgrupo5++;
                    }
                    ?>
                </div>

                <div id="grupo6"  style="width: 250px; padding: 10px;">
                    <?php
                    $grupo6_impreso = false; // Variable de control
                    $contadorgrupo6 = 0; // Contador para los números en letras

                    // Examenes para agregar, por ejemplo "INR"
                    $examenINR = [
                        'nombregrupo' => 'Hematología',
                        'examen' => 'INR'
                    ];

                    // Paso 1: Encuentra el índice del examen "Tiempo" y "Valor de Protrombina" (el examen 9)
                    $indiceTiempoProtrombina = null;
                    foreach ($grupo6 as $index => $examen) {
                        if ($examen['examen'] == 'Tiempo y Valor de Protrombina') {
                            $indiceTiempoProtrombina = $index;
                            break;
                        }
                    }

                    // Paso 2: Inserta el examen INR después del examen encontrado
                    if ($indiceTiempoProtrombina !== null) {
                        // Insertar INR después del examen 9
                        array_splice($grupo6, $indiceTiempoProtrombina + 1, 0, [$examenINR]);
                    }

                    // Paso 3: Eliminar el examen INR de la última posición (si está repetido)
                    $ultimoIndice = count($grupo6) - 1; // Última posición
                    if ($grupo6[$ultimoIndice]['examen'] == 'INR') {
                        array_splice($grupo6, $ultimoIndice, 1); // Elimina el último elemento
                    }

                    foreach ($grupo6 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo6_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo6_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo6])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo6];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo6 + 1); // Por si se sale del rango de los números en letras
                        }
                        if ($datos['examen'] === 'INR') {
                            //echo '<input type="checkbox" name="hematosis_diez" id="hematosis_diez" style="visibility: hidden;" value="INR">';
                        } else {
                            // Imprime los exámenes
                            echo '<input type="checkbox" name="hematosis_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';
                        }
                        // Incrementa el contador
                        $contadorgrupo6++;
                    }
                    ?>
                </div>
                <div id="grupo7" style="width: 250px; padding: 10px;">
                <?php
                    $grupo7_impreso = false; // Variable de control
                    $contadorgrupo7 = 0; // Contador para los números en letras

                    foreach ($grupo7 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo7_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo7_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo7])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo7];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo7 + 1); // Por si se sale del rango de los números en letras
                        }

                        // Imprime los exámenes
                        echo '<input type="checkbox" name="inmuno_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo7++;
                    }
                    ?>
                </div>
                <div id="grupo8" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo8_impreso = false; // Variable de control
                    $contadorgrupo8 = 0; // Contador para los números en letras

                    foreach ($grupo8 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo8_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo8_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo8])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo8];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo8 + 1); // Por si se sale del rango de los números en letras
                        }

                        // Imprime los exámenes
                        echo '<input type="checkbox" name="sanguinea_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';
                        // Incrementa el contador
                        $contadorgrupo8++;
                    }
                    ?>
                </div>
                <div id="grupo9" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo9_impreso = false; // Variable de control
                    $contadorgrupo9 = 0; // Contador para los números en letras

                    foreach ($grupo9 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo9_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo9_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo9])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo9];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo9 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="hormonas_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo9++;
                    }
                    ?>
                </div>
                <div id="grupo10" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo10_impreso = false; // Variable de control
                    $contadorgrupo10 = 0; // Contador para los números en letras

                    foreach ($grupo10 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo10_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo10_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo10])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo10];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo10 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        if($datos['examen'] === 'Fosfatasa Alcalina'){
                            echo '<input type="checkbox" name="enzimas_' . $nombreContador . '" value="' . $datos['examen'] . ' (FA)">' . $datos['examen'] . '<br />';
                        }else{
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="enzimas_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';
                        }
                        // Incrementa el contador
                        $contadorgrupo10++;
                    }
                    ?>
                </div>
                <div id="grupo11" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo11_impreso = false; // Variable de control
                    $contadorgrupo11 = 0; // Contador para los números en letras

                    foreach ($grupo11 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo11_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo11_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo11])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo11];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo11 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="tumorales_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo11++;
                    }
                    ?>
                </div>
                <div id="grupo12" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo12_impreso = false; // Variable de control
                    $contadorgrupo12 = 0; // Contador para los números en letras

                    foreach ($grupo12 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo12_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo12_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo12])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo12];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo12 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="patologia_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo12++;
                    }
                    ?>
                </div>
                <div id="grupo13" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo13_impreso = false; // Variable de control
                    $contadorgrupo13 = 0; // Contador para los números en letras

                    foreach ($grupo13 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo13_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo13_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo13])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo13];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo13 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="virologia_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo13++;
                    }
                    ?>
                </div>
                <div id="grupo14" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo14_impreso = false; // Variable de control
                    $contadorgrupo14 = 0; // Contador para los números en letras

                    foreach ($grupo14 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo14_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo14_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo14])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo14];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo14 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="bacteriologia_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo14++;
                    }
                    ?>
                </div>
                <div id="grupo15" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo15_impreso = false; // Variable de control
                    $contadorgrupo15 = 0; // Contador para los números en letras

                    foreach ($grupo15 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo15_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo15_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo15])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo15];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo15 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="urianalisis_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo15++;
                    }
                    ?>
                </div>
                <div id="grupo16" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo16_impreso = false; // Variable de control
                    $contadorgrupo16 = 0; // Contador para los números en letras

                    foreach ($grupo16 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo16_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo16_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo16])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo16];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo16 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="coprologia_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo16++;
                    }
                    ?>
                </div>
                <div id="grupo17" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo17_impreso = false; // Variable de control
                    $contadorgrupo17 = 0; // Contador para los números en letras

                    foreach ($grupo17 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo17_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo17_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo17])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo17];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo17 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="hongos_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo17++;
                    }
                    ?>
                </div>
                <div id="grupo18" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo18_impreso = false; // Variable de control
                    $contadorgrupo18 = 0; // Contador para los números en letras

                    foreach ($grupo18 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo18_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo18_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo18])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo18];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo18 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="electroforesis_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo18++;
                    }
                    ?>
                </div>
                <div id="grupo19" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo19_impreso = false; // Variable de control
                    $contadorgrupo19 = 0; // Contador para los números en letras

                    foreach ($grupo19 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo19_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo19_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo19])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo19];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo19 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="drogas_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo19++;
                    }
                    ?>
                </div>
                <div id="grupo20" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo20_impreso = false; // Variable de control
                    $contadorgrupo20 = 0; // Contador para los números en letras

                    foreach ($grupo20 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo20_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo20_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo20])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo20];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo20 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="terapeuticas_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo20++;
                    }
                    ?>
                </div>
                <div id="grupo21" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo21_impreso = false; // Variable de control
                    $contadorgrupo21 = 0; // Contador para los números en letras

                    foreach ($grupo21 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo21_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo21_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo21])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo21];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo21 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="paternidad_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo21++;
                    }
                    ?>
                </div>
            <div id="grupo22" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo22_impreso = false; // Variable de control
                    $contadorgrupo22 = 0; // Contador para los números en letras

                    foreach ($grupo22 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo22_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo22_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo22])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo22];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo22 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="metales_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo22++;
                    }
                    ?>
                </div>
            <div id="grupo23" style="width: 250px; padding: 10px; float:right;">
                    <?php
                    $grupo23_impreso = false; // Variable de control
                    $contadorgrupo23 = 0; // Contador para los números en letras

                    foreach ($grupo23 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo23_impreso) {
                            echo '<div align="center" style="color:#ffffff;background-color:#6b950d;font-weight:bold;padding:5px;border-radius:10px;">
                                        ' . $datos['nombregrupo'] . '</div>';
                            $grupo23_impreso = true; // Marca como impreso
                        }

                        // Verifica si el contador está dentro del rango del arreglo
                        if (isset($numerosEnLetras[$contadorgrupo23])) {
                            $nombreContador = $numerosEnLetras[$contadorgrupo23];
                        } else {
                            // Si el contador es mayor que 25, asigna un valor por defecto (puedes ajustar esto según sea necesario)
                            $nombreContador = 'numero_' . ($contadorgrupo23 + 1); // Por si se sale del rango de los números en letras
                        }
                        
                        // Imprime los exámenes
                        echo '<input type="checkbox" name="varios_' . $nombreContador . '" value="' . $datos['examen'] . ' - ' . $datos['nombregrupo'] . '">' . $datos['examen'] . '<br />';

                        // Incrementa el contador
                        $contadorgrupo23++;
                    }
                    ?>
                </div>
            </div>
            <div id="seccion3" style="border-radius:10px; background-color: #e5e5e5; display: flex; justify-content: flex-start; flex-wrap: wrap;">
                <div id="grupo24" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo24_impreso = false; // Variable de control
                    foreach ($grupo24 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo24_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="auno" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo24_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo25" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo25_impreso = false; // Variable de control
                    foreach ($grupo25 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo25_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aveintedos" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo25_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo26" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo26_impreso = false; // Variable de control
                    foreach ($grupo26 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo26_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aveintecuatro" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo26_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo27" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo27_impreso = false; // Variable de control
                    foreach ($grupo27 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo27_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="ados" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo27_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo28" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo28_impreso = false; // Variable de control
                    foreach ($grupo28 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo28_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="atres" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo28_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo29" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo29_impreso = false; // Variable de control
                    foreach ($grupo29 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo29_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="acuatro" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo29_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo30" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo30_impreso = false; // Variable de control
                    foreach ($grupo30 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo30_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="acinco" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo30_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo31" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo31_impreso = false; // Variable de control
                    foreach ($grupo31 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo31_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aseis" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo31_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo32" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo32_impreso = false; // Variable de control
                    foreach ($grupo32 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo32_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="asiete" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo32_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo33" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo33_impreso = false; // Variable de control
                    foreach ($grupo33 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo33_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aocho" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo33_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo34" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo34_impreso = false; // Variable de control
                    foreach ($grupo34 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo34_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="anueve" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo34_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo35" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo35_impreso = false; // Variable de control
                    foreach ($grupo35 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo35_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="adiez" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo35_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo36" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo36_impreso = false; // Variable de control
                    foreach ($grupo36 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo36_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aonce" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo36_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo37" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo37_impreso = false; // Variable de control
                    foreach ($grupo37 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo37_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="adoce" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo37_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo38" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo38_impreso = false; // Variable de control
                    foreach ($grupo38 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo38_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="atrece" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo38_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo39" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo39_impreso = false; // Variable de control
                    foreach ($grupo39 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo39_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="acatorce" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo39_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo40" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo40_impreso = false; // Variable de control
                    foreach ($grupo40 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo40_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aquince" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo40_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo41" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo41_impreso = false; // Variable de control
                    foreach ($grupo41 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo41_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="adiezseis" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo41_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo42" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo42_impreso = false; // Variable de control
                    foreach ($grupo42 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo42_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="adiezsiete" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo42_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo43" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo43_impreso = false; // Variable de control
                    foreach ($grupo43 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo43_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="adiezocho" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo43_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo44" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo44_impreso = false; // Variable de control
                    foreach ($grupo44 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo44_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="adieznueve" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo44_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo45" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo45_impreso = false; // Variable de control
                    foreach ($grupo45 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo45_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aveinte" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo45_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
                <div id="grupo46" style="width: 250px; padding: 10px;">
                    <?php 
                    $grupo46_impreso = false; // Variable de control
                    foreach ($grupo46 as $datos) {
                        // Imprime el nombre del grupo solo una vez
                        if (!$grupo46_impreso) {
                            echo '<div style="color:#ffffff;background-color:#0676b8;font-weight:bold;padding:5px;border-radius:10px;"><input type="checkbox" name="aveinte" value="'  . $datos['nombregrupo'] . '">
                                        <span>
                                        ' . $datos['nombregrupo'] . '</span></div>
                                        <br />
                                        <br />';
                            $grupo46_impreso = true; // Marca como impreso
                        }
                        // Imprime los exámenes
                        echo $datos['examen'] . '<br />';
                    }
                    ?>
                </div>
            </div>

            <div style="background-color: #FFFFFF;">
                <div align="center">
                    <b>OTRO EXAMEN:</b> <input type="text" name="otro" id="otro" size="50"><br /><br />
                </div>
                <div align="center">
                <b>DOCTOR: </b><input type="text" name="doctor" id="doctor" list="doctores" value="<?php echo $Nombredoctor_actual; ?>" size="30">                
                <datalist id="doctores">
                    <?php
                    for ($i = 0; $i < count($doctores_noms); $i++) {
                        echo "<option value='" . htmlspecialchars($doctores_noms[$i], ENT_QUOTES, 'UTF-8') . "'>";
                    }
                    ?> 
                </datalist>
                </div>
                <br/><br/>
                <div align="center">
                    <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                    <input type="hidden" name="ordenid" id="ordenid" value="<?php echo $ordenid ?>">
                    <input type="submit" name="enviar" id="enviar" value="ENVIAR ORDEN DE LABORATORIO" class="btn-secondary">
                </div>
                <br />
            </div>
        </form>
    <?php
    } else {
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
    ?>
</div>