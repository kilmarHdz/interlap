function borrar_especialidad_medico(id_especialidad, id){
   var agree = confirm("PRECAUCIÓN: ¿Seguro desea borrar la especialidad?");
   if (agree){
      window.location="index.php?acc=DeleteEspecialidad&id_esp="+id_especialidad+"&id_med="+id;
   }else{
      return false ;
   }
}