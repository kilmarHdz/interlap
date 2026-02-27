<?php
    $esteusuario = $_SESSION['vsUser'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="HandheldFriendly" content="true" />
<meta name="MobileOptimized" content="width" />
<meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=2.0, user-scalable=no" />
<!-- Bootstrap core CSS -->
<link href="./assets/css/pacientes/ingreso_egreso/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">

<!-- Data Tables -->
<script type="text/javascript" language="javascript" src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap.min.js"></script>

<!-- Bootstrap core CSS -->
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
<link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
<link rel="stylesheet" type="text/css" href="./assets/css/pacientes/ingreso_egreso/select2.css" media="all" />
<link rel="stylesheet" type="text/css" href="./assets/css/pacientes/ingreso_egreso/jquery-ui-1.10.3.custom.min.css" media="all" />

<style type="text/css" title="currentStyle">
    @import "./assets/css/pacientes/ingreso_egreso/demo_table.css";
</style>
<link href="./assets/css/pacientes/ingreso_egreso/croppic.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/css/bootstrap-select.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.12.1/js/bootstrap-select.js"></script>

<script type="text/javascript">

    $(document).ready(function() {
        $('#estatabla').DataTable({
        "ordering": false,
        "pageLength": 250	
        });
    } );

</script>

<script type="text/javascript" src="./assets/js/ingreso_egreso/putp.js"></script>
<script type="text/javascript" src="./assets/js/ingreso_egreso/putpx.js"></script>
<script type="text/javascript" src="./assets/js/ingreso_egreso/autoloaddd.js"></script>
<script type="text/javascript" src="./assets/js/ingreso_egreso/delprodscarrito.js"></script>

<style type="text/css">
    .recuadrogris {
        background-color:#efefef;
        border: solid 1px #8f8f8f;
        padding:5px 5px 5px 5px;
        border-radius: 8px;
        width:100%;
    }

    .boton {
        font-size:11px;
        font-family:Verdana,sans-serif;
        font-weight:bold;
        color:#888888;
        background-color:#EEEEEE;
        border-style:solid;
        border-color:#BBBBBB;
        border-width:1px;
        border-radius:10px;
    }

    .textoazulpeq {
        color:#0387d1; 
        font-size:14px;
    }

    .textoverdepeq {
        color:#a4bf40; 
        font-size:14px;
    }


    .pedidotoptable {
        color: #ffffff;
        font-size:16px;
        background-color:#0176b5;
    }

    .pedido {
        color: #000000;
        font-size:13px;
        background-color:#95d8fb;
    }

    .pedidoo {
        background-color:#95d8fb;
    }

    .establa {
        border: solid 1px #0387d1;
        padding: 1px 1px 1px 1px;
    }

    .no-move .highslide-header .highslide-move {
        display: none;
    }
</style>

<script type="text/javascript" src="./assets/highslide/highslide-full.packed.js"></script>
<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
<script type="text/javascript">
    hs.graphicsDir = './assets/highslide/graphics';
    hs.outlineType = 'rounded-white';
    hs.wrapperClassName = 'no-footer no-move';
    hs.allowSizeReduction = false;
    hs.showCredits = false;
    hs.preserveContent = false;
    hs.align = 'center';
    hs.lang = {closeText: 'CERRAR',loadingText: 'Cargando...'};
</script>
</head>
<body>

<?php

/* include("../functions/functionsmin.php");
$con = connectt(); */
/* require_once(__DIR__ . '/../../../models/conexion-latin1.php');
require_once(__DIR__ . '/../../../models/pacientes/ingreso_egreso/mHonorariosMedicos.php'); */

if (array_key_exists('id',$_GET) && $_GET['id'] != ""){
    $id = $_GET['id'];
    $id = (int)($id);



    echo <<<ESTOOO

    <div class="recuadrogris">

    <div align="center" class="textoazulpeq"><b>MEDICOS Y HONORARIOS DE ESTA HOJA INGRESO-EGRESO</b></div><br />


    <table>
        <tr>
            <td>
                <b>SELECCIONE MÉDICO INTERLAP</b> <br />
                <select id="medico" name="medico" data-live-search="true" data-live-search-style="startsWith" class="selectpicker" onchange="putprov();">
                    <option value=""></option>
    ESTOOO;

                    /* $query = mysqli_query($conx,"SELECT id,nombre FROM medicos order by nombre asc"); */

                    while ($result = mysqli_fetch_array($nomMedicos)) {
                        $esteid = $result['id'];
                        $estenombre = $result['nombre'];

                        echo "<option value='$esteid' />$estenombre</option>";

                    }//del while


                echo "</select>";
                echo "<span id='infodiv'></span>";
                echo "<input type='hidden' name='hoja' id='hoja' value='$id'><br /><br />";

            echo <<<ESTOOO
            </td>

            <td width="30"></td>

            <td>
                <b>SELECCIONE MÉDICO EXTERNO</b> <br />
                <select id="medicox" name="medicox" data-live-search="true" data-live-search-style="startsWith" class="selectpicker" onchange="putprovx();">
                    <option value=""></option>
            ESTOOO;

                    /* $queryx = mysqli_query($conx,"SELECT id,nombre FROM medicosexternos order by nombre asc"); */

                    while ($resultx = mysqli_fetch_array($nomMedicosExternos)) {

                        $esteidx = $resultx['id'];
                        $estenombrex = $resultx['nombre'];

                        echo "<option value='$esteidx' />$estenombrex</option>";

                    }//del while


                echo "</select> ";

                echo <<<ESTOOO
                <a href="addmed.php?hoja=$id" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 500, objectHeight: 300 } )" />+ O PUEDE AGREGAR NUEVO MÉDICO EXTERNO</a>
                ESTOOO;


                echo "<span id='infodivx'></span>";
                echo "<br /><br />";



        echo <<<ESTOOO
            </td>

        </tr>
    </table>

    <div id='ticketactualdiv'></div>
    ESTOOO;

    echo "</div>";


} // del if(array_key_exists('id',$_GET) && $_GET['id']!="")

//disconnectt($con);
?>
<script type="text/javascript" language="javascript" src="./assets/js/ingreso_egreso/bootstrap.min.js"></script>
<script type="text/javascript" language="javascript" src="./assets/js/ingreso_egreso/jquery-ui-1.11.4.min.js"></script>


<script>
    showticketactual('<?php echo $id; ?>');
</script>
</body>
</html>
