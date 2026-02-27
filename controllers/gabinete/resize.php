<?php
    include_once('thumbnail.inc2.php');
    $thumb = new Thumbnail($_GET['filename']);
    $thumb->resize(150, 150);
    $thumb->show();
?>