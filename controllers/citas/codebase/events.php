<?php

require_once('connector/scheduler_connector.php');
require_once ('connector/db_mysqli.php');

$res = new mysqli("db", "root", "root", "bariatr5_interlap");
mysqli_query($res,"SET NAMES 'latin1'");

$dbtype = "MySQLi";//!important

$scheduler = new schedulerConnector($res, $dbtype);



if(array_key_exists('medico',$_GET)){
    $usuario = trim($_GET['medico']);

    if($usuario == ""){
        $criterio = "";
    }else{
        $criterio = " where medico='$usuario'";
    }

}else{
    $criterio = "";
}


$scheduler->render_sql("select * from events".$criterio,"event_id","start_date,end_date,event_name,details,realizada,tipo");

?>