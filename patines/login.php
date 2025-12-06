<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style2.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <div class="container">
        <form  method="post">
            <h1>LOGIN</h1>
            
            <?php
            include("conexion.bd.php");
            include("controlador.php");
            ?>
            <div class="box1">
                <label class="usuario">USUARIO</label>
                <input type="text" placeholder="nombre" name="nombre">
            </div>

            <div class="box1">
            <label class="password">PASSWORD</label>
            <input type="password" placeholder="password" name="pasword">
            </div>

            <input name="btningresar" class="btn" type="submit" value="iniciar sesion">

        </form>

    </div>
</body>
</html>