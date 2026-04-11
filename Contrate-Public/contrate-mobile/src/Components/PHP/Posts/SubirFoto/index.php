<?php
include_once "../../Connection/index.php";

$imagemTemp = $_FILES["imagem"]["tmp_name"];
$imagemName = basename($_FILES["imagem"]["name"]);

$resultado = [];

$extensao = pathinfo($imagemName, PATHINFO_EXTENSION);
$extensao . strtolower($extensao);
$imagemName = uniqid(time()) . "." . $extensao;

if (move_uploaded_file($imagemTemp, "../../../../../../DadosUsers/ImagensPost/" . $imagemName)) {

    $resultado = [
        "upload" => true,
        "nomeImagem" => $imagemName
    ];
} else {
    $resultado = ["upload" => false];
}

print json_encode($resultado);
?>