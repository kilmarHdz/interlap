<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/consultar_cirugias/doconsultsurgeries.js"></script>

<div style="background-color: white; width: 1050px; height: 500px;">

    <style type="text/css">

        body{

        font-size:14px;

        font-family:arial;

        }

        .mensajeerror{width:350px;clear:both;background:url(../images/error.png) no-repeat left #fce9e9;

        border:1px #eac7c7 solid;padding:20px 20px 15px 60px;font-size:13px;}



        .botonazul{

        height:34px; font-weight:bold; background:url(../img/button.gif) repeat-x 0 0; border:none;color:#FFFFFF; text-shadow:1px 1px #45add8;vertical-align:middle;border-radius: 10px;

        }



        .textoazul{

        color:#0387d1;

        }



        .establa{

            border: solid 1px #0387d1;

            padding: 1px 1px 1px 1px;

        }

        .tablefixedd {

        table-layout:fixed;

        overflow:hidden;

        }



        .viewinfo {

        overflow: hidden;

        word-wrap: break-word;

        }



        .tituloverde{

        color:#a4bf40; font-size:18px;

        }



        .titulorojo{

        color:#990000;

        }

        .recuadrogris {

            background-color:#f6f9ca;

            border: solid 1px #95cc0e;

            padding:5px 5px 5px 5px;



        }



        a{

        color:#256c89;

        }

    </style>

    <div class="tituloverde" align="center">Cirugías/Procedimientos registrados</div>   

    <form>

        <div align="center">

            <?php

                echo <<<MEDICO

                    <table>

                        <tr>

                            <td><b>Cirujano:</b> </td>

                            <td>

                                <div>

                                    <input type="text" size="30" value="" name="cirujano_consulta" id="cirujano_consulta" onkeyup="lookup_cirujano_consulta(this.value);" onblur="fill_cirujano_consulta(this.value);" style="width: 200px;"/>

                                    <input type="hidden" name="cirujano_consulta_user" id="cirujano_consulta_user">

                                </div>



                                <div class="suggestionsBox" id="suggestions_cirujano_consulta" style="display: none;">

                                    <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                                    <div class="suggestionList" id="autoSuggestionsList_cirujano_consulta" style="width: 250px;">

                                        &nbsp;

                                    </div>

                                </div>

                            </td>

                            <td>

                                <b>Período</b> 

                                Desde: <input id="datedesde" name="datedesde" type="text" size="9" onclick='scwShow(this,event);' readonly/> Hasta: <input id="datehasta" name="datehasta" type="text" size="9" onclick='scwShow(this,event);' readonly/> 

                            </td>

                        </tr>

                    </table>

                    

                MEDICO;

            ?>



            <input type="button" value="BUSCAR" name="botonfiltro" id="botonfiltro" class="new_btn_principal" onclick="docunsultsurgeries();"/> 



        </div>

    </form>

    <br />



    <div id="resultados"></div>

    <br /><br />

</div>