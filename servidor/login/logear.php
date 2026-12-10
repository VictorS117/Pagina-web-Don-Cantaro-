<?php session_start();
 include "../../clases/Auth.php";
    $usuario = $_POST['usuario']; 
    $password = $_POST['password'];

    $Auth = new Auth;

    if($Auth->loguear($usuario, $password)){
        header("location:../../index_inicio.php");
    } else {
        echo "No se pudo loguear";
    }
 ?>