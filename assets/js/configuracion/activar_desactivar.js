function activar_user(login, id){
    var agree = confirm("ADVERTENCIA: ¿Seguro(a) que desea marcar como ACTIVO al usuario: " + login + "?");
    if (agree){
        window.location="index.php?acc=user_activo&id="+id;
    }else{
        return false ;
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------

function desactivar_user(login, id){
    var agree = confirm("ADVERTENCIA: ¿Seguro(a) que desea marcar como INACTIVO al usuario: " + login + "?");
    if (agree){
        window.location="index.php?acc=user_inactivo&id="+id;
    }else{
        return false ;
    }
}

//---------------------------------------------------------------------------------------------------------------------------------------------------------