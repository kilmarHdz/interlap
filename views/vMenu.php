<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="assets/js/busqueda1.js"></script>
    <title>Menu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/menu_style.css">
    <style>

    </style>
</head>

<body>
    <button class="hamburger-btn" aria-label="Toggle Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="barra-lateral">
        <div class="nombre-pagina">
            <span>
                <a href="index.php?acc=inicio">
                    <img src="assets/images/logo_footer.png" alt="Logo" class="icon_size">
                </a>
            </span>
        </div>
        <div class="pacientes">
            <!-- buscador pacientes -->
            <div class="search-container">
                <div class="search-wrapper">
                    <img src="assets/img/pteExp.png" class="searchbar2" alt="search2" id="searchbar2">
                    <input type="text" id="miInput" placeholder="Pacientes" onkeyup="buscar_pacientes(this.value);">
                </div>
                <div class="suggestionsBox" id="suggestions_coti" style="display: none;">
                    <ul class="suggestionList" id="autoSuggestionsList_coti">
                        &nbsp;
                    </ul>
                </div>
            </div>

            <!-- buscador cirugias -->
            <div class="search-container">
                <div class="search-wrapper">
                    <img src="assets/img/searchCirugia.png" class="searchbar3" alt="search2" id="searchbar3">
                    <input type="text" id="miInput2" placeholder="Cirugias" onkeyup="buscar_cirugias(this.value);">
                </div>
                <div class="suggestionsBox2" id="suggestions_coti2" style="display: none; color:black;">
                    <ul class="suggestionList2" id="autoSuggestionsList_coti2">
                        &nbsp;
                    </ul>
                </div>
            </div>
            <a href="index.php?acc=vListadoCotizaciones" style="display: flex; align-items: center; vertical-align: middle;" id="ocultar">
                <img src="assets/img/verCotizaciones.png" alt="Cotizaciones" class="searchbar3">
            </a>
            <a href="index.php?acc=vAdd" style="display: flex; align-items: center; vertical-align: middle;" id="ocultar2">
                <img src="assets/img/addPaciente.png" alt="Agregar Pacientes" class="searchbar3">
            </a>
        </div>

        <div class="usuario" id="userDropdownToggle">
            <?php
            $user = $_SESSION["vsUser"];

            $imagen = $obj->getImagen($conx, $user);
            if (!empty($imagen)) {
                $imagen_mostrar = '<img src="' . $imagen . '" alt="IMAGEN DE PERFIL3" class="img-perfil">';
            } else {
                $imagen_mostrar = '<img src="./assets/images/unknown.jpg" alt="IMAGEN DE PERFIL2" class="img-perfil">';
            }
            ?>
            <?php echo $imagen_mostrar ?>
            <div class="info-usuario">
                <div class="nombre-email">
                    <span class="nombre" style='color:#fff;'>
                        <?php echo $_SESSION['vsUserName']; ?>
                    </span>
                </div>
                <ion-icon name="ellipsis-vertical-outline"></ion-icon>
            </div>

            <div class="dropdown-menu" id="userDropdownMenu">
                <a href="index.php?acc=perfil_usuario" class="dropdown-item">
                    <ion-icon name="log-out-outline"></ion-icon>
                    Perfil de Usuario
                </a>
                <a href="index.php?acc=cerrar_sesion" class="dropdown-item">
                    <ion-icon name="log-out-outline"></ion-icon>
                    Cerrar Sesión
                </a>
            </div>

        </div>
    </div>

    <nav class="navegacion">
        <ul class="menu_principal">
            <a href="index.php?acc=inicio" class="spanmenu" style="text-decoration: none; color:#000000;">
                <li>Inicio</li>
            </a>
            <?php
            while ($menu = $resultado->fetch_array()) {
                $nombre_menu = $menu['nombre_menu'];

                echo "<li>";
                echo "<span class='spanmenu'>" . htmlspecialchars($nombre_menu) . "</span>";
                echo "<ul class='submenu'>";
                $subMenus = $obj->ObtenerSubMenus($conx, $_SESSION['vsRol'], $menu['id_menu']);
                while ($subMenu = $subMenus->fetch_array()) {
                    $nombre_submenu = $subMenu['nombre_submenu'];
                    $url_menu = $subMenu['url_menu'];

                    echo "<li>";
                    echo "<span><a href='" . htmlspecialchars($url_menu) . "' class='links_menu'>" . htmlspecialchars($nombre_submenu) . "</a></span>";
                    echo "</li>";
                }
                echo "</ul>";
                echo "</li>";
            }
            $url_menu2 = 'index.php?acc=cerrar_sesion';
            $nombre_submenu2 = 'Cerrar Sesión';
            // configuracion
            $url_menu3 = 'index.php?acc=vConfiguracion';
            $nombre_submenu3 = 'Configuración';
            // area financiera
            $url_menu4 = '../system/index.php?acc=inicio';
            $nombre_submenu4 = 'D. Financiera';
            $rol = $_SESSION['vsRol'];
            echo "<span><a href='" . htmlspecialchars($url_menu2) . "' class='links_menu hidden'>" . htmlspecialchars($nombre_submenu2) . "</a></span>";
            if ($rol == 1 || $rol == 9) {
                echo "<span><a href='" . htmlspecialchars($url_menu3) . "' class='links_menu azules'>" . htmlspecialchars($nombre_submenu3) . "</a></span><br>";
                echo "<span><a href='" . htmlspecialchars($url_menu4) . "' class='links_menu azules'>" . htmlspecialchars($nombre_submenu4) . "</a></span>";
            }
            if($rol == 2 || $rol == 12 || $rol == 15){
                echo "<span><a href='" . htmlspecialchars($url_menu4) . "' class='links_menu azules'>" . htmlspecialchars($nombre_submenu4) . "</a></span>";
            }
            $usuarioconect = $_SESSION['vsUserName'];
            ?>
        </ul>
    </nav>

    <script>
        const hamburgerBtn = document.querySelector('.hamburger-btn');
        const navigation = document.querySelector('.navegacion');
        const submenus = document.querySelectorAll('.submenu');

        hamburgerBtn.addEventListener('click', function() {
            this.classList.toggle('active');
            navigation.classList.toggle('active');
        });

        submenus.forEach(submenu => {
            submenu.parentElement.querySelector('.spanmenu').addEventListener('click', function() {
                submenus.forEach(otherSubmenu => {
                    if (otherSubmenu !== submenu) {
                        otherSubmenu.style.display = 'none';
                    }
                });

                submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
            });

            submenu.querySelectorAll('.links_menu').forEach(link => {
                link.addEventListener('click', function() {
                    navigation.classList.remove('active');
                    hamburgerBtn.classList.remove('active');
                });
            });
        });

        document.addEventListener('click', function(event) {
            if (!navigation.contains(event.target) && !hamburgerBtn.contains(event.target)) {
                navigation.classList.remove('active');
                hamburgerBtn.classList.remove('active');
                submenus.forEach(submenu => {
                    submenu.style.display = 'none';
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggle = document.getElementById('userDropdownToggle');
            const dropdownMenu = document.getElementById('userDropdownMenu');

            dropdownToggle.addEventListener('click', function(event) {
                // Prevent event from bubbling up
                event.stopPropagation();

                // Toggle dropdown
                dropdownMenu.classList.toggle('show');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(event) {
                if (!dropdownToggle.contains(event.target)) {
                    dropdownMenu.classList.remove('show');
                }
            });
        });
    </script>
    <!-- buscadores -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Obtenemos referencias a todos los elementos que vamos a manipular
            const searchbar2 = document.getElementById('searchbar2'); // Icono de búsqueda de pacientes
            const searchbar3 = document.getElementById('searchbar3'); // Icono de búsqueda de cirugías
            const inputPacientes = document.getElementById('miInput'); // Campo de entrada para pacientes
            const inputCirugias = document.getElementById('miInput2'); // Campo de entrada para cirugías
            const otherImagesId1 = document.getElementById('ocultar'); // Icono "Ver Cotizaciones"
            const otherImagesId2 = document.getElementById('ocultar2'); // Icono "Agregar Pacientes"
            const suggestionsBox = document.getElementById('suggestions_coti'); // Caja de sugerencias para pacientes
            const suggestionsBox2 = document.getElementById('suggestions_coti2'); // Caja de sugerencias para cirugías

            // Variable para rastrear qué búsqueda está activa (ninguna al inicio)
            let activeSearch = null;

            // Función para comprobar si estamos en vista móvil (ancho <= 900px)
            const isMobileView = () => window.innerWidth <= 900;

            // Manejar el cambio de tamaño de la ventana
            window.addEventListener('resize', function() {
                if (!isMobileView()) {
                    // Si no estamos en vista móvil, mostrar todos los elementos
                    inputPacientes.style.display = 'block';
                    inputCirugias.style.display = 'block';
                    searchbar2.style.display = 'flex';
                    searchbar3.style.display = 'flex';
                    otherImagesId1.style.display = 'flex';
                    otherImagesId2.style.display = 'flex';
                } else {
                    // En vista móvil, reiniciar al estado inicial solo si no hay búsqueda activa
                    if (!activeSearch) {
                        inputPacientes.style.display = 'none'; // Ocultar campo de pacientes
                        inputCirugias.style.display = 'none'; // Ocultar campo de cirugías
                        searchbar2.style.display = 'flex'; // Mostrar icono de pacientes
                        searchbar3.style.display = 'flex'; // Mostrar icono de cirugías
                        otherImagesId1.style.display = 'flex'; // Mostrar icono de cotizaciones
                        otherImagesId2.style.display = 'flex'; // Mostrar icono de agregar pacientes
                    }
                }
            });

            // Al hacer clic en el icono de búsqueda de pacientes
            searchbar2.addEventListener('click', function(e) {
                if (isMobileView()) {
                    e.stopPropagation(); // Evitar que el evento se propague al documento

                    // Establecer esta búsqueda como activa
                    activeSearch = 'pacientes';

                    // Mostrar el campo de entrada de pacientes
                    inputPacientes.style.display = 'block';
                    inputPacientes.focus(); // Poner el foco en el campo

                    // Ocultar los otros elementos
                    otherImagesId1.style.display = 'none'; // Ocultar icono de cotizaciones
                    otherImagesId2.style.display = 'none'; // Ocultar icono de agregar pacientes
                    inputCirugias.style.display = 'none'; // Ocultar campo de cirugías
                    searchbar3.style.display = 'none'; // Ocultar icono de cirugías
                }
            });

            // Al hacer clic en el icono de búsqueda de cirugías
            searchbar3.addEventListener('click', function(e) {
                if (isMobileView()) {
                    e.stopPropagation(); // Evitar que el evento se propague al documento

                    // Establecer esta búsqueda como activa
                    activeSearch = 'cirugias';

                    // Mostrar el campo de entrada de cirugías
                    inputCirugias.style.display = 'block';
                    inputCirugias.focus(); // Poner el foco en el campo

                    // Ocultar los otros elementos
                    otherImagesId1.style.display = 'none'; // Ocultar icono de cotizaciones
                    otherImagesId2.style.display = 'none'; // Ocultar icono de agregar pacientes
                    inputPacientes.style.display = 'none'; // Ocultar campo de pacientes
                    searchbar2.style.display = 'none'; // Ocultar icono de pacientes
                }
            });

            // Evitar que los campos de entrada pierdan el foco al hacer clic en ellos
            inputPacientes.addEventListener('click', function(e) {
                e.stopPropagation(); // Detener la propagación del evento
            });

            inputCirugias.addEventListener('click', function(e) {
                e.stopPropagation(); // Detener la propagación del evento
            });

            // Evitar que las cajas de sugerencias cierren la búsqueda al hacer clic en ellas
            if (suggestionsBox) {
                suggestionsBox.addEventListener('click', function(e) {
                    e.stopPropagation(); // Detener la propagación del evento
                });
            }

            if (suggestionsBox2) {
                suggestionsBox2.addEventListener('click', function(e) {
                    e.stopPropagation(); // Detener la propagación del evento
                });
            }

            // Cerrar la búsqueda al hacer clic fuera de los elementos de búsqueda
            document.addEventListener('click', function() {
                if (isMobileView() && activeSearch) {
                    // Reiniciar la búsqueda activa
                    activeSearch = null;

                    // Ocultar los campos de entrada
                    inputPacientes.style.display = 'none';
                    inputCirugias.style.display = 'none';

                    // Mostrar todos los demás elementos
                    searchbar2.style.display = 'flex';
                    searchbar3.style.display = 'flex';
                    otherImagesId1.style.display = 'flex';
                    otherImagesId2.style.display = 'flex';

                    // Limpiar los valores de los campos
                    inputPacientes.value = '';
                    inputCirugias.value = '';

                    // Ocultar las cajas de sugerencias
                    if (suggestionsBox) suggestionsBox.style.display = 'none';
                    if (suggestionsBox2) suggestionsBox2.style.display = 'none';
                }
            });
        });
    </script>
</body>

</html>