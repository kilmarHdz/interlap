<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div style="background-color: white; width: 600px; height: 250px; font-size:14px; font-family:arial;">

    <div style="color:#a4bf40;font-size:16px;" align="center"><b>Felicitación de Cumpleaños al Staff Médico</b></div>

    <br />



    <?php

        $lafechadehoy = date("Y-m-d");



        if($rescumplemedicos > 0){

            echo "<div align='center'>";

                echo "<div style='color:#990000;'>".$rescumplemedicos." Médicos y/o Usuarios cumplen años hoy</div>";



                while($datoscumplemedicos = $resultado1->fetch_array()){

                    $logincumplemedico = $datoscumplemedicos['login'];



                    echo "<b>".$logincumplemedico."</b>";

                    echo " - ";

                }

            echo "</div>";



            echo <<<INFO

                <br />

                <table align="center">

                    <tr>

                        <td width="250" align="center" valign="top">

                            <input type='button' value='ENVIAR EMAILS' id='botonemails' onclick='enviaremailcumplestaff()' class='new_btn_principal'>

                            <div id="divemails"></div>

                        </td>

                        <td width="250" align="center" valign="top">

                            <input type='button' value='ENVIAR SMS' id='botonsms' onclick='enviarsmscumplestaff()' class='new_btn_principal'>

                            <div id="divsms"></div>

                        </td>

                    </tr>

                </table>

            INFO;

        }

    ?>

</div>