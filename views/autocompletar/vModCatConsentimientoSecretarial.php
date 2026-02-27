<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div style="background-color: white; width: 400px; height: 250px;">

    <?php

        $resultado = $obj->ObtenerconsentimientoID($conx, $id);

        $resdatos = $obj->ObtenerCantConsentimientoID($conx, $id);



        if ($resdatos < 1){

            echo "No existe este Consentimiento<br /><br />";

        }else{ // del if($resdatos

            while($data2 = $resultado->fetch_array()){

                $nombre = $data2['nombre'];

                $especialidad = $data2['especialidad'];

            }// del while

        

            echo <<<ESTAINFO

                <div align="center" style="color:#000000;font-size:15px;"><b>Editar Especialidad de Consentimiento</b></div>

                <div align="center" style="color:#990000;font-size:15px;"><b>Nombre:</b> $nombre</div>

                <br />

            ESTAINFO;

                

            //---------------- Mostrar Formulario ---------------------------------------

            echo "<div class='recuadrogris_hallazgos' align='center'>";

                echo "<form name='modcat_consentimiento' id='modcat_consentimiento' action='index.php?acc=update_cat_consentimiento' method='POST'>";

                    echo "<b>Especialidad:</b>";

                    echo "<select name='categoria' id='categoria'>";

                        $resultado2 = $obj->ObtenerEspecialidadesMedico($conx, $medico_asoc);

                        while ($datos2 = $resultado2->fetch_array()){

                            $id_especialidad = $datos2['id_especialidad'];



                            $resultado3 = $obj->ObtenerEspecialidadesID($conx, $id_especialidad);

                            while ($datos3 = $resultado3->fetch_array()) {

                                $id_categoria = $datos3['id'];

                                $nom_categoria = $datos3['nom_especialidad'];

                                if($id_categoria == $especialidad){

                                    echo "<option value='".$id_categoria."' selected>".$nom_categoria."</option>";

                                }else{

                                    echo "<option value='".$id_categoria."'>".$nom_categoria."</option>";

                                }

                            }

                        }

                    echo "</select>";

                    echo "<br />";

                    echo "<br />";



                    echo "<input type='hidden' name='id' id='id' value='$id'>";

                    echo "<div align='center'><input type='submit' name='domodnum' id='domodnum' value='Modificar' class='new_btn_principal'></div>";

                    

                echo "</form>";

                echo "<br />";

            echo "</div>";

        }

    ?>

</div>