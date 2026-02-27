<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div class="right_content">

<div align="center" class="tituloverde">Encuentre al paciente para modificarlo</div><br />

<?php

    echo <<<ESTAPARTE

        <table>

            <tr>

                <td valign="top" width="350">

                    <form>

                        <div>

                            <span>Nombre del paciente:</span> 

                            <input list='pacientes' id='nombre_pac' name='nombre_pac' size='30'>

                        </div>

                

                        <div class="suggestionsBox" id="suggestions" style="display: none;">

                            <img src="upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow"/>

                            <div class="suggestionList" id="autoSuggestionsList">

                                &nbsp;

                            </div>

                        </div>

                    </form><br /><br />

                </td>

                <td valign="top">

                    <form name="search_for_exp" id="search_for_exp">

                        No. de Expediente: <input type="text" name="numexp" id="numexp" size="10" /> <input type="button" value="Buscar" name="numexpboton" id="numexpboton" class="new_btn_principal" onclick="dobuscarmodporexp(this.form);"/>

                    </form><br />

                    <div id="numexpdiv"></div>

                </td>

            </tr>

        </table>

    ESTAPARTE;

?>

</div>