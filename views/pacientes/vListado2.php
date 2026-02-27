<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Document</title>

    <style type="text/css">

        .establa{

            border: solid 1px #0387d1;

            padding: 1px 1px 1px 1px;

        }



        .enlace a{

        text-decoration:none;

        }



        .enlace a:hover{

        color:#990000;

        }



        .tablefixedd {

        table-layout:fixed;

        overflow:hidden;

        }



        .viewinfo {

        overflow: hidden;

        word-wrap: break-word;

        }

        

        .highlighted { background: yellow; }

        span + span .highlighted { background: yellow; }

        form.filter + table td { margin: 2px; border: solid 1px #0387d1; }



    </style>

</head>

<body>

    <div class="tituloverde" align="center">Vista General de Pacientes por No. de Expediente</div><br />

    <div align='center' style='color:#990000;'>Mostrando <?php echo $resultado2; ?> Pacientes en el Sistema</div><br />



    <div align='center' style='color:#990000;'><a href='index.php?acc=list_pacientes' style='color:#000099;'>Ver por No. de Expediente</a></div><br />



    Buscar Pacientes:

    <table cellpadding='0' cellspacing='0' width='680' class='filterable'>

        <tr>

            <td>

                <table cellpadding='0' cellspacing='0' width='680' class='tablefixedd viewinfo'>

                    <tr class='textoazul'>

                        <td width='40' align='center'>Exp.#</td>

                        <td width='640' align='center'>Paciente</td>

                    </tr>

                    <?php

                        while ($listado = $resultado->fetch_array()) {

                            $pid = $listado['pid'];

                            $nombre1 = $listado['nombre1'];

                            $nombre2 = $listado['nombre2'];

                            $apellido1 = $listado['apellido1'];

                            $apellido2 = $listado['apellido2'];      

                            echo "<tr>";

                                echo "<td align='center' class='establa'>";

                                    echo $pid;

                                echo "</td>";

                                echo "<td class='establa enlace'>";

                                    echo "<a href=''>$apellido1 $apellido2 $nombre1 $nombre2</a>";

                                echo "</td>";

                            echo "</tr>";

                        }

                    ?>

                </table>

            </td>

        </tr>

    </table>

    <br /><br />



    <script type='text/javascript' src='./assets/pacientes/filtrardirectorio.js'></script>

</body>

</html>