function borrarHistoria(id) {
    let agree = confirm("PRECAUCIÓN: ¿Seguro desea borrar la historia clinica?");
    if (agree){
        window.location="index.php?acc=deleteHxClinica&id="+id;
     }else{
        return false ;
     }
}

function docirugia() {
   let valor = document.getElementById("cirugiaprogramada").value;

   if(valor == "SI") {
       document.getElementById("cirugiadiv").style.display = 'inline';
   } else {
       document.getElementById("cirugiadiv").style.display = 'none';
   }
}