<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="HandheldFriendly" content="true" />
    <meta name="MobileOptimized" content="width" />
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=2.0, user-scalable=no" />
    <!-- Bootstrap core CSS -->
    <link href="../../../assets/css/pacientes/ingreso_egreso/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
    <script type="text/javascript" src="../../../assets/js/ingreso_egreso/addmed.js"></script>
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
            color:#000000;
            background-color:#EEEEEE;
            border-style:solid;
            border-color:#000000;
            border-width:1px;
            border-radius:5px;
        }
        .textoazulpeq{
            color:#0387d1; font-size:14px;
        }

        .textoverdepeq{
            color:#a4bf40; font-size:14px;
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

        .establa{
            border: solid 1px #0387d1;
            padding: 1px 1px 1px 1px;
        }

        .no-move .highslide-header .highslide-move {
            display: none;
        }
    </style>
    <title>Agregar Médico Externo</title>
</head>
<body>
    <?php
        if(array_key_exists('hoja',$_GET) && $_GET['hoja']!="") {
            $hoja = $_GET['hoja'];
            $hoja = (int)($hoja);
    ?>
            <div align="center" class="textoazulpeq"><b>AGREGAR NUEVO MÉDICO EXTERNO</b></div>
            <br />
            <div class="recuadrogris">
                <form method="post" name="adddirectorio">
                    <table>
                        <tr>
                            <td valign="top">Nombre:</td>
                            <td valign="top"><input type="text" name="nombre" id="nombre" size="40"></td>
                        </tr>
                        <tr>
                            <td valign="top">Dirección:</td>
                            <td valign="top"><input type="text" name="direccion" id="direccion" size="40"></td>
                        </tr>
                        <tr>
                            <td valign="top">Celular:</td>
                            <td valign="top"><input type="text" name="telefono1" id="telefono1" size="10" maxlength="8"> Sólo 8 dígitos</td>
                        </tr>
                        <tr>
                            <td valign="top">Email:</td>
                            <td valign="top"><input type="text" name="email" id="email" size="40"></td>
                        </tr>
                        <tr>
                            <td valign="top">JVPM:</td>
                            <td valign="top"><input type="text" name="jvpm" id="jvpm"></td>
                        </tr>
                        <tr>
                            <td valign="top">NIT:</td>
                            <td valign="top"><input type="text" name="nit" id="nit"></td>
                        </tr>
                        <tr>
                            <td valign="top">Especialidad:</td>
                            <td valign="top"><input type="text" name="cat" id="cat" size="40"><br><br></td>
                        </tr>
                        <tr>
                            <td colspan="2"><input type="button" value="AGREGAR NUEVO MEDICO" name="addboton" id="addboton" class="boton" onclick="doagregar(this.form);"></td>
                        </tr>
                    </table>
                    <input type="hidden" id="hoja" name="hoja" value="<?php $hoja ?>">
                </form>
                <div id="directoriodiv" style="color:#EEEEEE;"></div>
            </div>        
    <?php
        } // Cierre del if(array_key_exists('hoja',$_GET) && $_GET['hoja']!="" Linea 69
    ?>
</body>
</html>