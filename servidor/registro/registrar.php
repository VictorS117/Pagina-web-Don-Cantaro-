<?php 
 include "../../clases/Auth.php";

 $usuario = $_POST['usuario'];
 $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

 $Auth = new Auth();

 if($Auth->registrar($usuario, $password)){
    header("location:../../inicia_persona.php");
 } else{
    echo "no se puedo registrar";
 }

?>