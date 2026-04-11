<?php
$host = "localhost";
$db = "ca";
$user = "root";
$pass = "vertrigo";
date_default_timezone_set("America/Sao_Paulo");

try {
    $connection = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
} catch (PDOException $err) {
    $pass = "";
    $connection = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
}

?>