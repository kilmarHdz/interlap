function borrar_hallazgo(numero,id){
    var agree = confirm("Seguro desea borrar el Hallazgo Operatorio " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_hallazgo&id="+id;
    }else{
        return false ;
    }
}