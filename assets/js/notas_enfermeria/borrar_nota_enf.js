function borrar_nota_enf(numero,id){
    var agree = confirm("¿Seguro desea borrar la Nota de Enfermería #" + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_nota_enf&id="+id;
    }else{
        return false ;
    }
}