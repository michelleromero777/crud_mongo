<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . "/crud_nuevo/vendor/autoload.php";

class Conexion {
    public static function conectar() {
        try {
            $servidor = "127.0.0.1";
            $puerto = "27017";
            $usuario = "mongoadmin";
            $password = "123456";
            $BD = "b221190089_crud2";  // Cambia aquí por el nombre de tu base de datos

            // Cadena de conexión con autenticación y especificando authSource=admin
            $cadenaConexion = "mongodb://" .
                $usuario . ":" .
                $password . "@" .
                $servidor . ":" .
                $puerto . "/" .
                $BD .
                "?authSource=admin";

            $cliente = new MongoDB\Client($cadenaConexion);

            // Selecciona y devuelve la base de datos
            return $cliente->selectDatabase($BD);

        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }
}
?>
