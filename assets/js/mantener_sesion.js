// console.log('Ejecutando script para mantener sesion');
setInterval(()=>{
    fetch('controllers/mantener_sesion.php')
    .then(response => {
        if(!response.ok){
            throw new Error(`HTTP Error: ${response.status}`);
        }
        return response.text();
    })
    .then(data => console.log('Sesion actualizada: ' + data))
    .catch(error => console.error('Error al mantener la sesion: ', error));
}, 120000);