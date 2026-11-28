<?php
header("Content-Type: application/json; charset=utf-8");
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["ok" => false, "mensaje" => "Metodo no permitido"]);
    exit;
}

$nombres = isset($_POST["nombres"]) ? trim($_POST["nombres"]) : "";
$direction = isset($_POST["direction"]) ? trim($_POST["direction"]) : "";
$correo = isset($_POST["correo"]) ? trim($_POST["correo"]) : "";
$comentarios = isset($_POST["comentarios"]) ? trim($_POST["comentarios"]) : "";

if ($nombres === "" || $direction === "" || $correo === "" || $comentarios === "") {
    echo json_encode(["ok" => false, "mensaje" => "Completa todos los campos"]);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO datos (nombres, direction, correo, comentarios) VALUES (:nombres, :direction, :correo, :comentarios)");
    $stmt->execute([
        ":nombres" => $nombres,
        ":direction" => $direction,
        ":correo" => $correo,
        ":comentarios" => $comentarios,
    ]);
    echo json_encode(["ok" => true, "mensaje" => "Datos enviados correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["ok" => false, "mensaje" => "Problemas al Enviar"]);
}
