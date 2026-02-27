function borrar_foto_pte(id){
    var agree = confirm("Seguro desea eliminar esta foto?");
    if (agree){
        window.location="index.php?acc=delete_foto_pte&id="+id;
    }else{
        return false ;
    }
}