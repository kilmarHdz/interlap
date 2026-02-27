function hallazgos_reportes(id){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/reportes_operatorios/hallazgos.php";

        var passData = "id="+ id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('hallazgo').value = XMLHttpRequestObject.responseText;
                    document.getElementById('hacerdiv').innerHTML = "";

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('hacerdiv').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function tecnicas_reportes(id){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/reportes_operatorios/tecnicas.php";

        var passData = "id="+ id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('tecnica').value = XMLHttpRequestObject.responseText;
                    document.getElementById('hacer2div').innerHTML = "";

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('hacer2div').innerHTML = "<img src='../../interlap/sistema/assets/images/cargando.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function DifferenceInMinutes(start, end) {
    var totalMinutes = function(value) {
        var match = (/(\d{1,2}):(\d{1,2})/g).exec(value);
        return (Number(match[1]) * 60) + Number(match[2]);
    }    
    return totalMinutes(end) - totalMinutes(start);
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function minutosanestesia(){
    var desdee1 = document.getElementById("anestesiadesdeehoras").value;
    var hastaa1 = document.getElementById("anestesiadesdeemin").value;
    var desdee2 = document.getElementById("anestesiahastaahoras").value;
    var hastaa2 = document.getElementById("anestesiahastaamin").value;

    var desdee = desdee1 + ":" + hastaa1;
    var hastaa = desdee2 + ":" + hastaa2;

    if(desdee1 != "" && hastaa1 != "" && desdee2 != "" && hastaa2 != ""){
        estosminutos = DifferenceInMinutes(desdee,hastaa);
        if(estosminutos > 0){
            var estecalculo = (estosminutos / 60) + "";
            var estecalculoo = (estosminutos / 60);

            var todo = estecalculo.split('.');
            var estashoras = todo[0]+" Hrs. ";

            var estosminutoss = Math.round((estecalculoo % 1)*60)+" Min.";

            document.getElementById("tiempoanestesia").value = estashoras + " " + estosminutoss;
        }else{
            document.getElementById("tiempoanestesia").value = "";
            alert("La H. Final en TIEMPO DE ANESTESIA no puede ser menor o igual a la H. Inicial");
        }
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function minutosoperatorio(){
    var desdee1 = document.getElementById("operatoriodesdeehoras").value;
    var hastaa1 = document.getElementById("operatoriodesdeemin").value;
    var desdee2 = document.getElementById("operatoriohastaahoras").value;
    var hastaa2 = document.getElementById("operatoriohastaamin").value;

    var desdee = desdee1 + ":" + hastaa1;
    var hastaa = desdee2 + ":" + hastaa2;

    if(desdee1 != "" && hastaa1 != "" && desdee2 != "" && hastaa2 != ""){
        estosminutos = DifferenceInMinutes(desdee,hastaa);
        if(estosminutos > 0){
            var estecalculo = (estosminutos / 60) + "";
            var estecalculoo = (estosminutos / 60);

            var todo = estecalculo.split('.');
            var estashoras = todo[0]+" Hrs. ";

            var estosminutoss = Math.round((estecalculoo % 1)*60)+" Min.";


            document.getElementById("tiempooperatorio").value = estashoras + " " + estosminutoss;
        }else{
            document.getElementById("tiempooperatorio").value = "";
            alert("La H. Final en TIEMPO OPERATORIO no puede ser menor o igual a la H. Inicial");
        }
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function minutosanestesia2(){
    var desdee = document.getElementById("anestesiadesdee").value;
    var hastaa = document.getElementById("anestesiahastaa").value;
    
    if(desdee != "" && hastaa != ""){
        estosminutos = DifferenceInMinutes(desdee,hastaa);
        if(estosminutos > 0){
            var estecalculo = (estosminutos / 60) + "";
            var estecalculoo = (estosminutos / 60);
            
            var todo = estecalculo.split('.');
            var estashoras = todo[0]+" Hrs. ";
            
            var estosminutoss = Math.round((estecalculoo % 1)*60)+" Min.";
            
            document.getElementById("tiempoanestesia").innerHTML = "<u>"+estashoras + " " + estosminutoss+"</u>";
            document.getElementById("tiempoan").value = estashoras + " " + estosminutoss;
        }else{
            document.getElementById("tiempoanestesia").innerHTML = "";
            alert("La H. Final en TIEMPO DE ANESTESIA no puede ser menor o igual a la H. Inicial");
        }
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function minutosoperatorio2(){
    var desdee = document.getElementById("operatoriodesdee").value;
    var hastaa = document.getElementById("operatoriohastaa").value;
    
    if(desdee != "" && hastaa != ""){
        estosminutos = DifferenceInMinutes(desdee,hastaa);
        if(estosminutos > 0){
            var estecalculo = (estosminutos / 60) + "";
            var estecalculoo = (estosminutos / 60);
            
            var todo = estecalculo.split('.');
            var estashoras = todo[0]+" Hrs. ";
            
            var estosminutoss = Math.round((estecalculoo % 1)*60)+" Min.";
            
            document.getElementById("tiempooperatorio").innerHTML = "<u>"+estashoras + " " + estosminutoss+"</u>";
            document.getElementById("tiempoop").value = estashoras + " " + estosminutoss;
        }else{
            document.getElementById("tiempooperatorio").innerHTML = "";
            alert("La H. Final en TIEMPO OPERATORIO no puede ser menor o igual a la H. Inicial");
        }
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function minutosanestesia3(){
    var desdee = document.getElementById("anestesiadesdee").value;
    var hastaa = document.getElementById("anestesiahastaa").value;
    
    if(desdee != "" && hastaa != ""){
        estosminutos = DifferenceInMinutes(desdee,hastaa);
        if(estosminutos > 0){
            var estecalculo = (estosminutos / 60) + "";
            var estecalculoo = (estosminutos / 60);
            
            var todo = estecalculo.split('.');
            var estashoras = todo[0]+" Hrs. ";
            
            var estosminutoss = Math.round((estecalculoo % 1)*60)+" Min.";
            
            document.getElementById("tiempoanestesia").innerHTML = "<u>"+estashoras + " " + estosminutoss+"</u>";
        }else{
            document.getElementById("tiempoanestesia").innerHTML = "";
            alert("La H. Final en TIEMPO DE ANESTESIA no puede ser menor o igual a la H. Inicial");
        }
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function minutosoperatorio3(){
    var desdee = document.getElementById("operatoriodesdee").value;
    var hastaa = document.getElementById("operatoriohastaa").value;
    
    if(desdee != "" && hastaa != ""){
        estosminutos = DifferenceInMinutes(desdee,hastaa);
        if(estosminutos > 0){
            var estecalculo = (estosminutos / 60) + "";
            var estecalculoo = (estosminutos / 60);
            
            var todo = estecalculo.split('.');
            var estashoras = todo[0]+" Hrs. ";
            
            var estosminutoss = Math.round((estecalculoo % 1)*60)+" Min.";
            
            document.getElementById("tiempooperatorio").innerHTML = "<u>"+estashoras + " " + estosminutoss+"</u>";
        }else{
            document.getElementById("tiempooperatorio").innerHTML = "";
            alert("La H. Final en TIEMPO OPERATORIO no puede ser menor o igual a la H. Inicial");
        }
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function imprime_reporte_op(){
    document.getElementById("btnImprimir").style.display='none'
    window.print()
    document.getElementById("btnImprimir").style.display='inline'
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------

function borrar_reporte_operatorio(id){
    var agree = confirm("Seguro desea eliminar el Reporte Id. No. " + id + "?");
    if (agree){
        window.location="index.php?acc=delete_reporte_operatorio&id="+id;
    }else{
        return false ;
    }
}

//--------------------------------------------------------------------------------------------------------------------------------------------------------------------