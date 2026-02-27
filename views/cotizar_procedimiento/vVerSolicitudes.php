<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

<!-- <script type='text/javascript' src='./assets/js/cotizar_procedimiento/highslide.js'></script> -->

<div class="right_content">



</div>