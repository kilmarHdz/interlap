<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div style="background-color: white; width: 650px; height: 350px;">

    <?php

        if(array_key_exists('ordenid',$_GET) && $_GET['ordenid'] != ""){

            echo <<<EXAM

                    <script src="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/js/multi-select-tag.js"></script>

                    <style>

                        .texto{

                            font-family: Arial, Helvetica, sans-serif;

                            color: #a4bc44;

                            font-size: 18px;

                        }

                        .botonazul{

                            background-color: #4caddc;

                            border: none;

                            border-radius: 8px;

                            color: white;

                            padding: 8px 15px;

                            text-align: center;

                            text-decoration: none;

                            display: inline-block;

                            font-size: 14px;

                            font: bold;

                        }

                    </style>



                    <div align="center">

                        <form enctype="multipart/form-data" name='select_exams_orden' id='select_exams_orden' action='index.php?acc=insert_select_exams' method='POST'>

                            <label class="texto">Seleccione los exámenes para agregar sus resultados:</label><br /><br /><br />

                            <select name="examenes[]" id="examenes[]" multiple>

                EXAM;

                                while ($datos3 = $resultado1->fetch_array()) {

                                    echo "<option value='".$datos3['examen']."'>".$datos3['examen']."</option>";

                                }



                echo <<<EXAM

                            </select>

                            <br /><br /><br />

                            <input type="submit" name="agregar" id="agregar" value="Agregar" class="new_btn_principal">

                            <input type="hidden" name="pid" id="pid" value="$pid">

                            <input type="hidden" name="ordenid" id="ordenid" value="$ordenid">

                        </form>

                    </div>

                    <script>

                        new MultiSelectTag('examenes[]')

                    </script>

            EXAM;

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>