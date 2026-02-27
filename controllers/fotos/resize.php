<?php
    include_once('thumbnail.inc2.php');
    $thumb = new Thumbnail($_GET['filename']);
    $thumb->resize($_GET['width'],$_GET['height']);
    $thumb->show();
?>