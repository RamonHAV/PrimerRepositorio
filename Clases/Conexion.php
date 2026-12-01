<?php   

class Cconexion{

    public static function ConexionDB(){
        $host = "localhost";
        $dbname = "crud";
        $username = "root";
        $password = "";

        try{
            $conn = new PDO ("mysql:host=$host;port=3306;dbname=$dbname",$username,$password);
            echo "Se conecto a la base de datos";
        }
        catch(PDOException $pe){
            die("No se conecto la Base de Datos".$pe->getMessage());
        }
        return $conn;
    }

    public static function CerrarConexion(){
        $conex = Cconexion::ConexionDB().close();
        return $conex;
    }

}
?>