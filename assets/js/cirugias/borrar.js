function borrar(id,tipo){
    var agree = confirm("Seguro desea borrar esta Cirugía?");
    if (agree){
        if(tipo == "c"){
            window.location="index.php?acc=DeleteCirExp&id="+id;
        }else{
            if(tipo == "s"){
                window.location="index.php?acc=DeleteCirSinExp&id="+id;
            }else{
                return false;
            }
        } 
    }else{
        return false ;
    }    
}