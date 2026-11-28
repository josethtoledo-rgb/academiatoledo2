<?php
session_start();
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$usuario = isset($_POST["usuario"]) ? trim($_POST["usuario"]) : "";
$password = isset($_POST["password"]) ? trim($_POST["password"]) : "";

$stmt = $pdo->prepare("SELECT usuario, password FROM academia WHERE usuario = :usuario AND password = :password LIMIT 1");
$stmt->execute([
    ":usuario" => $usuario,
    ":password" => $password,
]);
$fila = $stmt->fetch();

if ($fila) {
    $_SESSION["usuario"] = $fila["usuario"];
    header("Location: pagina.html");
    exit;
} else {
    echo "<script>alert('Usuario Incorrecto');</script>";
    echo "<script>window.location.href='login.html';</script>";
    exit;
}
