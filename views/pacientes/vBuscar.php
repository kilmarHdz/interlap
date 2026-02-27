<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<div class="right_content">

<div align="center" class="tituloverde">Buscar Paciente por No. de Expediente</div><br />

<form name="porexpediente">

    No. de Expediente: <input type="text" name="numexp" id="numexp" size="10" /> <input type="button" value="Buscar" name="numexpboton" id="numexpboton" class="new_btn_principal" onclick="dosearchpacexp(this.form);"/>

</form><br />

<div id="numexpdiv"></div>

<br />

</div>