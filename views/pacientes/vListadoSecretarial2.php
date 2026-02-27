<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>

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

    <div class="right_content">

        <div class="tituloverde" align="center">Vista General de Pacientes por No. de Expediente</div><br />

        <div align='center' style='color:#990000;'>Mostrando <?php echo $resultado10; ?> Pacientes en el Sistema</div><br />

        <div style="width:95%; padding-right: 20px;">

            <table class="display" style="width:100%; text-align: left;">

                <thead>

                    <tr>

                        <th>Exp.#</th>

                        <th>Paciente</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                        while ($listado = $resultado11->fetch_array()) {

                            $pid = $listado['pid'];

                            $nombre1 = $listado['nombre1'];

                            $nombre2 = $listado['nombre2'];

                            $apellido1 = $listado['apellido1'];

                            $apellido2 = $listado['apellido2'];

        

                            echo "<tr>";

                                echo "<td>".$pid."</td>";

                                echo "<td>";

                                        echo "<a href='./index.php?acc=exp&pid=$pid' style='text-decoration: none;'>$apellido1 $apellido2 $nombre1 $nombre2</a>";

                                echo "</td>";

                            echo "</tr>";

                        }

                    ?>

                </tbody>

            </table>

        </div>

        <br /><br />

    </div>

    <script type='text/javascript' src='./assets/pacientes/filtrardirectorio.js'></script>

</body>

</html>