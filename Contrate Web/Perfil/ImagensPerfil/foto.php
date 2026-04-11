<?php
    include_once "../../Conexao/db.php";
    session_start();

    if(isset($_SESSION["email"])){
        $email = $_SESSION["email"];
    }
    else{
        $url = "../../Login/index.php";
    }

    $fotoTemp = $_FILES["foto"]["tmp_name"];
    $fotoName = $_FILES["foto"]["name"];

    $extensao = pathinfo($fotoName, PATHINFO_EXTENSION);
    $extensao = strtolower($extensao);
    $fotoName = $email . "." . $extensao;

    $query = "UPDATE user SET fotoUser = ? WHERE emailUser LIKE ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $fotoName);
    $stm->bindParam(2, $email);

    if($stm->execute()){
        move_uploaded_file($fotoTemp, "../../../DadosUsers/ImagensPerfil/$fotoName");
        $url = "Location: ../index.php";
    
    } else{
        $url = "index.php";
    }


    header($url);
?>