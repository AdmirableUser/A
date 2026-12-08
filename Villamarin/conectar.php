<?php
$cn = mysqli_connect("localhost", "root", "", "bddvillamarin");
if (!$cn) {
    die("No se pudo conectar a la base de datos");
}

function calcularSituacion($promedio) {
    if ($promedio >= 14) {
        return "APROBADO";
    } elseif ($promedio >= 11) {
        return "SUPLETORIO";
    } else {
        return "REPROBADO";
    }
}

function validarProfesor($cn, $codProf) {
    $consulta = mysqli_query($cn, "SELECT * FROM profesores WHERE cod_profesor = $codProf");
    $profe = mysqli_fetch_assoc($consulta);
    if (!$profe) {
        header("Location: index.php");
        exit;
    }
    return $profe;
}

function validarMateria($cn, $codMat, $codProf) {
    $consulta = mysqli_query($cn, "SELECT * FROM materias WHERE cod_materia = $codMat AND cod_profesor = $codProf");
    $materia = mysqli_fetch_assoc($consulta);
    if (!$materia) {
        header("Location: materias.php?prof=$codProf");
        exit;
    }
    return $materia;
}
?>
