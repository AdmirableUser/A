<?php
include "conectar.php";
$aviso = "";

if (isset($_POST['entrar'])) {
    $login = mysqli_real_escape_string($cn, $_POST['login']);
    $password = mysqli_real_escape_string($cn, $_POST['password']);
    $consulta = mysqli_query($cn, "SELECT * FROM profesores WHERE login = '$login' AND password = '$password'");
    $profe = mysqli_fetch_assoc($consulta);
    if ($profe) {
        header("Location: materias.php?prof=" . $profe['cod_profesor']);
        exit;
    } else {
        $aviso = "Datos de acceso incorrectos";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Acceso</title>
</head>
<body>
    <h1>Universidad Innovatec</h1>
    <h2>Acceso de profesores</h2>

    <form method="post" action="index.php" onsubmit="return revisarAcceso()">
        <p>Usuario: <input type="text" name="login" id="txtLogin"></p>
        <p>Contraseña: <input type="password" name="password" id="txtPassword"></p>
        <p><button type="submit" name="entrar">Entrar</button></p>
    </form>

    <p><?php echo $aviso; ?></p>

    <script>
        function revisarAcceso() {
            var login = document.getElementById("txtLogin").value;
            var password = document.getElementById("txtPassword").value;
            if (login == "" || password == "") {
                alert("Complete usuario y contraseña");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
