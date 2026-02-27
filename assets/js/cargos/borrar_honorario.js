function deleteHonorario(id, idcargo, pid){
    var agree = confirm("¿Esta seguro que desea borrar el honorario? Tambien se borrarán abonos al honorario en caso de existir.");
    if (agree){
        window.location="index.php?acc=delete_honorario_cargo&id="+id+"&idcargo="+idcargo+"&pid="+pid;
    }else{
        return false ;
    }
}