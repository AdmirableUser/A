<?php
$conexion = mysqli_connect("localhost", "root", "", "bddarias");
if (!$conexion) {
    die("Error al conectar con la base de datos");
}

function obtenerEstado($notaFinal) {
    if ($notaFinal >= 14) {
        return "APROBADO";
    } elseif ($notaFinal >= 11) {
        return "SUPLETORIO";
    } else {
        return "REPROBADO";
    }
}

function buscarDocente($conexion, $idDocente) {
    $resultado = mysqli_query($conexion, "SELECT * FROM docentes WHERE id = $idDocente");
    $docente = mysqli_fetch_assoc($resultado);
    if (!$docente) {
        header("Location: index.php");
        exit;
    }
    return $docente;
}

function buscarCurso($conexion, $idCurso, $idDocente) {
    $resultado = mysqli_query($conexion, "SELECT * FROM cursos WHERE id = $idCurso AND docente_id = $idDocente");
    $curso = mysqli_fetch_assoc($resultado);
    if (!$curso) {
        header("Location: cursos.php?docente=$idDocente");
        exit;
    }
    return $curso;
}
?>
