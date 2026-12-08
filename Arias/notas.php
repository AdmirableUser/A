<?php
include "conexion.php";
$idDocente = 0;
if (isset($_GET['docente'])) {
    $idDocente = $_GET['docente'];
}
$idCurso = 0;
if (isset($_GET['curso'])) {
    $idCurso = $_GET['curso'];
}
$resultadoDocente = mysqli_query($conexion, "SELECT * FROM docentes WHERE id = $idDocente");
$docente = mysqli_fetch_assoc($resultadoDocente);
if (!$docente) {
    header("Location: index.php");
    exit;
}
$resultadoCurso = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $idCurso AND docente_id = $idDocente");
$curso = mysqli_fetch_assoc($resultadoCurso);
if (!$curso) {
    header("Location: cursos.php?docente=$idDocente");
    exit;
}
$mensaje = "";

if (isset($_POST['guardar'])) {
    $errores = 0;
    foreach ($_POST['parcial1'] as $idEstudiante => $nota1) {
        $nota2 = $_POST['parcial2'][$idEstudiante];
        if ($nota1 < 1 || $nota1 > 10 || $nota2 < 1 || $nota2 > 10) {
            $errores++;
        } else {
            mysqli_query($conexion, "UPDATE estudiantes SET parcial1 = $nota1, parcial2 = $nota2 WHERE id = $idEstudiante AND curso_id = $idCurso");
        }
    }
    if ($errores == 0) {
        $mensaje = "Calificaciones guardadas correctamente";
    } else {
        $mensaje = "Hay $errores estudiante(s) con notas fuera del rango de 1 a 10";
    }
}

$estudiantes = mysqli_query($conexion, "SELECT * FROM estudiantes WHERE curso_id = $idCurso ORDER BY nombre");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Innovatec - Registrar notas</title>
</head>
<body>
    <h1>Registrar calificaciones</h1>
    <p>Docente: <?php echo $docente['nombre']; ?></p>
    <p>Curso: <?php echo $curso['nombre']; ?></p>
    <form method="get" action="cursos.php">
        <input type="hidden" name="docente" value="<?php echo $idDocente; ?>">
        <button type="submit">Volver a mis cursos</button>
    </form>

    <form method="post" action="notas.php?docente=<?php echo $idDocente; ?>&curso=<?php echo $idCurso; ?>" onsubmit="return validarNotas()">
        <table border="1">
            <tr>
                <th>Estudiante</th>
                <th>Primer Parcial</th>
                <th>Segundo Parcial</th>
            </tr>
            <?php while ($estudiante = mysqli_fetch_assoc($estudiantes)) { ?>
            <tr>
                <td><?php echo $estudiante['nombre']; ?></td>
                <td><input type="number" step="0.01" min="1" max="10" class="nota" name="parcial1[<?php echo $estudiante['id']; ?>]" value="<?php echo $estudiante['parcial1']; ?>"></td>
                <td><input type="number" step="0.01" min="1" max="10" class="nota" name="parcial2[<?php echo $estudiante['id']; ?>]" value="<?php echo $estudiante['parcial2']; ?>"></td>
            </tr>
            <?php } ?>
        </table>
        <p><button type="submit" name="guardar">Guardar calificaciones</button></p>
    </form>

    <p><?php echo $mensaje; ?></p>

    <script>
        function validarNotas() {
            var notas = document.getElementsByClassName("nota");
            for (var i = 0; i < notas.length; i++) {
                var valor = notas[i].value;
                if (valor == "" || parseFloat(valor) < 1 || parseFloat(valor) > 10) {
                    alert("Todas las notas deben estar entre 1 y 10");
                    notas[i].focus();
                    return false;
                }
            }
            return true;
        }
    </script>
</body>
</html>
