<?php
    class Conexion2
    {
        private $servidor;
        private $usuario;
        private $clave;
        private $basedatos;
        public $conActiva;

        public function __construct($servidor, $usuario, $clave, $basedatos)
        {
            $this->servidor = $servidor;
            $this->usuario = $usuario;
            $this->clave = $clave;
            $this->basedatos = $basedatos;
        }

        public function Conectar()
        {
            $miconexion = new mysqli($this->servidor, $this->usuario, $this->clave, $this->basedatos);
            // Validar si conecta la BD.
            if ($miconexion->connect_errno) {
                $mensaje = 'Error de conexion...';
                $miconexion->connect_error;
            } else {
                $mensaje = 'Conexion exitosa...';
                $this->conActiva = $miconexion;
                $this->conActiva->set_charset("latin1");
            }
            return $mensaje;
        }

        public function validarDatos($usu, $cla) {
            $errores = array();
            // Validar que el usuario no esté vacío
            if (empty($usu)) {
                $errores[] = "El usuario es requerido.";
            }
            // Validar que la contraseña no esté vacía
            if (empty($cla)) {
                $errores[] = "La contraseña es requerida.";
            }
            // Filtrar los datos para eliminar caracteres especiales y espacios en blanco
            $usu = filter_var(trim($usu), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $cla = filter_var(trim($cla), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            return array("usuario" => $usu, "clave" => $cla, "errores" => $errores);
        }

        public function Autenticar($usu, $cla)
        {
            $datosValidados = $this->validarDatos($usu, $cla);
            $usu = mysqli_real_escape_string($this->conActiva, $datosValidados["usuario"]);
            $cla = mysqli_real_escape_string($this->conActiva, $datosValidados["clave"]);

            $stmt = $this->conActiva->prepare("SELECT * FROM usuarios WHERE login = ? AND pwd = ?");
            $stmt->bind_param('ss', $usu, $cla);
            $stmt->execute();
            $resultado = $stmt->get_result();
            return $resultado;
        }

        public function buscarUsuario($usuario) {
            $query = "SELECT * FROM usuarios WHERE login=?";
            $statement = $this->conActiva->prepare($query);
            $statement->bind_param('s', $usuario);
            $statement->execute();
            $resultado = $statement->get_result();
            $datosUsuario = $resultado->fetch_assoc();
            return $datosUsuario;
        }
    }

    class Autenticar2{
        function autenticar_nivel2(){
            if(!array_key_exists('vsUserName', $_SESSION)){
                header("Location: index.php?acc=vlogin");
                exit();
            }
        }
    }

    // Para probar la conexion
    $con = new Conexion2('localhost', 'bariatr5_interlap', '29$$10Interlap', 'bariatr5_interlap');
    $con->Conectar();
    /* La variable $conx podra ser usada en cualquier lugar 
    donde se llame la conexion */
    $conx = $con->conActiva;
?>
