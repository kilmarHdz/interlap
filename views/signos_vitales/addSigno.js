function doadd() {
    var XMLHttpRequestObject = false;
    
    if(window.XMLHttpRequest) {
        XMLHttpRequestObject= new XMLHttpRequest();
    } else if(window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }

    if(XMLHttpRequestObject) {
        console.log("prueba dentro");
        var url = "addSigno.php";
        var esteid = document.getElementById('esteid').value;
        var pulso = document.getElementById('pulso').value;
        var ta = document.getElementById('ta').value;
        var ta2 = document.getElementById('ta2').value;
        var fr = document.getElementById('fr').value;
        var sat02 = document.getElementById('sat02').value;
        var temp = document.getElementById('temp').value;
        var dreno = document.getElementById('dreno').value;
        var diuresis = document.getElementById('diuresis').value;
        var hgt = document.getElementById('hgt').value;
        //var otro1 = document.getElementById('otro1').value;
        //var otro2 = document.getElementById('otro2').value;
        //var otro3 = document.getElementById('otro3').value;

        var passData = "id=" + esteid + "&pulso=" + pulso + "&ta=" + ta + "&ta2=" + ta2 + "&fr=" + fr + "&sat02=" + sat02 + "&temp=" + temp + "&dreno=" + dreno + "&diuresis=" + diuresis + "&hgt=" + hgt + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function() {
            if(XMLHttpRequestObject.readyState == 4) {
                if(XMLHttpRequestObject.status == 200) {
                    document.getElementById('pagodiv').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonpagar').disabled = false;
                    document.getElementById('botonpagar').value = "GUARDAR SIGNO VITAL";

                    eval(XMLHttpRequestObject.responseText);

                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;
                }
            } else {
                document.getElementById('botonpagar').disabled = true;
                document.getElementById('botonpagar').value = "Guardando...";
            }
        }

        XMLHttpRequestObject.send(passData);
    }
}

function borrarSigno(numero, id) {
    var agree = confirm("¿Seguro desea borrar el registro de Signos Vitales #" + numero +"?");

    if(agree) {
        window.location = "index.php?acc=eliminarSignosVitales&id="+id;
    } else {
        return false;
    }
}