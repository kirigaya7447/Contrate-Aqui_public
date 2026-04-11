<?php
include_once "../../Conexao/db.php";
session_start();

$email = $_SESSION["email"];

$url = "Location: ../../index.php";

//https://php.eduardokraus.com/upload-de-imagens-com-php >>>>> para poder verificar a foto e colocar um nome para o user

$texto = $_POST["texto"];
$fotoTemp = $_FILES["foto"]["tmp_name"];
$fotoName = $_FILES["foto"]["name"];
$data = date("Y-m-d H:i:s");
$numInteressado = 0;
$finalizado = "Não";
$apagado = "Não";

if ($fotoName != "") {
    $extensao = pathinfo($fotoName,  PATHINFO_EXTENSION);
    $extensao = strtolower($extensao);
    $fotoName = uniqid(time()) . "." . $extensao;
} else {
    $fotoName = null;
}

$query = "SELECT idUser, tipoUser FROM user WHERE emailUser LIKE ?;";
$stm = $connection->prepare($query);
$stm->bindParam(1, $email);

if ($stm->execute()) {
    while ($row = $stm->fetch()) {
        $idUser = $row["idUser"];
        $tipo = $row["tipoUser"];
    }

    switch ($tipo) {
        case "Colaborador":
            $publico = "Empresa";
            break;

        case "Empresa":
            $publico = "Colaborador";
            break;
    }

    $query1 = "INSERT INTO posts(idUserPost, dataPost, textoPost, 
        numInteressadoPost, finalizadoPost, imagemPost, publicoPost, apagadoPost) VALUES(?,?,?,?,?,?,?,?);";
    $stm1 = $connection->prepare($query1);
    $stm1->bindParam(1, $idUser);
    $stm1->bindParam(2, $data);
    $stm1->bindParam(3, $texto);
    $stm1->bindParam(4, $numInteressado);
    $stm1->bindParam(5, $finalizado);
    $stm1->bindParam(6, $fotoName);
    $stm1->bindParam(7, $publico);
    $stm1->bindParam(8, $apagado);

    if ($stm1->execute() && $fotoName != "") {
        move_uploaded_file($fotoTemp, "../../../DadosUsers/ImagensPost/$fotoName");
    }
}

header($url);
?>