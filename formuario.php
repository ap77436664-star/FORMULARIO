<?php

$mensajeCorreo = "";
$mensajePassword = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    /* VALIDAR CORREO */

    if(filter_var($correo, FILTER_VALIDATE_EMAIL)){

        $mensajeCorreo = "<p class='correcto'>✓ Correo correcto</p>";

    }else{

        $mensajeCorreo = "<p class='incorrecto'>✗ Correo incorrecto</p>";

    }

    /* VALIDAR PASSWORD */

    $patron = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\W]).{8,}$/";

    if(preg_match($patron, $password)){

        $mensajePassword = "<p class='correcto'>✓ Contraseña correcta</p>";

    }else{

        $mensajePassword = "<p class='incorrecto'>✗ Contraseña insegura</p>";

    }

}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>

<style>

body{
    background:linear-gradient(135deg,#141e30,#243b55);
    font-family:Arial;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.login{
    background:white;
    width:450px;
    padding:40px;
    border-radius:20px;
    text-align:center;
    box-shadow:0px 0px 25px black;
}

h1{
    font-size:45px;
    color:#243b55;
}

input{
    width:90%;
    padding:18px;
    margin:15px;
    border-radius:12px;
    border:2px solid gray;
    font-size:22px;
}

input[type=submit]{
    background:#243b55;
    color:white;
    border:none;
    cursor:pointer;
    font-size:25px;
}

.correcto{
    color:green;
    font-size:25px;
    font-weight:bold;
}

.incorrecto{
    color:red;
    font-size:25px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="login">

<h1>LOGIN</h1>

<form method="POST">

<input type="email" name="correo" placeholder="Correo" required>

<input type="password" name="password" placeholder="Password" required>

<input type="submit" value="Registrar">

</form>

<?php

echo $mensajeCorreo;
echo $mensajePassword;

?>

</div>

</body>
</html>