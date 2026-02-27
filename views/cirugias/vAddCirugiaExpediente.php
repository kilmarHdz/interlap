<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div class="right_content">

    <style type="text/css">

        .suggestionsBox {

            position: relative;

            left: 0px;

            margin: 10px 0px 0px 0px;

            width: 250px;

            background-color: #212427;

            -moz-border-radius: 7px;

            -webkit-border-radius: 7px;

            border: 2px solid #000;	

            color: #fff;

        }



            

        .suggestionList {

            margin: 0px;

            padding: 0px;

        }

            

        .suggestionList li {

                

            margin: 0px 0px 3px 0px;

            padding: 3px;

            cursor: pointer;

        }

            

        .suggestionList li:hover {

            background-color: #659CD8;

        }



        .mensajeerrorr{width:325px;clear:both;background:url(../images/error.png) no-repeat left #fce9e9;

        border:1px #eac7c7 solid;padding:20px 20px 15px 60px;}



        .tamaño_select{

            width: 350px;

        }

    </style>



    <link rel="stylesheet" type="text/css" href="timePicker.css">



    <script type="text/javascript" src="putpaciente.js"></script>

    <script type="text/javascript" src="../js/scw.js"></script>

    <script type="text/javascript" src="jquery.timePicker.js"></script>

    <script type="text/javascript" src="adddd.js"></script>



    <script type="text/javascript">

        function lookup(inputString) {

            if(inputString.length == 0) {

                

                $('#suggestions').hide();

            } else {

                $.post("rpcpaciente.php", {queryString: ""+inputString+""}, function(data){

                    if(data.length >0) {

                        $('#suggestions').show();

                        $('#autoSuggestionsList').html(data);

                    }

                });

            }

        } 

        

        function fill(thisValue) {

            $('#inputString').val(thisValue);

            setTimeout("$('#suggestions').hide();", 200);

        }

    </script>





    <script type="text/javascript">

        function docirujano() {

            var estevalor = document.getElementById("tipodecirugia").value;



            if(estevalor == ""){

                document.getElementById("cirujanodiv").innerHTML = "<select name='cirujanoprincipal' id='cirujanoprincipal'><option value=''></option></select>";

                document.getElementById("primerdiv").innerHTML = "<select name='primerayudante' id='primerayudante'><option value=''></option></select>";

            }else{

                getcirujanos(estevalor);

                getprimeros(estevalor);

            }

        }



        function usercirujano() {

            var estevalor = document.getElementById("cirujanoprincipal").value;

            if(estevalor == ""){

                document.getElementById("cotizaciondiv").innerHTML = "<select name='cotizacion' id='cotizacion'><option value=''></option></select>";

            }else{

                getcotizaciones(estevalor);

            }

        }

    </script>  

         

        <div align="center" class="tituloverde">Agregar Nueva Cirugía</div><br />

        <table width="355">

            <tr>

                <td>

                    Fecha de la Cirugía: <input id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);' readonly/> 

                </td>

                <td>

                    <div align="left"> <span align="left" id="horas">Hora desde: <input type="text" name="desde" id="desde" size="5" value="14:00" readonly="readonly"> Hora hasta: <input type="text" name="hasta" id="hasta" size="5" value="16:00" readonly="readonly"></span> 

                </td>

                </tr>

                <tr><td><br /></td><td></td></tr>

                <tr>

                    <td width="255" valign="top">

                        Seleccione al paciente:<br />

                        <form>

                            <div><input type="text" size="30" value="" id="inputString" onkeyup="lookup(this.value);" onblur="fill();" /></div>

                

                            <div class="suggestionsBox" id="suggestions" style="display: none;">

                                <img src="upArrow.png" style="position: relative; top: -12px; left: 5px;" alt="upArrow" />

                                <div class="suggestionList" id="autoSuggestionsList">

                                    &nbsp;

                                </div>

                            </div>

                        </form>

                        <br />

                        <div class="textoazul">Paciente seleccionado</div>

                        <div><b>Id:</b> <span id="nompac"></span></div>

                        <div id="infopaciente"></div>

                    </td>

                    <td valign="top">

                        <table>

                            <tr>

                                <td>Tipo de Cirugía: </td>

                                <td>

                                    <select name="tipodecirugia" id="tipodecirugia" class="tamaño_select" style='width: 320px;' onchange="docirujano();">

                                        <option value=""></option>

                                        <?php

                                            $getmedicos = "select nombre from listadocirugias order by nombre asc";

                                            $getmedicos2 = mysqli_query($conx,$getmedicos);



                                            while($data = mysqli_fetch_array($getmedicos2)){

                                                $loginmedico = $data['nombre'];

                                                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";

                                            } // del while

                                        ?>

                                    </select> 

                                </td>

                            </tr>

                            <tr>

                                <td>Cirujano principal:</td>

                                <td>

                                    <?php

                                        echo "<div name='cirujanodiv' id='cirujanodiv'>";

                                            echo "<select name='cirujanoprincipal' id='cirujanoprincipal'>";

                                                echo "<option value=''></option>";

                                            echo "</select>";

                                        echo "</div>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Primer ayudante: </td>

                                <td>

                                    <?php

                                    echo "<div name='primerdiv' id='primerdiv'>";

                                        echo "<select name='primerayudante' id='primerayudante'>";

                                            echo "<option value=''></option>";

                                        echo "</select>";

                                    echo "</div>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Segundo ayudante: </td>

                                <td>

                                    <?php

                                        $getmedicos = "select nombre,login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat != 'Anestesista' and cat !='Enfermera' order by login asc";

                                        $getmedicos2 = mysqli_query($conx,$getmedicos);



                                        echo "<select name='segundoayudante' id='segundoayudante' style='width: 320px;'>";

                                            echo "<option value=''></option>";

                                                while($data = mysqli_fetch_array($getmedicos2)){

                                                    $loginmedico = $data['login'];

                                                    $nombreayudante = $data['nombre'];

                                                    echo "<option value='".$loginmedico."'>".$nombreayudante."</option>";

                                                } // del while

                                        echo "</select>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Anestesiólogo: </td>

                                <td>

                                    <?php

                                        $getmedicos = "select nombre,login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat='Anestesista' order by login asc";

                                        $getmedicos2 = mysqli_query($conx,$getmedicos);



                                        echo "<select name='anestesiologo' id='anestesiologo' style='width: 320px;'>";

                                            echo "<option value=''></option>";

                                            while($data = mysqli_fetch_array($getmedicos2)){

                                                $loginmedico = $data['login'];

                                                $nombreanestesiologo = $data['nombre'];

                                                echo "<option value='".$loginmedico."'>".$nombreanestesiologo."</option>";

                                        } // del while

                                        echo "</select>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Enfermero(a): </td>

                                <td>

                                    <?php

                                        $getmedicos = "select nombre,login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat='Enfermera' order by login asc";

                                        $getmedicos2 = mysqli_query($conx,$getmedicos);



                                        echo "<select name='enfermera' id='enfermera' style='width: 320px;'>";

                                            echo "<option value=''></option>";

                                            while($data = mysqli_fetch_array($getmedicos2)){

                                                $loginmedico = $data['login'];

                                                $nombreenfermera = $data['nombre'];

                                                echo "<option value='".$loginmedico."'>".$nombreenfermera."</option>";

                                            } // del while

                                        echo "</select>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Hospital: </td>

                                <td>

                                    INTERLAP <input type="hidden" name="hospital" id="hospital" value="INTERLAP">

                                </td>

                            </tr>

                            <tr>

                                <td>Asesor: </td>

                                <td>

                                    <?php

                                        $getmedicos = "select nombre,login from usuarios where admin='s' and login != 'admin' order by nombre asc";

                                        $getmedicos2 = mysqli_query($conx,$getmedicos);



                                        echo "<select name='asesor' id='asesor'>";

                                            echo "<option value=''></option>";

                                            while($data = mysqli_fetch_array($getmedicos2)){

                                                $loginmedico = $data['login'];

                                                $nombreasesor = $data['nombre'];

                                                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";

                                            } // del while

                                        echo "</select>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Quirófano: </td>

                                <td>

                                    <?php

                                        echo "<select name='quirofano' id='quirofano'>";

                                            echo "<option value=''></option>";

                                            echo "<option value='1'>1</option>";

                                            echo "<option value='2'>2</option>";

                                            echo "<option value='Procedimientos'>Procedimientos</option>";

                                        echo "</select>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Cotización del Cirujano: </td>

                                <td>

                                    <?php

                                        echo "<div id='cotizaciondiv'>";

                                            echo "<select name='cotizacion' id='cotizacion'>";

                                                echo "<option value=''></option>";

                                            echo "</select>";

                                        echo "</div>";

                                    ?>

                                </td>

                            </tr>

                            <tr>

                                <td>Pagador:</td>

                                <td>

                                    <select name="pagador" id="pagador" style='width: 100px;'>

                                        <option value=""></option>

                                        <option value="Paciente">Paciente</option>

                                        <option value="Medico">Médico</option>

                                        <option value="Seguro Medico">Seguro Médico</option>

                                    </select>

                                </td>

                            </tr>

                            <tr>

                                <td>Tipo de Paquete:</td>

                                <td>

                                    <select name="tipo_paquete" id="tipo_paquete" style='width: 100px;'>

                                        <option value=""></option>

                                        <option value="Estandar">Estándar</option>

                                        <option value="Economico">Económico</option>

                                    </select>

                                </td>

                            </tr>

                            <tr>

                                <td>Presupuesto:</td>

                                <td>

                                    $<input type="text" name="presupuesto" id="presupuesto" style="width: 100px;">

                                </td>

                            </tr>

                            <?php

                                echo "<input type='hidden' name='presupuesto' id='presupuesto' style='width: 100px;'>";

                            ?>

                        </table>

                    </td>

                </tr>

            </table>

            <input type="hidden" name="user_login" id="user_login" value="<?php echo $ahoritaconectado ?>">

            <input type="button" name="addcirugia" id="addcirugia" value="Agregar Cirugia" onclick="addestacirugia();" class="new_btn_principal">

            <div id="cirugiadiv"></div>

            <br /><br />



        <script>

            $("#desde, #hasta").timePicker({step: 30});

            var oldTime = $.timePicker("#desde").getTime();

            $("#desde").change(function() {

            if ($("#hasta").val()) { 

                var duration = ($.timePicker("#hasta").getTime() - oldTime);

                var time = $.timePicker("#desde").getTime();

                $.timePicker("#hasta").setTime(new Date(new Date(time.getTime() + duration)));

                oldTime = time;

            }

            });

            $("#hasta").change(function() {

            if($.timePicker("#desde").getTime() > $.timePicker(this).getTime()) {

                $(this).addClass("error");

            }

            else {

                $(this).removeClass("error");

            }

            });

        </script>

</div>