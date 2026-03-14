<?php

    if (!empty($_POST["bntingresar"])){
        if (empty($_POST['usuario']) and empty($_POST['rol'])and empty($_POST['contraseña'])){
            echo '<div class="alert alert-danger">!!!!LOS CAMPOS ESTAN VACÍOS!!!!</div>';
        } else{
            $usuario=$_POST['usuario'];
            $rol=$_POST['rol'];
            $contraseña=$_POST['contraseña'];
            $sql=$conexion->query("select * from tbl_usuario where `Correo Electrónico`='$usuario' and `Rol`='$rol' and `Contraseña`='$contraseña'");
            if ($datos=$sql->fetch_object()){
                header("location:indexPrincipal.php");
            } else{
              echo '<div class="alert alert-danger">!!!!ACCESO DENEGADO!!!</div>';
            }

        }
    }
?> 