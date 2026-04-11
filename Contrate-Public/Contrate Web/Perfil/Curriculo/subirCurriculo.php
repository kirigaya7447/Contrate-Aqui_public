<?php
    include_once "../../Conexao/db.php";
    session_start();

    if(isset($_SESSION["email"])){
        $email = $_SESSION["email"];

        $url = "Location: ../index.php";

        $curriculoTemp = $_FILES["curriculoProprio"]["tmp_name"];
        $curriculoName = $_FILES["curriculoProprio"]["name"];

        $extensao = pathinfo($curriculoName, PATHINFO_EXTENSION);
        $extensao = strtolower($extensao);

        if($extensao !== "pdf"){
            $url = "Location: ../index.php";
        }
        else{   
            $curriculoName = $email . "." . $extensao;

            $query = "UPDATE user SET curriculoUser = ? WHERE emailUser LIKE ?;";
            $stm = $connection->prepare($query);
            $stm->bindParam(1, $curriculoName);
            $stm->bindParam(2, $email);

            if($stm->execute()){
                move_uploaded_file($curriculoTemp, "../../../DadosUsers/Curriculos/$curriculoName");
            }
            }
    }
    else{
        $url = "Location: ../../Login/index.php";
    }

    header($url);
?>