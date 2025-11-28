<?php
require_once "../../src/Database.php";
header("Content-Type: application/json");

$materiaId = $_GET['materia_id'];
$pdo = Database::pdo();


$stmt = $pdo->prepare("SELECT nombre, grupo, unidades FROM materias WHERE id = ?");
$stmt->execute([$materiaId]);
$materia = $stmt->fetch();


$stmt = $pdo->prepare("
    SELECT u.id, u.nombre_completo 
    FROM usuarios u 
    JOIN inscripciones i ON u.id = i.alumno_id 
    WHERE i.materia_id = ? AND u.rol = 'alumno'
    ORDER BY u.nombre_completo ASC
");
$stmt->execute([$materiaId]);
$alumnos = $stmt->fetchAll();


$stmt = $pdo->prepare("SELECT alumno_id, unidad, calificacion FROM calificaciones WHERE materia_id = ?");
$stmt->execute([$materiaId]);
$notasRaw = $stmt->fetchAll();


$notas = [];
foreach($notasRaw as $row) {
    $notas[$row['alumno_id']][$row['unidad']] = $row['calificacion'];
}

echo json_encode([
    "materia" => $materia,
    "alumnos" => $alumnos,
    "notas" => $notas
]);