function borrar_foto_est(id){
    var agree = confirm("Seguro desea eliminar esta foto del Estudio?");
    if (agree){
        window.location="index.php?acc=delete_foto_est&id="+id;
    }else{
        return false ;
    }
}