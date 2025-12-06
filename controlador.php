<?php

if (!empty($_POST["btningresar"])) {
    if (empty($_POST["nombre"]) and empty($_POST["pasword"])) {
        echo "    CAMPOS VACIO";
    } else {
        $usuario=$_POST["nombre"];
        $clave=$_POST["pasword"];
        $sql=$conexion->query(" select * from clientes where usuario='$usuario' and clave='$clave' " );
        if ($datos=$sql->fetch_object()) {
            header("location:pati.html");
        } else {
            echo "ACCESO DENEGADO!";
        }
        
    }
    

}

?>