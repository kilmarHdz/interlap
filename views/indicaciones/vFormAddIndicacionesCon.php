<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/indicaciones/add_indicaciones.js"></script>
<script type="text/javascript" src="./assets/js/indicaciones_auto/indicaciones_auto.js"></script>

<script type="text/javascript" src="./assets/js/indicaciones_auto/search_exams.js"></script>

<div class="right_content">

    <?php

        if(array_key_exists('id',$_GET) && $_GET['id'] != ""){ 

            echo <<<REGEN

                <style type="text/css">

                    .recuadrogris {

                        background-color:#f6f9ca;

                        border: solid 1px #95cc0e;

                        padding:10px 10px 10px 10px;

                        width:670px;

                    }

                    hr{

                        border: 0;

                        height: 2px;

                        color: #229df1;

                        background-color:#229df1;

                    }

                </style>

            REGEN;



            if($numinfo == 0){

                echo "No existe este Procedimiento<br /><br />";

                exit();

            }else{

                while($datoss = $resultado1->fetch_array()){

                    $id = $datoss['id'];

                    $fecha = $datoss['fecha'];

                    $nombre = $datoss['nombre'];

                    $fechayabuena = fechaok($fecha);

                }



                echo <<<TITLE

                    <div align='center' class='tituloverde'>Agregar Indicaciones de <b>$nombre</b></div>

                    <div align='center'><b>Grupo de Indicaciones del $fechayabuena</b></div>

                    <div align='center'>

                        <a href='index.php?acc=vGrupoIndicaciondesConjuntas&id=$id' style='color:#990000;'>Indicaciones Conjuntas de este Grupo</a>

                    </div><br/>

                TITLE;



                echo <<<ESTEDETALLE

                    <form method="POST">

                        <div class="recuadrogris">

                            <div class="textoazul"><b>Medidas Generales</b></div>

                            <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="datoInputMedida"
                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoMedidas(); }">
                            
                            <button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoMedidas()">+</button>

                            <br />

                            <label><b>Lista de medidas generales</b></label>

                            <div class="recuadro-diagnosticos">

                                <ul id="listaDatosMedida"></ul>

                            </div>

                        </div><br />

                        <div class="recuadrogris">

                            <div class="textoazul"><b>Medicamentos</b></div>

                            <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="datoInputMeds"
                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoMeds(); }">

                            
                            <button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoMeds()">+</button>

                            <br />

                            <label><b>Lista de medicamentos</b></label>

                            <div class="recuadro-diagnosticos">

                                <ul id="listaDatosMeds"></ul>

                            </div>

                        </div><br />

                        <div class="recuadrogris">

                            <div class="textoazul"><b>Exámenes de Laboratorio</b></div>

                            <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="datoInputExamen" onkeyup="lookup_list_exmas(this.value);" onblur="fill_list_exmas(this.value);"
                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoExamenes(); }">

                            
                            <!--<button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoExamenes()">+</button>-->

                            <div class="suggestionsBox" id="suggestions_list_exmas" style="display: none;">

                                <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                                <div class="suggestionList" id="autoSuggestionsList_list_exmas" style="width: 250px;">

                                    &nbsp;

                                </div>

                            </div>

                            <br />

                            <label><b>Lista de exámenes</b></label>

                            <div class="recuadro-diagnosticos">

                                <ul id="listaDatosExamen"></ul>

                            </div>

                        </div><br />

                        <div class="recuadrogris">

                            <div class="textoazul"><b>Exámenes de Gabinete</b></div>

                            <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="datoInputGabinete" onkeyup="lookup_list_exmas_gab(this.value);" onblur="fill_list_exmas_gab(this.value);"
                            onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoGabinete(); }">

                            <!--<button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoGabinete()">+</button>-->

                            <!-- Div para mostrar el examen seleccionado y especificar el examen -->
                            <div id="ExamenGabinete" style="display: none;">
                                <br>
                                <br>
                                <b id="ExamenGab"></b>
                                <br> 
                                <input type="text" autocomplete="off" class="textarea-style" size="74" name="" id="ExamenGabineteEspecifico"
                                    placeholder="Especifique"
                                    onkeydown="if(event.key === 'Enter') { event.preventDefault(); agregarDatoGabinete1(); }">
                                <button type="button" class="BtnNavSmall azulNav" onclick="agregarDatoGabinete1()">+</button>
                                <br> 
                            </div>
                            <br />
                            <div class="suggestionsBox" id="suggestions_list_exmas_gab" style="display: none;">

                                <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                                <div class="suggestionList" id="autoSuggestionsList_list_exmas_gab" style="width: 250px;">

                                    &nbsp;

                                </div>

                            </div>

                            <br />

                            <label><b>Lista de exámenes gabinete</b></label>

                            <div class="recuadro-diagnosticos">

                                <ul id="listaDatosGabinete"></ul>

                            </div>

                        </div><br />

                        <input type="hidden" name="id_grupo" id="id_grupo" value="$id">

                        <div align="center">

                            <input type="button" value="Agregar Indicaciones" name="modboton" id="modboton" class="new_btn_principal" onclick="enviarDatosIndicaciones2()">

                        </div>

                    </form>

                    <br />

                ESTEDETALLE;

            }

        }else{
            echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        }

    ?>

</div>