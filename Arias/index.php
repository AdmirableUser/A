<?php
include "conexion.php";
$estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes ORDER BY nombre");
$eventos = mysqli_query($conexion, "SELECT * FROM eventos ORDER BY fecha");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inscripción a eventos</title>
</head>
<body>
    <h1>Sistema de inscripción a eventos tecnológicos</h1>

    <h2>Nueva inscripción</h2>
    <form method="post" action="inscribir.php" onsubmit="return validarInscripcion()">
        <p>
            Estudiante:
            <select name="cedula" id="cedula">
                <option value="">Seleccionar estudiante</option>
                <?php while ($estudiante = mysqli_fetch_assoc($estudiantes)) { ?>
                <option value="<?php echo $estudiante['cedula']; ?>"><?php echo $estudiante['cedula'] . " - " . $estudiante['nombre']; ?></option>
                <?php } ?>
            </select>
        </p>
        <p>
            Evento:
            <select name="evento" id="evento">
                <option value="">Seleccionar evento</option>
                <?php while ($evento = mysqli_fetch_assoc($eventos)) { ?>
                <option value="<?php echo $evento['id']; ?>"><?php echo $evento['nombre'] . " (" . $evento['fecha'] . ")"; ?></option>
                <?php } ?>
            </select>
        </p>
        <p><button type="submit">Inscribir</button></p>
    </form>

    <h2>Buscar inscripciones</h2>
    <form method="get" action="buscar.php" onsubmit="return validarBusqueda()">
        <p>Cédula: <input type="text" name="cedula" id="buscarCedula"></p>
        <p><button type="submit">Buscar</button></p>
    </form>

    <script>
        function validarInscripcion() {
            if (document.getElementById("cedula").value == "" || document.getElementById("evento").value == "") {
                alert("Seleccione un estudiante y un evento");
                return false;
            }
            return true;
        }

        function validarBusqueda() {
            if (document.getElementById("buscarCedula").value == "") {
                alert("Ingrese una cédula");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
