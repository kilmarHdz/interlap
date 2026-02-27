function borrar_documento_pte(id){
    var agree = confirm("Seguro desea eliminar este Documento?");
    if (agree){
        window.location="index.php?acc=delete_documento_pte&id="+id;
    }else{
        return false ;
    }
}