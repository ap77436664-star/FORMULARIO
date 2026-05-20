<?php

$correo = isset($_POST['correo']) ? $_POST['correo'] : '';

$password = isset($_POST['password']) ? $_POST['password'] : '';

echo "
<style>

body{
    background:#1e1e2f;
    font-family:Arial;
    color:white;
    text-align:center;
}

.caja{
    width:500px;
    margin:auto;
    margin-top:100px;
    background:#2d2d44;
    padding:40px;
    border-radius:20px;
    box-shadow:0px 0px 20px black;
}

h1{
    font-size:40px;
}

p{
    font-size:25px;
}

</style>
";

echo "<div class='caja'>";

echo "<h1>RESULTADO LOGIN</h1>";

/* VALIDAR CORREO */

if (filter_var($correo, FILTER_VALIDATE_EMAIL)) {

    echo "<p>Correo válido</p>";

} else {

    echo "<p>Correo inválido</p>";

}

/* VALIDAR PASSWORD */

$patron = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[\W]).{8,}$/';

if (preg_match($patron, $password)) {

    echo "<p>Contraseña segura</p>";

} else {

    echo "<p>Contraseña insegura</p>";

    echo "<p>Debe tener:</p>";
    echo "<p>✔ mínimo 8 caracteres</p>";
    echo "<p>✔ una mayúscula</p>";
    echo "<p>✔ una minúscula</p>";
    echo "<p>✔ un número</p>";
    echo "<p>✔ un símbolo</p>";

}

echo "</div>";

?>