//--------------------------------------------------------------------------------------

function dopais(){
    var pais = document.getElementById("pais").value;

    if(pais != "SVAAA" && pais != "NIAAA" && pais != "GTAAA"  && pais != "HNAAA"){
        var div = document.getElementById("paisdiv");
            if (div.style.display == "none") {
                div.style.display = "block";
            }
        //document.getElementById("paisdiv").style.display = "block";
    }else{
        //document.getElementById("paisdiv").style.display = "none";
        var div = document.getElementById("paisdiv");
        if (div.style.display == "block") {
            div.style.display = "none";
        }
    }
}

//--------------------------------------------------------------------------------------

function doestado(){
    var pais = document.getElementById("pais").value;
    if(pais == "SVAAA" || pais == "NIAAA" || pais == "GTAAA"  || pais == "HNAAA" || pais == "USAAA"){
        if(pais == "SVAAA"){
            document.getElementById("esteestadotag").innerHTML = "Departamento";
            document.getElementById("departamento_ss").style.display = "block";
            document.getElementById("departamento_hn").style.display = "none";
            document.getElementById("departamento_nc").style.display = "none";
            document.getElementById("departamento_gt").style.display = "none";
            document.getElementById("departamento_us").style.display = "none";
            document.getElementById("departamento_otros").style.display = "none";
            document.getElementById("esteciudad2").style.display = "none";
        }

        if(pais == "HNAAA"){
            document.getElementById("esteestadotag").innerHTML = "Departamento";
            document.getElementById("departamento_ss").style.display = "none";
            document.getElementById("departamento_hn").style.display = "block";
            document.getElementById("departamento_nc").style.display = "none";
            document.getElementById("departamento_gt").style.display = "none";
            document.getElementById("departamento_us").style.display = "none";
            document.getElementById("departamento_otros").style.display = "none";
            document.getElementById("esteciudad_es").style.display = "none";
            document.getElementById("esteciudad2").style.display = "block";
        }

        if(pais == "NIAAA"){
            document.getElementById("esteestadotag").innerHTML = "Departamento";
            document.getElementById("departamento_ss").style.display = "none";
            document.getElementById("departamento_hn").style.display = "none";
            document.getElementById("departamento_nc").style.display = "block";
            document.getElementById("departamento_gt").style.display = "none";
            document.getElementById("departamento_us").style.display = "none";
            document.getElementById("departamento_otros").style.display = "none";
            document.getElementById("esteciudad_es").style.display = "none";
            document.getElementById("esteciudad2").style.display = "block";
        }

        if(pais == "GTAAA"){
            document.getElementById("esteestadotag").innerHTML = "Departamento";
            document.getElementById("departamento_ss").style.display = "none";
            document.getElementById("departamento_hn").style.display = "none";
            document.getElementById("departamento_nc").style.display = "none";
            document.getElementById("departamento_gt").style.display = "block";
            document.getElementById("departamento_us").style.display = "none";
            document.getElementById("departamento_otros").style.display = "none";
            document.getElementById("esteciudad_es").style.display = "none";
            document.getElementById("esteciudad2").style.display = "block";
        }

        if(pais == "USAAA"){
            document.getElementById("esteestadotag").innerHTML = "Estado";
            document.getElementById("departamento_ss").style.display = "none";
            document.getElementById("departamento_hn").style.display = "none";
            document.getElementById("departamento_nc").style.display = "none";
            document.getElementById("departamento_gt").style.display = "none";
            document.getElementById("departamento_us").style.display = "block";
            document.getElementById("departamento_otros").style.display = "none";
            document.getElementById("esteciudad_es").style.display = "none";
            document.getElementById("esteciudad2").style.display = "block";
        }
    }else{
        document.getElementById("esteestadotag").innerHTML = "Departamento/Estado";
        document.getElementById("departamento_ss").style.display = "none";
        document.getElementById("departamento_hn").style.display = "none";
        document.getElementById("departamento_nc").style.display = "none";
        document.getElementById("departamento_gt").style.display = "none";
        document.getElementById("departamento_us").style.display = "none";
        document.getElementById("departamento_otros").style.display = "block";
        document.getElementById("esteciudad_es").style.display = "none";
        document.getElementById("esteciudad2").style.display = "block";
    }
}

//--------------------------------------------------------------------------------------

function domunicipios(){
    let id_depto = document.getElementById("departamento_ss").value;

    if(id_depto == "01"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'inline';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "02"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'inline';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "03"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'inline';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "04"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'inline';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "05"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'inline';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "06"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'inline';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "07"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'inline';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "08"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'inline';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "09"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'inline';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "10"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'inline';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "11"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'inline';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "12"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'inline';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "13"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'inline';
        document.getElementById("launion").style.display = 'none';
    }else if(id_depto == "14"){
        document.getElementById("esteciudad_es").style.display = 'inline';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'inline';
    }else{
        document.getElementById("esteciudad_es").style.display = 'none';
        document.getElementById("ahuachapan").style.display = 'none';
        document.getElementById("santaana").style.display = 'none';
        document.getElementById("sonsonate").style.display = 'none';
        document.getElementById("chalatenango").style.display = 'none';
        document.getElementById("lalibertad").style.display = 'none';
        document.getElementById("sansalvador").style.display = 'none';
        document.getElementById("cuscatlan").style.display = 'none';
        document.getElementById("lapaz").style.display = 'none';
        document.getElementById("cabanas").style.display = 'none';
        document.getElementById("sanvicente").style.display = 'none';
        document.getElementById("usulutan").style.display = 'none';
        document.getElementById("sanmiguel").style.display = 'none';
        document.getElementById("morazan").style.display = 'none';
        document.getElementById("launion").style.display = 'none';
    }
}

//--------------------------------------------------------------------------------------

function cambiar_prefijos1(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "./controllers/pacientes/prefijos1.php";
        var pais = document.getElementById('pais').value;

        var passData = "pais=" + pais + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('prefijo1').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('prefijo1').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------

function cambiar_prefijos2(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "./controllers/pacientes/prefijos2.php";
        var pais = document.getElementById('pais').value;

        var passData = "pais=" + pais + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('prefijo2').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('prefijo2').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------

function cambiar_prefijos3(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "./controllers/pacientes/prefijos3.php";
        var pais = document.getElementById('pais').value;

        var passData = "pais=" + pais + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('prefijo3').innerHTML = XMLHttpRequestObject.responseText;

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('prefijo3').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//--------------------------------------------------------------------------------------