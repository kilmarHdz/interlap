function borrar_foto_pte(ordenid, $id){
    var agree = confirm("Seguro desea eliminar esta foto?");
    if (agree){
        window.location="index.php?acc=BorrarFotoGabinete&ordenid="+ordenid+"&id="+$id;
    }else{
        return false ;
    }
}