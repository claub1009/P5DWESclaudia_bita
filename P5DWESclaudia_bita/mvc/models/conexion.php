<?php
class Conexion{
    public static $conexion= null;
    public static function conectar(){
        if(self::$conexion==null){
            try{
                self::$conexion= new PDO("mysql:host=localhost;dbname=saludenprimera;charset=utf8", "claudia", "1234",
);
                self::$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            }catch(PDOException $e){
                echo "Error de conexion: " . $e->getMessage();
            }

        }
        return self::$conexion;
    }
}
?>