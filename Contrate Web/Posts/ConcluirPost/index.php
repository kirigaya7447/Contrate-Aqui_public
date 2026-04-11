<?php
    include_once "../../Conexao/db.php";

    $id = $_GET["id"];

    $url = "Location: ../../Perfil/";
    
    $query = "UPDATE posts SET finalizadoPost = \"Sim\" WHERE idPost = ?;";
    $stm = $connection->prepare($query);
    $stm->bindParam(1, $id);

    $stm->execute();
    header($url);
?>