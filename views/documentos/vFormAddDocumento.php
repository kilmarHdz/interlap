<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Documento</title>
    <link rel='stylesheet prefetch' href='https://cdnjs.cloudflare.com/ajax/libs/materialize/0.96.1/css/materialize.min.css'>
    <link rel='stylesheet prefetch' href='https://fonts.googleapis.com/icon?family=Material+Icons'>
    <link rel="stylesheet" type="text/css" href="../../interlap/sistema/assets/css/documentos/style-upload.css" />
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js'></script>
    <script src='../../interlap/sistema/assets/js/documentos/lib-upload.js'></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/materialize/0.96.1/js/materialize.min.js'></script>
    <script src="../../interlap/sistema/assets/js/documentos/index-upload.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/documentos/addnew.css">
</head>

<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = trim($_GET['pid']);
                echo <<<ESTOO

                    <div class="row">

                            <div class="col s12">

                                <!-- Uploader Dropzone -->

                                <div id="zdrop" class="fileuploader2">

                                    <div id="upload-label" style="width: 200px;">

                                        <i class="material-icons">cloud_upload</i>

                                        <span class="title">Click o Arrastre el archivo</span>

                                        <div>INTERLAP<div/>

                                        <div>25 megas permitidos<div/>

                                    </div>

                                    

                                </div>

                                <!-- Preview collection of uploaded documents -->

                                <div class="preview-container">

                                    <div class="header">

                                        <span>Archivo subido</span>	

                                        <i id="controller" class="material-icons">keyboard_arrow_down</i>

                                    </div>

                                    <div class="collection card" id="previews">

                                        <div class="collection-item clearhack valign-wrapper item-template" id="zdrop-template">

                                            <div class="left pv zdrop-info" data-dz-thumbnail>

                                                <div>

                                                    <span data-dz-name></span> <span data-dz-size></span>

                                                </div>

                                                <div class="progress">

                                                    <div class="determinate" style="width:0" data-dz-uploadprogress></div>

                                                </div>

                                                <div class="dz-error-message"><span data-dz-errormessage></span></div>

                                            </div>



                                            <div class="secondary-content actions">

                                                <a href="#!" data-dz-remove class="btn-floating ph red white-text waves-effect waves-light"><i class="material-icons white-text">clear</i></i></a>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                    </div>

                    <input type='hidden' name='login' id='login' value='$pid'>

                ESTOO;
            }
            ?>
        </div>
    </div>
</body>

</html>