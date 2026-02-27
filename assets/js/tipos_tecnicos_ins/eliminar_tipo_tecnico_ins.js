function borrar_tipo_tecnico_ins(numero,id){
    var agree = confirm("Seguro desea borrar el tipo técnico " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_tipos_tecnicos&id="+id;
    }else{
        return false ;
    }
}