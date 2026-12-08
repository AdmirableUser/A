<?php
include "conexion.php";
$listaParticipantes = mysqli_query($cn, "SELECT * FROM participantes ORDER BY nombres");
$listaActividades = mysqli_query($cn, "SELECT * FROM actividades ORDER BY dia");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nueva inscripción</title>
</head>
<body>
    <h1>Nueva inscripción</h1>

    <form method="post" action="registrar.php" onsubmit="return revisarSeleccion()">
        <p>
            Participante:
            <select name="ci" id="selParticipante">
                <option value="">Seleccionar participante</option>
                <?php while ($par = mysqli_fetch_assoc($listaParticipantes)) { ?>
                <option value="<?php echo $par['ci']; ?>"><?php echo $par['nombres'] . " - " . $par['ci']; ?></option>
                <?php } ?>
            </select>
        </p>
        <p>
            Actividad:
            <select name="actividad" id="selActividad">
                <option value="">Seleccionar actividad</option>
                <?php while ($act = mysqli_fetch_assoc($listaActividades)) { ?>
                <option value="<?php echo $act['cod_actividad']; ?>"><?php echo $act['titulo'] . " - " . $act['dia']; ?></option>
                <?php } ?>
            </select>
        </p>
        <p><button type="submit">Registrar</button></p>
    </form>

    <form method="get" action="../index.html">
        <button type="submit">Regresar al inicio</button>
    </form>

    <script>
        function revisarSeleccion() {
            if (document.getElementById("selParticipante").value == "" || document.getElementById("selActividad").value == "") {
                alert("Debe elegir un participante y una actividad");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
