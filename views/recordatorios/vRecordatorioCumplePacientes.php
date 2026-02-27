<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div style="background-color: white; width: 600px; height: auto; font-size:14px; font-family:arial;">

    <div style="color:#a4bf40;font-size:16px;" align="center"><b>Felicitación de Cumpleaños a pacientes INTERLAP</b></div>

    <br />



    <?php

        $lafechadehoy = date("Y-m-d");



        if($rescumplepacientes > 0){

            echo "<div align='center'>";

                echo "<div style='color:#990000;'>".$rescumplepacientes." Pacientes cumplen años hoy</div>";



                while($datoscumplepacientes = $resultado1->fetch_array()){

                    $nombre1cumplepaciente = $datoscumplepacientes['nombre1'];

                    $nombre2cumplepaciente = $datoscumplepacientes['nombre2'];

                    $apellido1cumplepaciente = $datoscumplepacientes['apellido1'];

                    $apellido2cumplepaciente = $datoscumplepacientes['apellido2'];



                    echo "<b>$nombre1cumplepaciente $nombre2cumplepaciente $apellido1cumplepaciente $apellido2cumplepaciente</b>";

                    echo "<br />";

                }

            echo "</div>";



            echo <<<INFO

                <br />

                <table align="center">

                    <tr>

                        <td width="250" align="center" valign="top">

                            <input type='button' value='ENVIAR EMAILS' id='botonemails' onclick='enviaremailcumplepacientes()' class='new_btn_principal'>

                            <div id="divemails"></div>

                        </td>

                        <td width="250" align="center" valign="top">

                            <input type='button' value='ENVIAR SMS' id='botonsms' onclick='enviarsmscumplepacientes()' class='new_btn_principal'>

                            <div id="divsms"></div>

                        </td>

                    </tr>

                </table>

            INFO;

        }

    ?>

</div>