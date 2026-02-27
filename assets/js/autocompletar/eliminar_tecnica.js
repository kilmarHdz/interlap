function borrar_tecnicaQ(numero,id){
    var agree = confirm("Seguro desea borrar la Técnica Quirúrgica " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_tecnica&id="+id;
    }else{
        return false ;
    }
}