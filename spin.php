<?php
session_start();

if (isset($_SESSION['played'])) {
    echo json_encode(["error" => "Ai jucat deja"]);
    exit;
}

$prizes = [
    "20% Reducere Shaorma Lipie",
    "Porție Nuggets",
    "10% Reducere Meniu Burger",
    "Doză suc la alegere",
    "5 Coaste de pui gratuit",
    "Cartofi gratis",
    "Sos gratuit",
    "Mai încearcă"
];

$index = random_int(0, count($prizes) - 1);
$code = "5DR-" . random_int(100000, 999999);

$_SESSION['played'] = true;

echo json_encode([
    "index" => $index,
    "prize" => $prizes[$index],
    "code"  => $code
]);
