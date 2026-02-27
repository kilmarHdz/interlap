function borrar_aseguradora(numero,id){
    var agree = confirm("Seguro desea borrar la aseguradora número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_aseguradora&id="+id;
    }else{
        return false ;
    }
}