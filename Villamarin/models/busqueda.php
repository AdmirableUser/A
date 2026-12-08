<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Búsqueda por cédula</title>
</head>
<body>
    <h1>Consultar por cédula</h1>

    <form method="get" action="consultar.php" onsubmit="return revisarCi()">
        <p>Cédula: <input type="text" name="ci" id="txtCi"></p>
        <p><button type="submit">Consultar</button></p>
    </form>

    <form method="get" action="../index.php">
        <button type="submit">Regresar al inicio</button>
    </form>

    <script>
        function revisarCi() {
            if (document.getElementById("txtCi").value == "") {
                alert("Escriba la cédula a consultar");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
