function borrar_consentimiento(numero,id){
    var agree = confirm("Seguro desea borrar el Consentimiento " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_consentimiento&id="+id;
    }else{
        return false ;
    }
}