<?php
$host = "localhost";
$db = "ca";
$user = "root";
$password = "vertrigo";
date_default_timezone_set("America/Sao_Paulo");

try {
    $connection = new PDO("mysql:host=$host;dbname=$db", $user, $password);
} catch (PDOException $err) {
    $password = "";
    $connection = new PDO("mysql:host=$host;dbname=$db", $user, $password);
}

?>