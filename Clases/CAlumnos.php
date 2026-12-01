<?php
include_once('Conexion.php');


class CAlumnos{

    public static function MostarAlumnos(){
        //$squery = $my_Db_Connection->prepare('SELECT afiliado,login_name,password,nivel,status FROM usercontrol WHERE login_name = :user');
        $squery = Cconexion::ConexionDB()->prepare('select * from personas');
        $squery->execute();
        $data = $squery->fetchAll();
        return $data;
    }

}


?>