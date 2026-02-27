function doactivotec(id){
    var agree = confirm("ADVERTENCIA: ¿Seguro(a) que desea marcar como ACTIVO al Técnico Institucional con ID #" + id + "?");
    if (agree){
        window.location="index.php?acc=tecnico_activo&id="+id;
    }else{
        return false ;
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------

function doinactivotec(id){
    var agree = confirm("ADVERTENCIA: ¿Seguro(a) que desea marcar como INACTIVO al Técnico Institucional con ID #" + id + "?");
    if (agree){
        window.location="index.php?acc=tecnico_inactivo&id="+id;
    }else{
        return false ;
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------